<?php

namespace App\Services\Recommendation;

use App\Dinkes\Management;
use App\Dinkes\RecMgmtKbStrategy;
use App\Dinkes\RecMgmtRecommendation;
use App\Dinkes\RecMgmtVerifierLog;
use App\Dinkes\RecModelVersion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Orchestrator rekomendasi Cluster 1 (Manajemen) — TF-IDF + rule-based urgency.
 */
class RekomendMgmtService
{
    const SKOR_LEVELS = [0, 4, 7];
    const URGENCY_BY_SKOR = [
        0 => 'TINGGI',
        4 => 'SEDANG',
        7 => 'RENDAH',
    ];

    /** @var TfidfEngine */
    protected $tfidf;

    public function __construct(TfidfEngine $tfidf = null)
    {
        $this->tfidf = $tfidf ?: new TfidfEngine();
    }

    public function getUrgencyLevel(int $skor): string
    {
        return self::URGENCY_BY_SKOR[$skor] ?? 'RENDAH';
    }

    /**
     * @return string[]
     */
    public function getQueryColumns(int $skor): array
    {
        switch ($skor) {
            case 0:
                return ['subdomain', 'root_cause_label'];
            case 4:
                return ['subdomain', 'strategy_name', 'intervention_family'];
            case 7:
                return ['subdomain', 'care_trigger', 'operational_flow'];
            default:
                return ['subdomain'];
        }
    }

    public function buildTriwulanLabel(int $type, int $year): string
    {
        $roman = ['I', 'II', 'III', 'IV'];
        $label = $roman[$type - 1] ?? (string) $type;

        return "Triwulan {$label} {$year}";
    }

    public function getSkorLabel(int $skor): string
    {
        switch ($skor) {
            case 0:
                return 'kondisi tidak terpenuhi';
            case 4:
                return 'kondisi terpenuhi sebagian kecil';
            case 7:
                return 'kondisi terpenuhi sebagian besar namun belum optimal';
            case 10:
                return 'kondisi terpenuhi sepenuhnya';
            default:
                return "kondisi dengan skor {$skor}";
        }
    }

    /**
     * @return array
     */
    public function getRecommendationsForManagement(int $managementId): array
    {
        $mgmt = Management::with(['indicator', 'assessment'])->find($managementId);

        if (!$mgmt || !$mgmt->indicator) {
            return $this->skip('MANAGEMENT_NOT_FOUND', ['management_id' => $managementId]);
        }

        $skor = (int) $mgmt->value;
        if (!in_array($skor, self::SKOR_LEVELS, true)) {
            return $this->skip('SKOR_NOT_ELIGIBLE', [
                'management_id' => $managementId,
                'skor' => $skor,
            ]);
        }

        $assessment = \App\Dinkes\Assessment::withTrashed()->find($mgmt->a_id);
        if (!$assessment) {
            return $this->skip('ASSESSMENT_NOT_FOUND', ['management_id' => $managementId]);
        }

        $triwulanLabel = $this->buildTriwulanLabel((int) $assessment->type, (int) $assessment->year);
        $namaIndikator = (string) $mgmt->indicator->name;
        $indicatorMgmtId = (int) $mgmt->i_id;
        $urgencyLevel = $this->getUrgencyLevel($skor);

        $version = RecModelVersion::cluster1()->active()->first();
        if (!$version) {
            return $this->skip('VERSION_NOT_FOUND', ['cluster_scope' => '1']);
        }

        $cached = $this->fetchCachedCards($indicatorMgmtId, $skor, $urgencyLevel, (int) $version->id);
        if ($cached !== []) {
            $cached = $this->hydrateCardTexts($cached, $triwulanLabel, $namaIndikator, $skor, $urgencyLevel);

            return $this->buildResponse($cached, $urgencyLevel, $skor, $triwulanLabel, $namaIndikator, (int) $version->id, true);
        }

        if (!$this->tfidf->isReady()) {
            return $this->skip('TFIDF_ARTIFACTS_MISSING', [
                'path' => 'storage/app/tfidf/cluster1/',
            ]);
        }

        $cards = $this->computeAndCacheTop3(
            $indicatorMgmtId,
            $skor,
            $urgencyLevel,
            $triwulanLabel,
            $namaIndikator,
            (int) $version->id
        );

        if ($cards === []) {
            return $this->skip('NO_RECOMMENDATIONS', [
                'indicator_mgmt_id' => $indicatorMgmtId,
                'skor' => $skor,
            ]);
        }

        return $this->buildResponse($cards, $urgencyLevel, $skor, $triwulanLabel, $namaIndikator, (int) $version->id, false);
    }

    /**
     * @return array<int, array>
     */
    protected function fetchCachedCards(int $indicatorMgmtId, int $skor, string $urgencyLevel, int $versionId): array
    {
        $rows = RecMgmtRecommendation::with('kbStrategy')
            ->where('indicator_mgmt_id', $indicatorMgmtId)
            ->where('urgency_level', $urgencyLevel)
            ->where('skor_trigger', $skor)
            ->where('version_id', $versionId)
            ->orderBy('rec_rank')
            ->limit(3)
            ->get();

        if ($rows->count() < 3) {
            return [];
        }

        return $this->rowsToCards($rows);
    }

    /**
     * @return array<int, array>
     */
    protected function computeAndCacheTop3(
        int $indicatorMgmtId,
        int $skor,
        string $urgencyLevel,
        string $triwulanLabel,
        string $namaIndikator,
        int $versionId
    ): array {
        $strategies = RecMgmtKbStrategy::where('indicator_mgmt_id', $indicatorMgmtId)->get();
        if ($strategies->isEmpty()) {
            return [];
        }

        $queryText = $this->buildQueryText($strategies, $skor);
        $queryTokens = $this->tfidf->tokenize($queryText);

        $subdomain = (string) $strategies->first()->subdomain;
        $domain = (string) $strategies->first()->domain;

        $candidateIds = $this->resolveCandidates($subdomain, $domain);
        $scores = $this->tfidf->scoreCandidates($candidateIds, $queryTokens);

        if ($scores === []) {
            return [];
        }

        $topKbRowIds = array_slice(array_keys($scores), 0, 3);
        $cards = [];
        $rank = 1;

        foreach ($topKbRowIds as $kbRowId) {
            $strategy = RecMgmtKbStrategy::where('kb_row_id', $kbRowId)->first();
            if (!$strategy) {
                continue;
            }

            $placeholders = $this->buildPlaceholders($triwulanLabel, $namaIndikator, $skor, $urgencyLevel, $strategy);
            $short = $this->composeNarrative($strategy, $placeholders, false);
            $full = $this->composeNarrative($strategy, $placeholders, true);

            $rec = RecMgmtRecommendation::create([
                'indicator_mgmt_id' => $indicatorMgmtId,
                'urgency_level' => $urgencyLevel,
                'rec_rank' => $rank,
                'kb_strategy_id' => $strategy->id,
                'cosine_score' => $scores[$kbRowId],
                'skor_trigger' => $skor,
                'recommendation_text_short' => $short,
                'recommendation_text_full' => $full,
                'version_id' => $versionId,
            ]);

            $cards[] = $this->cardFromRow($rec, $strategy);
            $rank++;
        }

        return $cards;
    }

    protected function buildQueryText($strategies, int $skor): string
    {
        $columns = $this->getQueryColumns($skor);
        $chunks = [];

        foreach ($strategies as $strategy) {
            foreach ($columns as $col) {
                $val = $strategy->{$col} ?? '';
                if ($val !== null && trim((string) $val) !== '') {
                    $chunks[] = trim((string) $val);
                }
            }
        }

        return implode(' ', array_unique($chunks));
    }

    /**
     * @return int[] kb_row_id
     */
    protected function resolveCandidates(string $subdomain, string $domain): array
    {
        $meta = $this->tfidf->getKbMetadata();
        $subdomainIds = [];
        $domainIds = [];
        $allIds = [];

        foreach ($meta as $row) {
            $kbRowId = (int) $row['kb_row_id'];
            $allIds[] = $kbRowId;

            if (isset($row['subdomain']) && strcasecmp((string) $row['subdomain'], $subdomain) === 0) {
                $subdomainIds[] = $kbRowId;
            } elseif (isset($row['domain']) && strcasecmp((string) $row['domain'], $domain) === 0) {
                $domainIds[] = $kbRowId;
            }
        }

        if (count($subdomainIds) >= 3) {
            return $subdomainIds;
        }
        if (count($domainIds) >= 3) {
            return $domainIds;
        }

        return $allIds;
    }

    /**
     * @return array<string, string>
     */
    protected function buildPlaceholders(
        string $triwulanLabel,
        string $namaIndikator,
        int $skor,
        string $urgencyLevel,
        RecMgmtKbStrategy $strategy
    ): array {
        $frasaUrgensi = $urgencyLevel === 'TINGGI'
            ? 'perhatian dan tindakan segera'
            : ($urgencyLevel === 'SEDANG' ? 'perbaikan berkelanjutan' : 'pemantauan dan penguatan');

        return [
            '{triwulan_label}' => $triwulanLabel,
            '{nama_indikator}' => $namaIndikator,
            '{skor}' => (string) $skor,
            '{urgency_label}' => $urgencyLevel,
            '{skor_label}' => $this->getSkorLabel($skor),
            '{frasa_urgensi}' => $frasaUrgensi,
            '{strategy_name}' => (string) $strategy->strategy_name,
            '{root_cause_label}' => (string) $strategy->root_cause_label,
            '{subdomain}' => (string) $strategy->subdomain,
        ];
    }

    protected function composeNarrative(RecMgmtKbStrategy $strategy, array $placeholders, bool $full): string
    {
        $pembuka = "Pada {$placeholders['{triwulan_label}']}, {$placeholders['{nama_indikator}']} mendapat skor {$placeholders['{skor}']} dari 10, "
            . "yang menunjukkan {$placeholders['{skor_label}']}, sehingga perlu {$placeholders['{frasa_urgensi}']}.";

        $steps = $this->operationalSteps((string) $strategy->operational_flow);
        $body = '';
        if ($steps !== []) {
            $body .= "\n\n";
            foreach ($steps as $step) {
                $body .= "• {$step}\n";
            }
        }

        $penutup = "\n{$placeholders['{strategy_name}']} perlu segera diimplementasikan mengingat {$placeholders['{root_cause_label}']}.";

        $text = $pembuka . $body . $penutup;

        if (!$full) {
            return mb_strlen($text) > 420 ? mb_substr($text, 0, 417) . '...' : $text;
        }

        return trim($text);
    }

    /**
     * @return string[]
     */
    protected function operationalSteps(string $flow): array
    {
        if (trim($flow) === '') {
            return [];
        }

        $parts = preg_split('/\s*(?:→|->)\s*/u', $flow) ?: [];

        return array_values(array_filter(array_map('trim', $parts)));
    }

    public function renderText(string $templateText, array $placeholders): string
    {
        return strtr($templateText, $placeholders);
    }

    public function logVerifierAction(
        int $managementId,
        int $skor,
        ?int $selectedRecId,
        string $renderedText,
        string $action
    ): RecMgmtVerifierLog {
        $mgmt = Management::findOrFail($managementId);
        $urgency = $this->getUrgencyLevel($skor);

        if ($urgency === 'RENDAH') {
            $urgency = 'SEDANG';
        }

        return RecMgmtVerifierLog::create([
            'management_id' => $managementId,
            'verifier_admin_id' => Auth::id(),
            'puskesmas_admin_id' => (int) $mgmt->user_id,
            'skor_value' => $skor,
            'urgency_level' => $urgency,
            'selected_rec_id' => $selectedRecId,
            'rendered_text' => $renderedText,
            'action' => $action,
        ]);
    }

    /**
     * @param \Illuminate\Support\Collection|RecMgmtRecommendation[] $rows
     * @return array<int, array>
     */
    protected function rowsToCards($rows): array
    {
        $cards = [];
        foreach ($rows as $row) {
            $cards[] = $this->cardFromRow($row, $row->kbStrategy);
        }

        return $cards;
    }

    protected function cardFromRow(RecMgmtRecommendation $row, ?RecMgmtKbStrategy $strategy): array
    {
        return [
            'rec_id' => (int) $row->id,
            'rec_rank' => (int) $row->rec_rank,
            'cosine_score' => (float) $row->cosine_score,
            'urgency_level' => (string) $row->urgency_level,
            'text_short' => (string) $row->recommendation_text_short,
            'text_full' => (string) $row->recommendation_text_full,
            'strategy_name' => $strategy ? (string) $strategy->strategy_name : null,
            'root_cause_label' => $strategy ? (string) $strategy->root_cause_label : null,
        ];
    }

    /**
     * Isi placeholder pre-seed ({triwulan_label}, {nama_indikator}, dll.) saat serve dari cache.
     *
     * @param array<int, array> $cards
     * @return array<int, array>
     */
    protected function hydrateCardTexts(
        array $cards,
        string $triwulanLabel,
        string $namaIndikator,
        int $skor,
        string $urgencyLevel
    ): array {
        $placeholders = [
            '{triwulan_label}' => $triwulanLabel,
            '{nama_indikator}' => $namaIndikator,
            '{skor}' => (string) $skor,
            '{urgency_label}' => $urgencyLevel,
            '{skor_label}' => $this->getSkorLabel($skor),
        ];

        foreach ($cards as $i => $card) {
            $cards[$i]['text_short'] = $this->renderText($card['text_short'] ?? '', $placeholders);
            $cards[$i]['text_full'] = $this->renderText($card['text_full'] ?? '', $placeholders);
        }

        return $cards;
    }

    /**
     * @param array<int, array> $cards
     */
    protected function buildResponse(
        array $cards,
        string $urgencyLevel,
        int $skor,
        string $triwulanLabel,
        string $namaIndikator,
        int $versionId,
        bool $fromCache
    ): array {
        return [
            'skipped' => false,
            'from_cache' => $fromCache,
            'urgency_level' => $urgencyLevel,
            'skor' => $skor,
            'triwulan_label' => $triwulanLabel,
            'nama_indikator' => $namaIndikator,
            'version_id' => $versionId,
            'cards' => $cards,
        ];
    }

    protected function skip(string $reason, array $debug = []): array
    {
        Log::info('RekomendMgmtService skip', ['reason' => $reason] + $debug);

        return [
            'skipped' => true,
            'skip_reason' => $reason,
            'debug' => $debug,
        ];
    }
}
