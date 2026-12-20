<?php

namespace App\Http\Controllers\Dinkes\Main;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Dinkes\Assessment;
use App\Dinkes\SubAssessment;
use App\Dinkes\PartSubAssessment;
use App\Dinkes\Indicator;
use App\Dinkes\IndicatorManagement;
use App\Dinkes\Management;
use App\Dinkes\Performance;
use Alert;
use Auth;

class SubAssessmentController extends Controller
{
    public $title = 'Sub Penilaian Kinerja Puskesmas';

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:assessment-user');
    }

    public function index(Request $request, $id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }

        if ($request->has('last_id')) {
            session(['assessment_nav' => [
                'page' => $request->page,
                'search' => $request->search,
                'last_id' => $request->last_id
            ]]);
        }

        $title = $this->title;
        $data = Assessment::with('admins', 'subAssessmentManagement')->where('id',
            $id)->firstorfail();
        $part = Assessment::with('admins', 'subAssessmentPerformance')->where('id',
            $id)->firstorfail();
        if (!Auth::user()->hasPermissionTo('assessment-admin')) {
            if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                if ($data->admins->region_id != Auth::user()->region_id) {
                    alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                    return redirect()->back()->withInput();
                }
            } else {
                if ($data->user_id != Auth::user()->id) {
                    alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                    return redirect()->back()->withInput();
                }
            }
        }
        $indicator = Indicator::select('indicators.*', 'categories.cluster as categories_cluster')
            ->join('categories', 'categories.id', '=', 'indicators.c_id')
            ->join('sub_categories', 'sub_categories.id', '=', 'indicators.sc_id')
            ->whereNull('categories.deleted_at')
            ->whereNull('sub_categories.deleted_at')
            ->get();
        $management = IndicatorManagement::count();
        $isPerizinan = $request->get('source') === 'perizinan';

        // ---------------------------------------------------------------------
        // Agregasi Indikator yang Butuh Validasi (status 1) dan Ditolak/Revisi (status 3)
        // Disatukan dari Klaster 1 (Manajemen) hingga Klaster 2-5 (Kegiatan)
        // ---------------------------------------------------------------------
        $mgmtSa = $data->subAssessmentManagement ? $data->subAssessmentManagement->first() : null;
        $perfSa = $part->subAssessmentPerformance;

        $partsByCluster = collect();
        if ($perfSa) {
            $partsByCluster = PartSubAssessment::where('sa_id', $perfSa->id)->get()->keyBy('cluster_type');
        }

        $allPending = collect();
        $allRevised = collect();
        $allRejected = collect();
        $pendingCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        $revisedCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        $rejectedCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

        // 1. Klaster 1 - Manajemen
        if ($mgmtSa) {
            $mgmts = Management::with('indicator')
                ->where('sa_id', $mgmtSa->id)
                ->whereIn('status', [1, 3])
                ->get();

            foreach ($mgmts as $m) {
                $encId = Crypt::encryptString((string)$m->id);
                $encSaId = Crypt::encryptString((string)$mgmtSa->id);
                $indCode = $m->indicator ? $m->indicator->orders : '-';
                $indName = $m->indicator ? $m->indicator->name : '-';
                $jumpUrl = route('admin.main.management.index', $encSaId) . '?status_filter=' . $m->status . '#row' . $m->i_id;

                $docUrl = $m->document ? route('admin.main.management.preview', $encId) : null;
                $docDownloadUrl = $m->document ? route('admin.main.management.download', $encId) : null;

                $isRevised = ($m->status == 1 && !empty($m->note));

                $itemObj = (object)[
                    'id' => $m->id,
                    'encrypted_id' => $encId,
                    'type' => 'management',
                    'cluster_type' => 1,
                    'cluster_name' => 'Klaster 1 (Manajemen Inti)',
                    'part_id' => null,
                    'encrypted_part_id' => null,
                    'sa_id' => $mgmtSa->id,
                    'encrypted_sa_id' => $encSaId,
                    'indicator_id' => $m->i_id,
                    'indicator_code' => $indCode,
                    'indicator_name' => $indName,
                    'value_display' => 'Skala: ' . $m->value,
                    'raw_value' => $m->value,
                    'document' => $m->document,
                    'document_url' => $docUrl,
                    'document_download_url' => $docDownloadUrl,
                    'document_filename' => $m->document ? basename($m->document) : null,
                    'document_link' => $m->document_link,
                    'note' => $m->note,
                    'is_revised' => $isRevised,
                    'status' => (int)$m->status,
                    'jump_url' => $jumpUrl,
                    'validation_url' => route('admin.main.management.validation', $encId),
                    'updated_at' => $m->updated_at ? $m->updated_at->format('d/m/Y H:i') : '-'
                ];

                if ($m->status == 1) {
                    $allPending->push($itemObj);
                    $pendingCounts[1]++;
                    if ($isRevised) {
                        $allRevised->push($itemObj);
                        $revisedCounts[1]++;
                    }
                } elseif ($m->status == 3) {
                    $allRejected->push($itemObj);
                    $rejectedCounts[1]++;
                }
            }
        }

        // 2. Klaster 2 s/d 5 - Cakupan Penilaian Kegiatan (Performance)
        if ($perfSa) {
            $perfs = Performance::with('indicator.category', 'indicator.subCategory')
                ->where('sa_id', $perfSa->id)
                ->whereIn('status', [1, 3])
                ->get();

            foreach ($perfs as $p) {
                $cType = $p->indicator && $p->indicator->category ? (int)$p->indicator->category->cluster : 2;
                $partModel = $partsByCluster->get($cType);
                $partId = $partModel ? $partModel->id : null;
                $encPartId = $partId ? Crypt::encryptString((string)$partId) : null;
                $encId = Crypt::encryptString((string)$p->id);
                $encSaId = Crypt::encryptString((string)$perfSa->id);

                $catOrders = $p->indicator && $p->indicator->category ? $p->indicator->category->orders : '';
                $subOrders = $p->indicator && $p->indicator->subCategory ? $p->indicator->subCategory->orders : '';
                $indOrders = $p->indicator ? $p->indicator->orders : '';
                $code = trim("{$catOrders}.{$subOrders}.{$indOrders}", '.');

                $capaian = ($p->denominator > 0) ? round(($p->numerator / $p->denominator) * 100, 2) : 0;
                $valDisplay = "N: {$p->numerator} / D: {$p->denominator} ({$capaian}%)";

                $cName = 'Klaster ' . $cType;
                if ($cType == 2) $cName = 'Klaster 2 (Ibu & Anak)';
                elseif ($cType == 3) $cName = 'Klaster 3 (Usia Produktif & Lansia)';
                elseif ($cType == 4) $cName = 'Klaster 4 (Penyakit Menular)';
                elseif ($cType == 5) $cName = 'Lintas Klaster';

                $jumpUrl = $encPartId ? (route('admin.main.performance.index', $encPartId) . '?status_filter=' . $p->status . '#row' . $p->i_id) : '#';
                $docUrl = $p->document ? route('admin.main.performance.preview', $encId) : null;
                $docDownloadUrl = $p->document ? route('admin.main.performance.download', $encId) : null;

                $isRevised = ($p->status == 1 && !empty($p->note));

                $itemObj = (object)[
                    'id' => $p->id,
                    'encrypted_id' => $encId,
                    'type' => 'performance',
                    'cluster_type' => $cType,
                    'cluster_name' => $cName,
                    'part_id' => $partId,
                    'encrypted_part_id' => $encPartId,
                    'sa_id' => $perfSa->id,
                    'encrypted_sa_id' => $encSaId,
                    'indicator_id' => $p->i_id,
                    'indicator_code' => $code,
                    'indicator_name' => $p->indicator ? $p->indicator->name : '-',
                    'value_display' => $valDisplay,
                    'raw_value' => $capaian,
                    'numerator' => $p->numerator,
                    'denominator' => $p->denominator,
                    'document' => $p->document,
                    'document_url' => $docUrl,
                    'document_download_url' => $docDownloadUrl,
                    'document_filename' => $p->document ? basename($p->document) : null,
                    'document_link' => $p->document_link,
                    'note' => $p->note,
                    'is_revised' => $isRevised,
                    'status' => (int)$p->status,
                    'jump_url' => $jumpUrl,
                    'validation_url' => route('admin.main.performance.validation', $encId),
                    'updated_at' => $p->updated_at ? $p->updated_at->format('d/m/Y H:i') : '-'
                ];

                if ($p->status == 1) {
                    $allPending->push($itemObj);
                    if (isset($pendingCounts[$cType])) {
                        $pendingCounts[$cType]++;
                    }
                    if ($isRevised) {
                        $allRevised->push($itemObj);
                        if (isset($revisedCounts[$cType])) {
                            $revisedCounts[$cType]++;
                        }
                    }
                } elseif ($p->status == 3) {
                    $allRejected->push($itemObj);
                    if (isset($rejectedCounts[$cType])) {
                        $rejectedCounts[$cType]++;
                    }
                }
            }
        }

        return view('admin.dinkes.main.sub_assessment.index',
            compact('data', 'title', 'indicator', 'management', 'part', 'isPerizinan', 'request',
                'allPending', 'allRevised', 'allRejected', 'pendingCounts', 'revisedCounts', 'rejectedCounts'));
    }
}
