<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Facades\Storage;

/**
 * Runtime TF-IDF + Cosine Similarity untuk Cluster 1 (Manajemen).
 * Memuat artefak offline dari storage/app/tfidf/cluster1/*.json
 */
class TfidfEngine
{
    /** @var array|null */
    protected static $matrix;

    /** @var array|null */
    protected static $vocabulary;

    /** @var array|null */
    protected static $idf;

    /** @var array|null */
    protected static $kbMetadata;

    protected static $stopwords = [
        'dan', 'di', 'ke', 'dari', 'yang', 'pada', 'untuk', 'dengan', 'atau',
        'adalah', 'ini', 'itu', 'dalam', 'akan', 'juga', 'serta', 'oleh', 'agar',
        'bahwa', 'sebagai', 'antara', 'tidak', 'belum', 'sudah', 'dapat', 'harus',
        'perlu', 'setiap', 'semua', 'saat', 'bila', 'jika', 'karena', 'melalui',
        'terhadap', 'tersebut', 'tersebutnya', 'ada', 'secara', 'lebih', 'kurang',
    ];

    public function isReady(): bool
    {
        return Storage::disk('local')->exists('tfidf/cluster1/tfidf_matrix.json')
            && Storage::disk('local')->exists('tfidf/cluster1/tfidf_vocabulary.json')
            && Storage::disk('local')->exists('tfidf/cluster1/tfidf_idf.json')
            && Storage::disk('local')->exists('tfidf/cluster1/kb_metadata.json');
    }

    /**
     * @return array<int, array{kb_row_id:int, indicator_mgmt_id:int, domain:string, subdomain:string}>
     */
    public function getKbMetadata(): array
    {
        $this->boot();

        return self::$kbMetadata;
    }

    /**
     * @param string $text
     * @return string[]
     */
    public function tokenize(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[0-9]+/', ' ', $text);
        $text = preg_replace('/[^\p{L}\s]/u', ' ', $text);
        $parts = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

        if (!$parts) {
            return [];
        }

        $tokens = [];
        foreach ($parts as $word) {
            if (mb_strlen($word, 'UTF-8') < 2) {
                continue;
            }
            if (in_array($word, self::$stopwords, true)) {
                continue;
            }
            $tokens[] = $word;
        }

        return $tokens;
    }

    /**
     * @param int[] $candidateRowIds kb_row_id kandidat
     * @param string[] $queryTokens
     * @return array<int, float> kb_row_id => cosine score
     */
    public function scoreCandidates(array $candidateRowIds, array $queryTokens): array
    {
        $this->boot();

        if ($queryTokens === [] || $candidateRowIds === []) {
            return [];
        }

        $queryVec = $this->vectorize($queryTokens);
        if ($queryVec === []) {
            return [];
        }

        $rowIndex = $this->rowIndexByKbRowId();
        $scores = [];

        foreach ($candidateRowIds as $kbRowId) {
            if (!isset($rowIndex[$kbRowId])) {
                continue;
            }
            $docVec = self::$matrix[$rowIndex[$kbRowId]] ?? null;
            if (!is_array($docVec)) {
                continue;
            }
            $scores[$kbRowId] = round($this->cosineSimilarity($queryVec, $docVec), 4);
        }

        arsort($scores);

        return $scores;
    }

    protected function boot(): void
    {
        if (self::$matrix !== null) {
            return;
        }

        $disk = Storage::disk('local');
        self::$matrix = json_decode($disk->get('tfidf/cluster1/tfidf_matrix.json'), true) ?: [];
        $vocabPayload = json_decode($disk->get('tfidf/cluster1/tfidf_vocabulary.json'), true) ?: [];
        self::$vocabulary = $vocabPayload;
        self::$idf = json_decode($disk->get('tfidf/cluster1/tfidf_idf.json'), true) ?: [];
        self::$kbMetadata = json_decode($disk->get('tfidf/cluster1/kb_metadata.json'), true) ?: [];
    }

    /**
     * @param string[] $tokens
     * @return array<int, float>
     */
    protected function vectorize(array $tokens): array
    {
        $word2idx = self::$vocabulary['word2idx'] ?? [];
        $vocabSize = count(self::$vocabulary['vocab'] ?? []);

        if ($vocabSize === 0 || $word2idx === []) {
            return [];
        }

        $tf = array_fill(0, $vocabSize, 0.0);
        $total = count($tokens);

        foreach ($tokens as $token) {
            if (!isset($word2idx[$token])) {
                continue;
            }
            $tf[(int) $word2idx[$token]] += 1.0;
        }

        if ($total === 0) {
            return [];
        }

        $vec = [];
        $norm = 0.0;

        for ($i = 0; $i < $vocabSize; $i++) {
            if ($tf[$i] <= 0) {
                $vec[$i] = 0.0;
                continue;
            }
            $value = ($tf[$i] / $total) * (float) (self::$idf[$i] ?? 0.0);
            $vec[$i] = $value;
            $norm += $value * $value;
        }

        if ($norm <= 0) {
            return [];
        }

        $norm = sqrt($norm);
        for ($i = 0; $i < $vocabSize; $i++) {
            $vec[$i] /= $norm;
        }

        return $vec;
    }

    /**
     * @param array<int, float> $a
     * @param array<int, float> $b
     */
    protected function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0.0;
        $len = min(count($a), count($b));

        for ($i = 0; $i < $len; $i++) {
            $dot += ($a[$i] ?? 0.0) * ($b[$i] ?? 0.0);
        }

        return $dot;
    }

    /**
     * @return array<int, int> kb_row_id => matrix row index
     */
    protected function rowIndexByKbRowId(): array
    {
        $map = [];
        foreach (self::$kbMetadata as $idx => $row) {
            $map[(int) $row['kb_row_id']] = (int) $idx;
        }

        return $map;
    }
}
