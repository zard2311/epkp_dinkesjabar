<?php

namespace App\Http\Controllers\Dinkes\Main;

use App\Admins;
use App\Dinkes\PartSubAssessment;
use App\Dinkes\Region;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Dinkes\Assessment;
use App\Dinkes\Performance;
use App\Dinkes\Management;
use App\Dinkes\SubAssessment;
use Illuminate\Support\Collection;
use Alert;
use Auth;
use DB;

class AssessmentController extends Controller
{
    public $title = 'Penilaian Kinerja Puskesmas';

    public function getActiveYear()
    {
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database', 'dinkes_epkp2026'));
        if (preg_match('/\d{4}/', $activeDb, $matches)) {
            return (int) $matches[0];
        }
        return (int) date('Y');
    }

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:assessment-user', [
            'only' =>
                [
                    'index',
                    'CreateAssessment',
                    'StoreAssessment',
                    'EditAssessment',
                    'UpdateAssessment',
                    'DeleteAssessment',
                    'report'
                ]
        ]);

        $this->middleware('permission:assessment-kabupaten', [
            'only' =>
                [
                    'StoreReport',
                ]
        ]);
    }

    public function index(Request $request)
    {
        $title = $this->title;
        $search = $request->get('search');
        
        $years = Assessment::select('year')->distinct()->orderBy('year', 'desc')->get();
        $selectedYear = $request->has('year') ? $request->year : $this->getActiveYear();
        $selectedType = $request->type;

        $data = Assessment::query();
        if (!Auth::user()->hasPermissionTo('assessment-admin')) {
            if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                $data = $data->join('admins', 'assessments.user_id', 'admins.id')->select('assessments.*',
                    'admins.region_id');
                $data = $data->where('admins.region_id', Auth::user()->region_id);
            } else {
                $data = $data->where('user_id', Auth::user()->id);
            }
        }
        $data = $data->where(function ($query) use ($search) {
            $query->Orwhere('assessments.id', 'like', '%'.$search.'%')
                ->OrwhereHas('admins', function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhereHas('region', function ($query) use ($search) {
                            return $query->where('name', 'like', '%'.$search.'%');
                        });
                });
        });
        
        $data = $data->when($selectedYear, function($q) use ($selectedYear) {
            return $q->where('assessments.year', $selectedYear);
        })->when($selectedType, function($q) use ($selectedType) {
            return $q->where('assessments.type', $selectedType);
        });

        $data = $data->with(['admins', 'subAssessment', 'subAssessment.partSubAssessment'])->latest()->paginate(10)->appends(request()->query());

        if ($request->ajax()) {
            return view('admin.dinkes.main.assessment._list_results', compact('data'));
        }

        $regions = null;
        if (Auth::user()->hasPermissionTo('assessment-admin')) {
            $regions = Region::orderBy('name', 'asc')->get();
        }

        return view('admin.dinkes.main.assessment.index', compact('data', 'title', 'years', 'selectedYear', 'selectedType', 'regions'));
    }

    public function report(Request $request, $id)
    {
        $title = $this->title;
        $id = Crypt::decryptString($id);

        if ($request->has('last_id')) {
            session(['assessment_nav' => [
                'page' => $request->page,
                'search' => $request->search,
                'last_id' => $request->last_id
            ]]);
        }

        // D5/D6: eager load + hapus soft-deleted; sampai indicator.target & categories.cluster
        $data = Assessment::with([
            'admins',
            'subAssessment',
            'subAssessment.performance' => static function ($q) {
                $q->whereNull('performances.deleted_at')->with([
                    'indicator.category',
                    'indicator.subCategory',
                ]);
            },
            'subAssessment.management' => static function ($q) {
                $q->whereNull('managements.deleted_at')->with([
                    'indicator.category',
                    'indicator.subCategory',
                ]);
            },
        ])->findorfail($id);
        // if(!Auth::user()->hasPermissionTo('assessment-admin')){
        //     if(Auth::user()->hasPermissionTo('assessment-kabupaten')){
        //         $data = $data->join('admins','assessments.user_id','admins.id')->select('assessments.*','admins.region_id');
        //         $data = $data->where('admins.region_id',Auth::user()->region_id);
        //     }else{
        //         $data = $data->where('user_id',Auth::user()->id);
        //     }
        // }
        // $data = $data->with('admins','subAssessment')->get();
        // dd($data);
        $baseRows = $this->collectReportRecommendationRowsCore($data);
        $reportClusterOptions = $this->distinctClusterIds($baseRows);
        $clusterOptions = $reportClusterOptions;
        $clusterFilter = $request->query('cluster');
        $reportRecommendationRows = $this->filterReportRowsByCluster($baseRows, $clusterFilter);

        // Cek apakah assessment ini punya sub-assessment MANAGEMENT
        $hasManagement = $data->subAssessment->contains(function ($sa) {
            return $sa->name === 'MANAGEMENT';
        });
        $reportKonversiSummary = $this->buildReportKonversiSummary($data);

        return view('admin.dinkes.main.assessment.report', compact(
            'data',
            'title',
            'reportRecommendationRows',
            'reportClusterOptions',
            'clusterOptions',
            'hasManagement',
            'reportKonversiSummary'
        ));
        $data = Assessment::with('admins', 'subAssessment')->findorfail($id);
        return view('admin.dinkes.main.assessment.report', compact('data', 'title'));
    }

    public function reportDownload($id)
    {
        $title = $this->title;
        $id = Crypt::decryptString($id);
        // D6: sama seperti report (tanpa filter klaster di export PDF)
        $data = Assessment::with([
            'admins',
            'subAssessment',
            'subAssessment.performance' => static function ($q) {
                $q->whereNull('performances.deleted_at')->with([
                    'indicator.category',
                    'indicator.subCategory',
                ]);
            },
            'subAssessment.management' => static function ($q) {
                $q->whereNull('managements.deleted_at')->with([
                    'indicator.category',
                    'indicator.subCategory',
                ]);
            },
        ])->findorfail($id);

        $blocked = $this->blockIfRecommendationsIncomplete($data);
        if ($blocked) {
            return $blocked;
        }

        $reportRecommendationRows = $this->collectReportRecommendationRowsCore($data);
        $reportKonversiSummary = $this->buildReportKonversiSummary($data);

        return view('admin.dinkes.main.assessment.report-download', compact(
            'data',
            'title',
            'reportRecommendationRows',
            'reportKonversiSummary'
        ));
    }

    /**
     * Nodin D6 — hanya masalah terverifikasi: capaian gagal vs target efektif
     * (type 1: di bawah target triwulan; type 2: di atas batas maksimum tahunan).
     * Anti-duplikasi: unik per type + i_id dalam satu assessment.
     */
    protected function collectReportRecommendationRowsCore(Assessment $data): Collection
    {
        $seen = [];
        $out = collect();

        /** @var \Illuminate\Database\Eloquent\Collection|null $subRows */
        $subRows = $data->subAssessment;
        if (!$subRows || $subRows->isEmpty()) {
            return $out;
        }

        foreach ($subRows->sortKeys() as $subKey => $item) {
            $isMgmt = ($item->name === 'MANAGEMENT');
            $type = $isMgmt ? 'management' : 'performance';

            /** @var \Illuminate\Database\Eloquent\Collection|null $relations */
            $relations = $isMgmt ? $item->management : $item->performance;
            if (!$relations || $relations->isEmpty()) {
                continue;
            }

            foreach ($relations->unique('i_id')->values() as $innerIdx => $p) {
                if (!$p->indicator) {
                    continue;
                }

                if ($isMgmt) {
                    if (!$this->managementQualifiesReport($p)) {
                        continue;
                    }
                    $cid = '1';
                    $clusterLabel = 'Klaster 1';
                } else {
                    if (!$this->performanceQualifiesReport($p, (int) $data->type)) {
                        continue;
                    }
                    $cid = $this->performanceClusterId($p);
                    $clusterLabel = $this->reportClusterLabel($cid);
                }

                $dedupeKey = $type.'-'.$p->i_id;
                if (isset($seen[$dedupeKey])) {
                    continue;
                }
                $seen[$dedupeKey] = true;

                $out->push([
                    'type' => $type,
                    'item' => $item,
                    'p' => $p,
                    'sub_k' => (int) $subKey,
                    'inner_i' => (int) $innerIdx,
                    'cluster_id' => $cid,
                    'cluster_label' => $clusterLabel,
                    'indicator_number' => $this->buildReportIndicatorNumber($p, (int) $innerIdx, $type),
                ]);
            }
        }

        return $out->sortBy(function ($row) {
            return $this->reportRowSortKey($row);
        })->values();
    }

    /**
     * Kunci urutan baris report: klaster → kategori → sub kategori (jika ada) → indikator.
     */
    protected function reportRowSortKey(array $row): string
    {
        $p = $row['p'];
        $type = $row['type'] ?? 'performance';
        $i = $p->indicator;

        if ($type === 'management') {
            $clusterOrd = 1;
        } else {
            $clusterOrd = 999;
            if ($i && $i->category && $i->category->cluster !== null && $i->category->cluster !== '') {
                $clusterOrd = (int) $i->category->cluster;
            } elseif ($i && isset($i->cluster) && $i->cluster !== null && $i->cluster !== '') {
                $clusterOrd = (int) $i->cluster;
            }
        }

        $cOrd = ($i && $i->category && $i->category->orders !== null) ? (int) $i->category->orders : 999;
        $sOrd = $this->reportSubCategoryOrder($i);
        $iOrd = ($i && $i->orders !== null) ? (int) $i->orders : 999;

        return sprintf(
            '%03d-%03d-%03d-%03d',
            $clusterOrd,
            $cOrd,
            $sOrd !== null ? $sOrd : 0,
            $iOrd
        );
    }

    /**
     * orders sub kategori jika sc_id valid & relasi subCategory ada; null → fallback 3 segmen.
     *
     * @param \App\Dinkes\Indicator|\App\Dinkes\IndicatorManagement|null $indicator
     */
    protected function reportSubCategoryOrder($indicator): ?int
    {
        if (!$indicator) {
            return null;
        }

        $scId = $indicator->sc_id ?? null;
        if ($scId === null || $scId === '' || (int) $scId === 0) {
            return null;
        }

        if (!$indicator->subCategory) {
            return null;
        }

        $orders = $indicator->subCategory->orders;
        if ($orders === null || $orders === '') {
            return null;
        }

        return (int) $orders;
    }

    /**
     * Nilai klaster untuk opsi dropdown (diambil hanya dari baris bermasalah / core filter).
     */
    protected function distinctClusterIds(Collection $baseRows): Collection
    {
        return $baseRows->pluck('cluster_id')
            ->filter(static function ($cid) {
                return $cid !== null && $cid !== '';
            })
            ->unique()
            ->sort()
            ->values();
    }

    /**
     * Filter sekunder: subset dari baris bermasalah saja (Nodin D5).
     */
    protected function filterReportRowsByCluster(Collection $baseRows, $clusterFilter): Collection
    {
        if ($clusterFilter === null || $clusterFilter === '') {
            return $baseRows->values();
        }

        $f = (string) $clusterFilter;

        return $baseRows->filter(function ($r) use ($f) {
            return (string) $r['cluster_id'] === $f;
        })->values();
    }

    /**
     * Penomoran hierarki report (orders dari DB).
     *
     * 4 segmen (default): klaster.kategori.sub_kategori.indikator
     * 3 segmen (fallback): klaster.kategori.indikator — jika sc_id/subCategory tidak valid
     *
     * Performance: categories.cluster + categories.orders + sub_categories.orders + indicators.orders
     * Management: 1 + category_managements.orders + sub_category_managements.orders + indicator_managements.orders
     */
    protected function buildReportIndicatorNumber($p, int $fallbackIndex, string $type = 'performance'): string
    {
        $i = $p->indicator;
        if (!$i) {
            return (string) ($fallbackIndex + 1);
        }

        if ($type === 'management') {
            $cluster = 1;
        } else {
            $cluster = null;
            if ($i->category && $i->category->cluster !== null && $i->category->cluster !== '') {
                $cluster = (int) $i->category->cluster;
            } elseif (isset($i->cluster) && $i->cluster !== null && $i->cluster !== '') {
                $cluster = (int) $i->cluster;
            }
        }

        $parts = collect([
            $cluster,
            $i->category ? $i->category->orders : null,
        ]);

        $subOrd = $this->reportSubCategoryOrder($i);
        if ($subOrd !== null) {
            $parts->push($subOrd);
        }

        $parts->push($i->orders);

        $noStr = $parts->filter(static function ($val) {
            return $val !== null && $val !== '';
        })->join('.');

        return $noStr !== '' ? $noStr : (string) ($fallbackIndex + 1);
    }

    /**
     * Teks hasil verifikasi per baris — selaras dengan tampilan report & PDF.
     *
     * @return string[]
     */
    protected function buildReportHasilVerifikasiLines($p, string $type, Assessment $data): array
    {
        $indName = $p->indicator ? ($p->indicator->name ?: '-') : '-';

        if ($type !== 'performance') {
            return [
                $indName,
                'Capaian Manajemen: ' . $p->value,
            ];
        }

        $tw = (int) $data->type;
        $tgtTahunan = $p->indicator->target ?? null;
        $targetType = (int) ($p->indicator->target_type ?? 1);
        $tgtProp = ($tgtTahunan !== null)
            ? round((float) $tgtTahunan * $tw / 4, 2)
            : (float) ($tgtTahunan ?? 0);
        $capaian = $p->result_old !== null
            ? round((float) $p->result_old, 2)
            : round((float) $p->result, 2);
        $sameTgt = ($tgtTahunan !== null && abs($tgtProp - (float) $tgtTahunan) < 0.01);

        if ($targetType === 1) {
            $detail = 'Capaian: ' . $capaian . '%';
            if ($sameTgt) {
                $detail .= ' · Target: ' . $tgtTahunan . '%';
            } else {
                $detail .= ' · Target Tw-' . $tw . ': ' . $tgtProp . '% · Target Tahunan: ' . $tgtTahunan . '%';
            }
        } else {
            $detail = 'Capaian: ' . $capaian . '%';
            if ($sameTgt) {
                $detail .= ' · Batas Maks: ' . $tgtTahunan . '%';
            } else {
                $detail .= ' · Batas Maks Tw-' . $tw . ': ' . $tgtProp . '% · Batas Maks Tahunan: ' . $tgtTahunan . '%';
            }
        }

        return [$indName, $detail];
    }

    /**
     * Performances: sudah tervalidasi (status 2), capaian vs target indikator.
     *
     * Target efektif per triwulan (type 1 & 2): target_tahunan × (triwulan/4)
     * - target_type = 1: bermasalah jika capaian < target efektif
     * - target_type = 2: bermasalah jika capaian > batas maksimum efektif
     *
     * @param Performance $p
     * @param int $triwulan Nomor triwulan (1–4), default 4 (akhir tahun = target penuh)
     */
    protected function performanceQualifiesReport(Performance $p, int $triwulan = 4): bool
    {
        if ((int) $p->status !== 2) {
            return false;
        }

        $indicator = $p->indicator;
        if (!$indicator) {
            return false;
        }

        $targetRaw  = $indicator->target;
        $targetType = (int) $indicator->target_type;
        $target     = ($targetRaw !== null && $targetRaw !== '') ? (float) $targetRaw : null;

        $raw = $p->result_old;
        $capaian = $raw !== null ? (float) $raw : (float) $p->result;

        if ($target === null) {
            return $capaian < 100;
        }

        $severity = app(\App\Services\Recommendation\SeverityCalculator::class);

        return $severity->capaianFailsTarget($capaian, $target, $targetType, $triwulan);
    }

    /**
     * Managements: Klaster 1; capaian &lt; pagu kelompok "Baik" (8.5), tervalidasi.
     */
    protected function managementQualifiesReport(Management $p): bool
    {
        if ((int) $p->status !== 2) {
            return false;
        }

        return $p->value !== null && $p->value !== '' && ((float) $p->value) < 8.5;
    }

    /**
     * Nilai Konversi per baris ringkasan report triwulan (Opsi B — komponen per kategori).
     * CAKUPAN: sub_total × 25%; MANAGEMENT: sub_total × 2.5 (setara % bobot triwulan).
     */
    protected function reportNilaiKonversiForSubAssessment(string $name, $subTotalResult): float
    {
        $val = (float) $subTotalResult;

        return $name === 'MANAGEMENT'
            ? round($val * 2.5, 2)
            : round($val * 0.25, 2);
    }

    /**
     * Skor gabungan dinormalisasi (0–100) dan kategori BAIK/CUKUP/KURANG untuk report triwulan.
     *
     * @return array{complete: bool, skor_gabungan: float|null, kategori_code: int|null, kategori_label: string|null}
     */
    protected function buildReportKonversiSummary(Assessment $data): array
    {
        $cakupanSub = null;
        $mgmtSub = null;

        foreach ($data->subAssessment as $item) {
            if ($item->name === 'MANAGEMENT') {
                $mgmtSub = (float) $item->sub_total_result;
            } else {
                $cakupanSub = (float) $item->sub_total_result;
            }
        }

        $complete = $cakupanSub !== null && $mgmtSub !== null;
        $skorGabungan = null;
        $kategoriCode = null;
        $kategoriLabel = null;

        if ($complete) {
            $totalKonversi = $this->reportNilaiKonversiForSubAssessment('CAKUPAN PENILAIAN KEGIATAN', $cakupanSub)
                + $this->reportNilaiKonversiForSubAssessment('MANAGEMENT', $mgmtSub);
            $skorGabungan = round(($totalKonversi / 50) * 100, 2);

            if ($skorGabungan > 91) {
                $kategoriCode = 1;
                $kategoriLabel = 'BAIK';
            } elseif ($skorGabungan >= 81) {
                $kategoriCode = 2;
                $kategoriLabel = 'CUKUP';
            } else {
                $kategoriCode = 3;
                $kategoriLabel = 'KURANG';
            }
        }

        return [
            'complete' => $complete,
            'skor_gabungan' => $skorGabungan,
            'kategori_code' => $kategoriCode,
            'kategori_label' => $kategoriLabel,
        ];
    }

    protected function performanceClusterId(Performance $p): string
    {
        $indicator = $p->indicator;
        if (!$indicator || !$indicator->category) {
            return '';
        }

        $c = $indicator->category->cluster;
        if ($c === null || $c === '') {
            return '';
        }

        return (string) $c;
    }

    /**
     * Label tampilan klaster di report (Klaster 5 = Lintas Klaster).
     */
    protected function reportClusterLabel($clusterId): string
    {
        if ($clusterId === null || $clusterId === '') {
            return '-';
        }

        if ((string) $clusterId === '5') {
            return 'Lintas Klaster';
        }

        return 'Klaster '.$clusterId;
    }

    /**
     * Baris performance cluster 2-5 di report yang rekomendasinya masih kosong.
     */
    protected function getIncompletePerformanceRecommendations(Assessment $data): Collection
    {
        return $this->collectReportRecommendationRowsCore($data)->filter(function ($row) {
            if ($row['type'] !== 'performance') {
                return false;
            }
            $cluster = $this->performanceClusterId($row['p']);
            if ($cluster === '' || (int) $cluster < 2) {
                return false;
            }

            return trim((string) $row['p']->recomendation) === '';
        });
    }

    /**
     * @return \Illuminate\Http\RedirectResponse|null
     */
    protected function blockIfRecommendationsIncomplete(Assessment $data)
    {
        // Puskesmas hanya penerima rekomendasi, izinkan ekspor tanpa syarat
        if (!auth()->user()->hasAnyRole(['SuperAdmin', 'Kabupaten'])) {
            return null;
        }

        if ($this->getIncompletePerformanceRecommendations($data)->isEmpty()) {
            return null;
        }

        alert()->error(
            'Semua rekomendasi indikator kinerja wajib diisi sebelum mencetak laporan.',
            'Rekomendasi Belum Lengkap'
        );

        return redirect()->back();
    }

    /**
     * Validasi submit form report: semua baris performance wajib berisi rekomendasi.
     */
    protected function validateSubmittedPerformanceRecommendations(Assessment $data, Request $request): ?string
    {
        $reportRows = $this->collectReportRecommendationRowsCore($data)->filter(function ($row) {
            if ($row['type'] !== 'performance') {
                return false;
            }
            $cluster = $this->performanceClusterId($row['p']);

            return $cluster !== '' && (int) $cluster >= 2;
        });

        if ($reportRows->isEmpty()) {
            return null;
        }

        $submitted = [];
        if (is_array($request->recomendation)) {
            foreach ($request->recomendation as $key => $rec) {
                if (
                    isset($request->type[$key], $request->id[$key])
                    && $request->type[$key] === 'performance'
                ) {
                    $submitted[(int) $request->id[$key]] = trim((string) $rec);
                }
            }
        }

        foreach ($reportRows as $row) {
            $perfId = (int) $row['p']->id;
            if (!isset($submitted[$perfId]) || $submitted[$perfId] === '') {
                return 'Semua rekomendasi indikator kinerja wajib diisi sebelum menyimpan laporan.';
            }
        }

        return null;
    }

    public function exportWord($id)
    {
        $id = Crypt::decryptString($id);
        $data = Assessment::with([
            'admins',
            'subAssessment',
            'subAssessment.performance' => static function ($q) {
                $q->whereNull('performances.deleted_at')->with([
                    'indicator.category',
                    'indicator.subCategory',
                ]);
            },
            'subAssessment.management' => static function ($q) {
                $q->whereNull('managements.deleted_at')->with([
                    'indicator.category',
                    'indicator.subCategory',
                ]);
            },
        ])->findorfail($id);

        $blocked = $this->blockIfRecommendationsIncomplete($data);
        if ($blocked) {
            return $blocked;
        }

        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);

        $sectionStyle = [
            'marginTop' => \PhpOffice\PhpWord\Shared\Converter::pixelToTwip(60),
            'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::pixelToTwip(60),
            'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::pixelToTwip(60),
            'marginRight' => \PhpOffice\PhpWord\Shared\Converter::pixelToTwip(60),
        ];

        $section = $phpWord->addSection($sectionStyle);

        $phpWord->addParagraphStyle('pCenter', ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
        $section->addText(
            htmlspecialchars('LAPORAN PENILAIAN KINERJA TAHUN ' . $data->year),
            ['bold' => true, 'size' => 14],
            'pCenter'
        );
        $section->addText(
            htmlspecialchars('PERIODE: TRIWULAN ' . $data->type),
            ['bold' => true, 'size' => 12],
            'pCenter'
        );
        $section->addText(
            htmlspecialchars($data->admins->name . ' (' . $data->admins->code . ')'),
            ['bold' => true, 'size' => 12],
            'pCenter'
        );
        $section->addText(htmlspecialchars('Wilayah ' . $data->admins->region->name), ['size' => 11], 'pCenter');
        $section->addTextBreak(1);

        $tableStyle = ['cellMargin' => 50];
        $phpWord->addTableStyle('headerTable', $tableStyle);
        $table = $section->addTable('headerTable');

        $table->addRow();
        $table->addCell(1500)->addText('Nomor', ['bold' => true]);
        $table->addCell(8000)->addText(htmlspecialchars(': ' . $data->letter_number));
        
        $table->addRow();
        $table->addCell(1500)->addText('Lampiran', ['bold' => true]);
        $table->addCell(8000)->addText(htmlspecialchars(': ' . $data->lampiran));
        
        $table->addRow();
        $table->addCell(1500)->addText('Perihal', ['bold' => true]);
        $table->addCell(8000)->addText(htmlspecialchars(': Hasil Verifikasi Penilaian Kinerja Puskesmas ' . $data->admins->name . ' (' . $data->admins->code . ')'));
        
        $section->addTextBreak(1);
        $section->addText(htmlspecialchars('Sehubungan dengan laporan Penilaian Kinerja Puskesmas ' . $data->admins->name . ' (' . $data->admins->code . ') tahun ' . $data->year . ', kami sampaikan hasil verifikasi sebagai berikut:'));
        $section->addTextBreak(1);

        $fullWidthTable = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'width' => 100 * 50,
            'unit' => \PhpOffice\PhpWord\SimpleType\TblWidth::PERCENT,
            'layout' => \PhpOffice\PhpWord\Style\Table::LAYOUT_FIXED,
        ];
        $tableAss = $section->addTable($fullWidthTable);

        $tableAss->addRow();
        $tableAss->addCell(750)->addText('');
        $tableAss->addCell(1500)->addText(htmlspecialchars($data->admins->name . ' (' . $data->admins->code . ')'), ['bold' => true], 'pCenter');
        $tableAss->addCell(1100)->addText('Nilai Rata-rata', ['bold' => true], 'pCenter');
        $tableAss->addCell(1100)->addText('Nilai Konversi', ['bold' => true], 'pCenter');
        $tableAss->addCell(525)->addText('Nilai min', ['bold' => true], 'pCenter');
        $tableAss->addCell(525)->addText('Nilai max', ['bold' => true], 'pCenter');

        foreach ($data->subAssessment as $item) {
            $tableAss->addRow();
            $tableAss->addCell(750)->addText(htmlspecialchars($item->name), ['bold' => true]);

            $subTotal = ($item->name != 'MANAGEMENT') ? $item->sub_total_result . '%' : $item->sub_total_result;
            $tableAss->addCell(1500)->addText(htmlspecialchars($subTotal), null, 'pCenter');

            $rata = 0;
            $count = 0;
            $p_arr = [];

            if ($item->name != 'MANAGEMENT') {
                foreach ($item->performance as $p) {
                    if ($p->status == 2) {
                        $rata += $p->result;
                        $p_arr[] = $p->result;
                    }
                    $count += 1;
                }
                $rata_text = ($count != 0) ? round($rata / $count, 2) . '%' : '0';
            } else {
                foreach ($item->management as $p) {
                    if ($p->status == 2) {
                        $rata += $p->value;
                        $p_arr[] = $p->value;
                    }
                    $count += 1;
                }
                $rata_text = ($count != 0) ? (string) round($rata / $count, 2) : '0';
            }

            $nilaiKonversi = $this->reportNilaiKonversiForSubAssessment($item->name, $item->sub_total_result) . '%';

            $minVal = $p_arr ? round(min($p_arr), 2) : '-';
            $maxVal = $p_arr ? round(max($p_arr), 2) : '-';

            $tableAss->addCell(1100)->addText(htmlspecialchars((string) $rata_text), null, 'pCenter');
            $tableAss->addCell(1100)->addText(htmlspecialchars($nilaiKonversi), null, 'pCenter');
            $tableAss->addCell(525)->addText(htmlspecialchars((string) $minVal), null, 'pCenter');
            $tableAss->addCell(525)->addText(htmlspecialchars((string) $maxVal), null, 'pCenter');
        }

        $section->addTextBreak(1);

        $reportKonversiSummary = $this->buildReportKonversiSummary($data);
        $kategori = '<Belum Selesai>';
        if (!$reportKonversiSummary['complete']) {
            $kategori = 'Belum Selesai';
        } else {
            $kategori = $reportKonversiSummary['kategori_label'];
        }

        $textRun = $section->addTextRun();
        $textRun->addText(htmlspecialchars('Maka hasil penilaian kinerja ' . $data->admins->name . ' (' . $data->admins->code . ') tahun ' . $data->year . ', masuk dalam kategori puskesma dengan tingkat kinerja '));
        $textRun->addText(htmlspecialchars($kategori), ['bold' => true, 'underline' => 'single']);
        
        $section->addTextBreak(1);
        $section->addText(htmlspecialchars('Kami sampaikan ucapan selamat untuk Puskesmas ' . $data->admins->name . ' (' . $data->admins->code . ') atas kinerjanya selama tahun ' . $data->year . '. Untuk pencapaian yang lebih baik di tahun berikutnya, ada beberapa rekomendasi yang ingin kami sampaikan sebagai berikut:'));
        $section->addTextBreak(1);

        $reportRows = $this->collectReportRecommendationRowsCore($data);

        $tableRec = $section->addTable($fullWidthTable);

        $tableRec->addRow();
        $tableRec->addCell(300, ['valign' => 'center'])->addText('No', ['bold' => true], 'pCenter');
        $tableRec->addCell(500, ['valign' => 'center'])->addText('Klaster', ['bold' => true], 'pCenter');
        $tableRec->addCell(1100, ['valign' => 'center'])->addText('Kategori - Sub Kategori', ['bold' => true]);
        $tableRec->addCell(1400, ['valign' => 'center'])->addText('Hasil verifikasi', ['bold' => true]);
        $tableRec->addCell(1700, ['valign' => 'center'])->addText('Rekomendasi', ['bold' => true]);

        foreach ($reportRows as $idx => $row) {
            /** @var Performance|Management $p */
            $p = $row['p'];
            $type = $row['type'];

            $catName = $p->indicator ? ($p->indicator->category ? $p->indicator->category->name : '') : '';
            $subCatName = $p->indicator ? ($p->indicator->subCategory ? $p->indicator->subCategory->name : '') : '';
            $hasilLines = $this->buildReportHasilVerifikasiLines($p, $type, $data);

            $tableRec->addRow(null, ['cantSplit' => true]);
            $tableRec->addCell(300, ['valign' => 'top'])->addText(
                htmlspecialchars((string) ($row['indicator_number'] ?? $this->buildReportIndicatorNumber($p, $idx, $type))),
                null,
                'pCenter'
            );
            $tableRec->addCell(500, ['valign' => 'top'])->addText(htmlspecialchars($row['cluster_label']), null, 'pCenter');

            $cellCat = $tableRec->addCell(1100, ['valign' => 'top']);
            $cellCat->addText(htmlspecialchars($catName ?: '-'));
            $cellCat->addText(htmlspecialchars($subCatName ?: '-'), ['size' => 9]);

            $cellHasil = $tableRec->addCell(1400, ['valign' => 'top']);
            $cellHasil->addText(htmlspecialchars($hasilLines[0]));
            $cellHasil->addText(htmlspecialchars($hasilLines[1]), ['size' => 10, 'color' => '555555']);

            $recomText = strip_tags(str_replace(['<br />', '<br>', '<br/>'], "\n", (string) $p->recomendation));
            $cellRec = $tableRec->addCell(1700, ['valign' => 'top']);
            foreach (preg_split("/\r\n|\n|\r/", $recomText) as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '') {
                    $cellRec->addText(htmlspecialchars($trimmed));
                }
            }
        }

        $section->addTextBreak(1);
        $section->addText('Demikian kami sampaikan, atas perhatiannya diucapkan terimakasih.');
        
        $phpWord->addParagraphStyle('pRight', ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
        $section->addTextBreak(1);
        $section->addText(htmlspecialchars(\Auth::user()->region->name . ', ' . \Carbon\Carbon::now()->format('d F Y') . '.'), null, 'pRight');
        $section->addTextBreak(3);
        $section->addText('_____________________________', null, 'pRight');

        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $fileName = 'Laporan_Kinerja_' . str_replace(' ', '_', $data->admins->name) . '_' . $data->year . '.docx';
        $tempFile = storage_path('app/public/' . $fileName);
        
        if (ob_get_length()) {
            ob_clean();
        }
        
        $objWriter->save($tempFile);

        return response()->download($tempFile)->deleteFileAfterSend(true);
        $data = Assessment::with('admins', 'subAssessment')->findorfail($id);
        return view('admin.dinkes.main.assessment.report-download', compact('data', 'title'));
    }

    public function generateAllReport()
    {
        $admin = Admins::with('ownRole', 'region', 'assessments')->whereHas('ownRole', function ($q) {
            $q->where('role_id', 5);
        })->get();
        foreach ($admin as $item) {
            try {
                $data = new Assessment();
                $data->year = '2025';
                $data->type = 3;
                $data->is_open = 1;
                $data->user_id = $item->id;
                $data->save();

                $sub = new SubAssessment();
                $sub->a_id = $data->id;
                $sub->user_id = $item->id;
                $sub->name = 'CAKUPAN PENILAIAN KEGIATAN';
                $sub->save();

                $management = $sub->replicate();
                $management->name = 'MANAGEMENT';
                $management->save();

                $arrCluster = [2, 3, 4, 5];
                foreach ($arrCluster as $cluster) {
                    $clusterName = 'Klaster '.$cluster;
                    if ($cluster == 5) {
                        $clusterName = 'Lintas Klaster';
                    }
                    PartSubAssessment::create([
                        'a_id' => $data->id,
                        'sa_id' => $sub->id,
                        'user_id' => $item->id,
                        'cluster_type' => $cluster,
                        'cluster_name' => $clusterName
                    ]);
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                alert()->error('Something Went Wrong!', 'Opps!');
                return redirect()->back()->with('warning', 'Something Went Wrong!');
            }
        }
        alert()->success('Success', 'Generate laporan selesai.');
        return redirect()->route('admin.main.assessment.index');
    }

    public function StoreReport(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        DB::beginTransaction();
        try {
            $data = Assessment::findorfail($id);

            $data->letter_number = $request->letter_number;
            $data->lampiran = $request->lampiran;
            $data->save();

            if ($request->recomendation) {
                if (!$data->isInputOpen()) {
                    DB::commit();
                    alert()->warning(
                        'Nomor/lampiran tersimpan. Rekomendasi tidak diubah karena penilaian sudah ditutup (CLOSED).',
                        'Info'
                    );
                    return redirect()->back();
                }

                foreach ($request->recomendation as $key => $rec) {
                    if (!isset($request->type[$key], $request->id[$key])) {
                        continue;
                    }
                    if ($request->type[$key] == 'performance') {
                        $search = Performance::findorfail($request->id[$key]);
                        $search->recomendation = $rec;
                    } else {
                        $search = Management::findorfail($request->id[$key]);
                        $search->recomendation = $rec;
                    }
                    $search->save();
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            alert()->error('Something Went Wrong!', 'Opps!');
            return redirect()->back()->with('warning', 'Something Went Wrong!');
        }

        alert()->success('Success', 'Update Report Berhasil Tersimpan');
        return redirect()->back();
    }

    public function CreateAssessment()
    {
        $title = 'Tambah '.$this->title;
        return view('admin.dinkes.main.assessment.create', compact('title'));
    }

    public function StoreAssessment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_id' => 'required|integer|exists:admins,id',
            'year' => 'required|integer',
            'type' => 'required|integer',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
            $data = new Assessment();
            $data->year = $request->year;
            $data->type = $request->type;
            $data->is_open = 1;
            $data->user_id = $request->admin_id;
            $data->save();

            $sub = new SubAssessment();
            $sub->a_id = $data->id;
            $sub->user_id = $request->admin_id;
            $sub->name = 'CAKUPAN PENILAIAN KEGIATAN';
            $sub->save();

            $management = $sub->replicate();
            $management->name = 'MANAGEMENT';
            $management->save();

            $arrCluster = [2, 3, 4, 5];
            foreach ($arrCluster as $cluster) {
                $clusterName = 'Klaster '.$cluster;
                if ($cluster == 5) {
                    $clusterName = 'Lintas Klaster';
                }
                PartSubAssessment::create([
                    'a_id' => $data->id,
                    'sa_id' => $sub->id,
                    'user_id' => $request->admin_id,
                    'cluster_type' => $cluster,
                    'cluster_name' => $clusterName
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error($e->getMessage());
            alert()->error($e->getMessage(), 'Opps!');
            return redirect()->back()->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Tambah '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.main.assessment.index');
    }

    public function GenerateAllAssessment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'year' => 'required|integer',
            'type' => 'required|integer',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $regionId = null;
        if (Auth::user()->hasPermissionTo('assessment-admin')) {
            $regionId = $request->region_id; // Bisa null jika memilih Semua Kab/Kota
        } else if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
            $regionId = Auth::user()->region_id;
        } else {
            alert()->error('Unauthorized', 'Opps!');
            return redirect()->back();
        }

        $puskesmasQuery = Admins::whereHas('roles', function($q) {
            $q->where('name', 'Puskesmas');
        });
        
        if ($regionId) {
            $puskesmasQuery->where('region_id', $regionId);
        }
        
        $puskesmasList = $puskesmasQuery->get();
        
        if ($puskesmasList->count() == 0) {
            alert()->info('Tidak ada Puskesmas ditemukan di wilayah tersebut', 'Info');
            return redirect()->back();
        }

        DB::beginTransaction();
        try {
            $generatedCount = 0;
            foreach ($puskesmasList as $puskesmas) {
                $exists = Assessment::where('user_id', $puskesmas->id)
                    ->where('year', $request->year)
                    ->where('type', $request->type)
                    ->exists();

                if (!$exists) {
                    $data = new Assessment();
                    $data->year = $request->year;
                    $data->type = $request->type;
                    $data->is_open = 1;
                    $data->user_id = $puskesmas->id;
                    $data->save();

                    $sub = new SubAssessment();
                    $sub->a_id = $data->id;
                    $sub->user_id = $puskesmas->id;
                    $sub->name = 'CAKUPAN PENILAIAN KEGIATAN';
                    $sub->save();

                    $management = $sub->replicate();
                    $management->name = 'MANAGEMENT';
                    $management->save();

                    $arrCluster = [2, 3, 4, 5];
                    foreach ($arrCluster as $cluster) {
                        $clusterName = 'Klaster '.$cluster;
                        if ($cluster == 5) {
                            $clusterName = 'Lintas Klaster';
                        }
                        PartSubAssessment::create([
                            'a_id' => $data->id,
                            'sa_id' => $sub->id,
                            'user_id' => $puskesmas->id,
                            'cluster_type' => $cluster,
                            'cluster_name' => $clusterName
                        ]);
                    }
                    $generatedCount++;
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error($e->getMessage());
            alert()->error('Gagal membuat lembar kerja otomatis: '.$e->getMessage(), 'Error!');
            return redirect()->back();
        }

        if ($generatedCount > 0) {
            \LogActivity::addToLog('Generate Semua '.$this->title.' Tahun '.$request->year.' - Berhasil ('.$generatedCount.' data)');
            alert()->success('Success', $generatedCount.' Lembar Kerja Berhasil Tergenerate!');
        } else {
            alert()->info('Info', 'Semua Puskesmas di wilayah tersebut sudah memiliki Lembar Kerja untuk periode ini.');
        }
        return redirect()->route('admin.main.assessment.index');
    }

    public function EditAssessment($id)
    {
        $id = Crypt::decryptString($id);
        $data = Assessment::where('id', $id)->firstOrFail();
        $title = 'Edit '.$this->title;
        return view('admin.dinkes.main.assessment.edit', compact('data', 'title'));
    }

    public function UpdateAssessment(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        $validator = Validator::make($request->all(), [
            'year' => 'required|integer',
            'type' => 'required|integer',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = Assessment::findOrFail($id);
        $data->year = $request->year;
        $data->type = $request->type;
        $data->save();

        \LogActivity::addToLog('Edit '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Berhasil Tersimpan');
        return redirect()->route('admin.main.assessment.index');
    }

    public function DeleteAssessment($id)
    {
        $id = Crypt::decryptString($id);
        $data = Assessment::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Berhasil Terhapus');
        return redirect()->back();
    }

    public function openStatusAssessment($id)
    {
        $id = Crypt::decryptString($id);
        $data = Assessment::findOrFail($id);
        if ($data->is_open == 1) {
            alert()->success('Success', $this->title.' Berhasil Ditutup');
            $data->is_open = 0;
        } else {
            alert()->success('Success', $this->title.' Berhasil Dibuka');
            $data->is_open = 1;
        }
        $data->save();
        \LogActivity::addToLog('Update Status '.$this->title.' - '.$data->id);
        return redirect()->back();
    }

    public function importExcel(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $id = Crypt::decryptString($id);
        $assessment = Assessment::findOrFail($id);

        try {
            $file = $request->file('file');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());

            // Ambil semua data performances dan managements untuk assessment ini
            $performances = \App\Dinkes\Performance::where('a_id', $assessment->id)->get();
            $managements  = \App\Dinkes\Management::where('a_id', $assessment->id)->get();

            // ---- Build lookup untuk KINERJA ----
            // Key format: "c_id:sc_id_padded:orders_padded" => Performance model
            $perfByKey  = [];
            foreach ($performances as $perf) {
                $ind = \App\Dinkes\Indicator::find($perf->i_id);
                if (!$ind) continue;
                $key = $ind->c_id . ':' . str_pad($ind->sc_id, 2, '0', STR_PAD_LEFT) . ':' . str_pad($ind->orders, 2, '0', STR_PAD_LEFT);
                $perfByKey[$key] = $perf;
                // Juga simpan by nama untuk fallback
                $nameKey = 'name:' . strtolower(trim(strip_tags((string)$ind->name)));
                $perfByKey[$nameKey] = $perf;
            }

            // ---- Build lookup untuk MANAJEMEN ----
            // Key: nama indikator lowercase => Management model
            $mgmtByName = [];
            foreach ($managements as $mgmt) {
                $ind = \App\Dinkes\IndicatorManagement::find($mgmt->i_id);
                if (!$ind) continue;
                $nameKey = strtolower(trim(strip_tags((string)$ind->name)));
                $mgmtByName[$nameKey] = $mgmt;
            }

            // Build lookup maps: indicator name (cleaned) => model record
            $perfLookup = [];
            foreach ($performances as $perf) {
                $ind = \App\Dinkes\Indicator::find($perf->i_id);
                if ($ind) {
                    $key = strtolower(trim(strip_tags($ind->name)));
                    $perfLookup[$key] = $perf;
                }
            }

            $mgmtLookup = [];
            foreach ($managements as $mgmt) {
                $ind = \App\Dinkes\IndicatorManagement::find($mgmt->i_id);
                if ($ind) {
                    $key = strtolower(trim(strip_tags($ind->name)));
                    $mgmtLookup[$key] = $mgmt;
                }
            }

            $successCount = 0;

            $totalSheets = $spreadsheet->getSheetCount();
            for ($sheetIdx = 0; $sheetIdx < $totalSheets; $sheetIdx++) {
                $sheet = $spreadsheet->getSheet($sheetIdx);
                $rows  = $sheet->toArray();

                // Deteksi sheet berdasarkan judul
                // 'KLASTER 1' = Manajemen; 'KLASTER 2-5' = Kinerja
                $sheetTitle  = strtolower(trim($sheet->getTitle()));
                $isManajemen = str_contains($sheetTitle, 'klaster 1');
                $isKinerja   = (bool) preg_match('/klaster [2-9]/', $sheetTitle);

                if (!$isManajemen && !$isKinerja) continue;

                foreach ($rows as $rowIdx => $row) {
                    // Skip header rows (baris 0-5)
                    if ($rowIdx < 6) continue;

                    $col0 = trim((string)($row[0] ?? ''));
                    $col2 = trim((string)($row[2] ?? ''));

                    // Skip baris kosong
                    if (empty($col2)) continue;

                    if ($isManajemen) {
                        // ===== KLASTER 1 - MANAJEMEN =====
                        // col[0] = nomor urut (1, 2, 3, ...) dalam satu kategori
                        // col[1] = nama kategori/sub-klaster
                        // col[2] = nama indikator
                        // col[7] = NILAI HASIL (0, 4, 7, atau 10)
                        // col[8] = LINK DATA DUKUNG

                        if (!is_numeric($col0) || (int)$col0 < 1) continue;

                        $score    = (isset($row[7]) && is_numeric($row[7])) ? (float)$row[7] : null;
                        $evidence = isset($row[8]) ? trim((string)$row[8]) : '';

                        $excelName = strtolower(trim(strip_tags($col2)));
                        if (strlen($excelName) < 5) continue;

                        // Cari matching di mgmtByName (exact match dulu)
                        $matchedMgmt = null;
                        if (isset($mgmtByName[$excelName])) {
                            $matchedMgmt = $mgmtByName[$excelName];
                        } else {
                            // Fuzzy match
                            $bestScore = 0;
                            foreach ($mgmtByName as $dbName => $mgmt) {
                                // Coba prefix match (Excel sering terpotong)
                                $shorter = strlen($excelName) < strlen($dbName) ? $excelName : $dbName;
                                $longer  = strlen($excelName) >= strlen($dbName) ? $excelName : $dbName;
                                if (strlen($shorter) >= 10 && str_starts_with($longer, $shorter)) {
                                    $matchedMgmt = $mgmt;
                                    break;
                                }
                                // Similarity
                                $maxLen = max(strlen($dbName), strlen($excelName));
                                if ($maxLen > 0) {
                                    $sim = similar_text($dbName, $excelName) / $maxLen;
                                    if ($sim > $bestScore && $sim >= 0.65) {
                                        $bestScore   = $sim;
                                        $matchedMgmt = $mgmt;
                                    }
                                }
                            }
                        }

                        if ($matchedMgmt) {
                            // Score harus salah satu dari 0, 4, 7, 10
                            if ($score !== null && in_array((int)$score, [0, 4, 7, 10])) {
                                $matchedMgmt->value = (int)$score;
                            }
                            if (!empty($evidence)) {
                                $matchedMgmt->note = $evidence;
                            }
                            $matchedMgmt->save();
                            $successCount++;
                        }

                    } else {
                        // ===== KLASTER 2-5 - KINERJA =====
                        // col[0]  = nomor format "X:XX:XX" (c_id:sc_id:orders)
                        // col[2]  = SUB INDIKATOR (nama)
                        // col[9]  = Capaian Puskesmas TW 1
                        // col[10] = Capaian Puskesmas TW 2
                        // col[11] = Capaian Puskesmas TW 3
                        // col[12] = Capaian Puskesmas TW 4
                        // col[13] = SASARAN TAHUNAN (denominator)
                        // col[23] = SKOR KUMULATIF (untuk catatan)

                        if (empty($col0)) continue;

                        $numTW1 = (isset($row[9])  && is_numeric($row[9]))  ? (float)$row[9]  : 0;
                        $numTW2 = (isset($row[10]) && is_numeric($row[10])) ? (float)$row[10] : 0;
                        $numTW3 = (isset($row[11]) && is_numeric($row[11])) ? (float)$row[11] : 0;
                        $numTW4 = (isset($row[12]) && is_numeric($row[12])) ? (float)$row[12] : 0;
                        $denominator    = (isset($row[13]) && is_numeric($row[13])) ? (float)$row[13] : 0;
                        $totalNumerator = $numTW1 + $numTW2 + $numTW3 + $numTW4;
                        $evidence       = isset($row[23]) ? trim((string)$row[23]) : '';

                        // Skip baris yang tidak ada data apapun
                        if ($totalNumerator == 0 && $denominator == 0 && empty($evidence)) continue;

                        // Cari matching berdasarkan nomor "X:XX:XX"
                        $matchedPerf = null;
                        if (preg_match('/^(\d+):(\d+):(\d+)$/', $col0, $m)) {
                            $lookupKey = $m[1] . ':' . str_pad((int)$m[2], 2, '0', STR_PAD_LEFT) . ':' . str_pad((int)$m[3], 2, '0', STR_PAD_LEFT);
                            if (isset($perfByKey[$lookupKey])) {
                                $matchedPerf = $perfByKey[$lookupKey];
                            }
                        }

                        // Fallback: match berdasarkan nama indikator
                        if (!$matchedPerf) {
                            $excelName = strtolower(trim(strip_tags($col2)));
                            if (strlen($excelName) >= 5) {
                                $nameKey = 'name:' . $excelName;
                                if (isset($perfByKey[$nameKey])) {
                                    $matchedPerf = $perfByKey[$nameKey];
                                } else {
                                    $bestScore = 0;
                                    foreach ($performances as $perf) {
                                        $ind = \App\Dinkes\Indicator::find($perf->i_id);
                                        if (!$ind) continue;
                                        $dbName = strtolower(trim(strip_tags((string)$ind->name)));
                                        $maxLen = max(strlen($dbName), strlen($excelName));
                                        if ($maxLen > 0) {
                                            $sim = similar_text($dbName, $excelName) / $maxLen;
                                            if ($sim > $bestScore && $sim >= 0.7) {
                                                $bestScore   = $sim;
                                                $matchedPerf = $perf;
                                            }
                                        }
                                    }
                                }
                            }
                        }

                        if ($matchedPerf) {
                            $matchedPerf->numerator   = $totalNumerator;
                            $matchedPerf->denominator = $denominator;
                            if (!empty($evidence)) {
                                $matchedPerf->note = $evidence;
                            }
                            $matchedPerf->save();
                            $successCount++;
                        }
                    }
                }
            }

            alert()->success('Berhasil', "File Excel berhasil diproses. $successCount indikator berhasil diimport.");
            return redirect()->back();
        } catch (\Exception $e) {
            alert()->error('Gagal', 'Gagal memproses file Excel: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}