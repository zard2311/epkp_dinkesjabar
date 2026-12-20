<?php

namespace App\Http\Controllers\Dinkes\Main;

use App\Dinkes\PartSubAssessment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Dinkes\Main\Concerns\RedirectsToClusterList;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Dinkes\Category;
use App\Dinkes\Indicator;
use App\Dinkes\Assessment;
use App\Dinkes\SubAssessment;
use App\Dinkes\Performance;
use App\Exports\PerformancePerPuskesmasExport;
use Carbon\Carbon;
use Alert;
use Auth;
use DB;
use Storage;
use Excel;

class PerformanceController extends Controller
{
    use RedirectsToClusterList;

    public $title = 'Penilaian Kegiatan';

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:assessment-user', [
            'only' =>
                [
                    'index',
                    'StorePerformance',
                    'updatePerformance',
                    'DeletePerformance',
                    'countSubTotalResult',
                    'download',
                ]
        ]);

        $this->middleware('permission:assessment-kabupaten', [
            'only' =>
                [
                    'validation',
                ]
        ]);
    }

    public function index(Request $request, $id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }
        $partAssessment = PartSubAssessment::findOrFail($id);
        $sa_id = $partAssessment->sa_id ?? 0;
        $cluster = $partAssessment->cluster_type ?? 0;
        $subAssessment = SubAssessment::with('assessment', 'admins.region')->findorfail($sa_id);
        if (!Auth::user()->hasPermissionTo('assessment-admin')) {
            if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                    alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                    return redirect()->back()->withInput();
                }
            } else {
                if ($subAssessment->user_id != Auth::user()->id) {
                    alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                    return redirect()->back()->withInput();
                }
            }
        }

        $a_id = $subAssessment->a_id;
        $search = $request->get('search');
        $status_filter = $request->get('status_filter');
        $title = $this->title;
        $category = Category::where('cluster', $cluster)->orderBy('orders')->get();
        $data = Indicator::with([
            'subCategory',
            'performance' => function ($query) use ($sa_id) {
                $query->where('sa_id', $sa_id);
            }
        ])
            ->join('sub_categories', 'sub_categories.id', '=', 'indicators.sc_id')
            ->join('categories', 'categories.id', '=', 'indicators.c_id')
            ->whereNull('categories.deleted_at')
            ->whereNull('sub_categories.deleted_at')
            ->where(function ($query) use ($search) {
                $query->where('indicators.name', 'like', '%' . $search . '%')
                      ->orWhere('sub_categories.name', 'like', '%' . $search . '%')
                      ->orWhere('categories.name', 'like', '%' . $search . '%');
            })->select([
                    'indicators.*',
                    'sub_categories.orders as sc_order',
                    'categories.orders as c_order',
                ])->where(
                'categories.cluster',
                $cluster
            )->orderBy('c_order')->orderBy('sc_order')->orderBy('orders')->get();

        $catSummary = [];
        foreach ($category as $cat) {
            $catSummary[$cat->id] = ['total' => 0, 'filled' => 0, 'validated' => 0];
        }
        foreach ($data as $ind) {
            if (isset($catSummary[$ind->c_id])) {
                $catSummary[$ind->c_id]['total']++;
                if ($ind->performance) {
                    $catSummary[$ind->c_id]['filled']++;
                    if ($ind->performance->status == 2) {
                        $catSummary[$ind->c_id]['validated']++;
                    }
                }
            }
        }

        // Filter by status (PHP-side on collection)
        if ($status_filter) {
            $data = $data->filter(function ($item) use ($status_filter) {
                $perf = $item->performance;
                switch ($status_filter) {
                    case 'belum_diinput':
                        return $perf === null;
                    case 'menunggu':
                        return $perf !== null && $perf->status == 1;
                    case 'divalidasi':
                        return $perf !== null && ($perf->status == 2 || $perf->status == 3);
                    case 'dinonaktifkan':
                        return $perf !== null && $perf->is_nonactive == 1;
                    default:
                        return true;
                }
            })->values();
        }

        $currentAssessment = $subAssessment->assessment;
        $prevPerformances = collect();
        if ($currentAssessment && $currentAssessment->type > 1) {
            $prevAssessment = Assessment::where('user_id', $currentAssessment->user_id)
                ->where('year', $currentAssessment->year)
                ->where('type', $currentAssessment->type - 1)
                ->first();
            if ($prevAssessment) {
                $prevPerformances = Performance::where('a_id', $prevAssessment->id)->get()->keyBy('i_id');
            }
        }

        return view(
            'admin.dinkes.main.performance.index',
            compact('title', 'data', 'category', 'sa_id', 'a_id', 'subAssessment', 'partAssessment', 'id', 'status_filter', 'catSummary', 'prevPerformances')
        );
    }

    public function export($id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }
        $partAssessment = PartSubAssessment::findOrFail($id);
        $sa_id = $partAssessment->sa_id ?? 0;
        $cluster = $partAssessment->cluster_type ?? 0;
        $subAssessment = SubAssessment::with('assessment', 'admins')->findorfail($sa_id);
        if (!Auth::user()->hasPermissionTo('assessment-admin')) {
            if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                    alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                    return redirect()->back()->withInput();
                }
            } else {
                if ($subAssessment->user_id != Auth::user()->id) {
                    alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                    return redirect()->back()->withInput();
                }
            }
        }

        $a_id = $subAssessment->a_id;
        $title = $this->title;
        $category = Category::where('cluster', $cluster)->orderBy('orders')->get();
        $data = Indicator::with([
            'performance' => function ($query) use ($sa_id) {
                $query->where('sa_id', $sa_id);
            }
        ])
            ->join('sub_categories', 'sub_categories.id', '=', 'indicators.sc_id')
            ->join('categories', 'categories.id', '=', 'indicators.c_id')
            ->whereNull('categories.deleted_at')
            ->whereNull('sub_categories.deleted_at')
            ->select([
                'indicators.*',
                'sub_categories.orders as sc_order',
                'categories.orders as c_order',
            ])->where(
                'categories.cluster',
                $cluster
            )->orderBy('c_order')->orderBy('sc_order')->orderBy('orders')->get();

        return Excel::download(
            new PerformancePerPuskesmasExport(
                $id,
                $data,
                $category,
                $subAssessment,
                $partAssessment
            ),
            Carbon::now() . '-' . $partAssessment->cluster_name . '-Cakupan Penilaian Kegiatan ' . '-' . $subAssessment->admins->name . '-' . $subAssessment->admins->region->name . '.xlsx'
        );
    }

    public function download($id)
    {
        try {
            $id = Crypt::decryptString($id);
            $data = Performance::findOrFail($id);

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                $subAssessment = SubAssessment::with('admins')->find($data->sa_id);
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return redirect()->back()->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return redirect()->back()->withInput();
                    }
                }
            }
            return Storage::download($data->document);
        } catch (\Exception $e) {
            alert()->error($e->getMessage(), 'Opps!');
            return redirect()->back()->with('warning', 'Something Went Wrong!');
        }
    }

    public function preview($id)
    {
        try {
            $id = Crypt::decryptString($id);
            $data = Performance::findOrFail($id);

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                $subAssessment = SubAssessment::with('admins')->find($data->sa_id);
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        abort(403, 'Akses ditolak.');
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        abort(403, 'Akses ditolak.');
                    }
                }
            }

            if (!$data->document || !Storage::exists($data->document)) {
                abort(404, 'Dokumen tidak ditemukan.');
            }

            $file = Storage::get($data->document);
            $mimeType = Storage::mimeType($data->document);
            $filename = basename($data->document);

            return response((string) $file, 200)
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
        } catch (\Exception $e) {
            abort(404, 'Dokumen tidak ditemukan.');
        }
    }

    public function StorePerformance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'numerator' => 'required|numeric',
            'denominator' => 'required|numeric',
            'sa_id' => 'required',
            'part_id' => 'required',
            'i_id' => 'required',
            'tag' => 'required',
            'document' => 'max:20480|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            'document_need' => 'required',
            'document_link' => 'nullable',
        ]);

        if ($validator->fails()) {
            alert()->error($validator->messages()->first(), 'Opps!');
            return $this->redirectToPerformanceCluster($request)->withErrors($validator)->withInput();
        }

        if ($request->numerator != 0 and $request->denominator != 0) {
            if ($request->document_need != 0) {
                if ($request->document_link == null) {
                    $validator = Validator::make($request->all(), [
                        'document' => 'required|max:20480|mimes:pdf,doc,docx,csv,xls,xlsx,jpg,jpeg,png',
                    ]);
                    if ($validator->fails()) {
                        alert()->error($validator->messages()->first(), 'Opps!');
                        return $this->redirectToPerformanceCluster($request)->withErrors($validator)->withInput();
                    }
                }
            }
        }

        DB::beginTransaction();

        try {
            $sa_id = Crypt::decryptString($request->sa_id);
            $subAssessment = SubAssessment::with('assessment', 'admins')->find($sa_id);
            if (!$subAssessment) {
                alert()->error('ID Sub Assessment tidak valid', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->withInput();
            }

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToPerformanceCluster($request)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToPerformanceCluster($request)->withInput();
                    }
                }
            }

            $i_id = Crypt::decryptString($request->i_id);
            $indicator = Indicator::find($i_id);
            if (!$indicator) {
                alert()->error('ID Indikator tidak valid', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->withInput();
            }

            $check = Performance::where('a_id', $subAssessment->assessment->id)
                ->where('i_id', $indicator->id)
                ->where('sa_id', $subAssessment->id)
                ->first();
            if ($check) {
                alert()->error('Data sudah terinput', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->withInput();
            }

            // ---------------------------------------------------------------
            // Hitung Numerator:
            // - numerator_input = nilai murni yang diinput user TW ini (selalu disimpan apa adanya)
            // - numerator = nilai kumulatif (dipakai untuk kalkulasi):
            //   jika is_cumulative_numerator=1 && TW>1 → prev_numerator + penambahan_TW_ini
            //   selain itu → sama dengan numerator_input
            // ---------------------------------------------------------------
            if ($indicator->is_cumulative_numerator == 1 && $subAssessment->assessment->type > 1) {
                // Ambil penambahan murni TW ini (dari field cumulative_addition di form)
                $twAddition = $request->has('cumulative_addition') ? (float)$request->cumulative_addition : (float)$request->numerator;
                $finalNumeratorInput = $twAddition; // simpan penambahan murni

                // Cari numerator kumulatif TW sebelumnya
                $prevAssessment = Assessment::where('user_id', $subAssessment->assessment->user_id)
                    ->where('year', $subAssessment->assessment->year)
                    ->where('type', $subAssessment->assessment->type - 1)
                    ->first();
                $prevPerf = $prevAssessment ? Performance::where('a_id', $prevAssessment->id)->where('i_id', $indicator->id)->first() : null;
                $prevNumerator = $prevPerf ? (float)$prevPerf->numerator : 0;
                $finalNumerator = $prevNumerator + $twAddition;
            } else {
                // Non-kumulatif atau TW1: numerator_input = numerator = nilai yang diinput
                $finalNumeratorInput = (float)$request->numerator;
                $finalNumerator = $finalNumeratorInput;
            }
            // Denominator: selalu pakai inputan terakhir (tidak dikumulatif)
            $finalDenominator = (float)$request->denominator;

            $data = new Performance();
            $data->numerator = $finalNumerator;        // nilai kumulatif (untuk kalkulasi)
            if (\Illuminate\Support\Facades\Schema::hasColumn('performances', 'numerator_input')) {
                $data->numerator_input = $finalNumeratorInput; // nilai murni per-TW (tidak pernah berubah)
            }
            $data->denominator = $finalDenominator;
            $data->user_id = Auth::user()->id;
            $data->a_id = $subAssessment->assessment->id;
            $data->i_id = $indicator->id;
            $data->sa_id = $subAssessment->id;
            $data->status = 1;
            if ($finalNumerator == 0 and $finalDenominator == 0) {
                $resultOld = 100;
            } else {
                if ($indicator->is_times == 1) {
                    $resultOld = ($finalDenominator == 0) ? 0 : ($finalNumerator / $finalDenominator * 100);
                } else {
                    $resultOld = ($finalDenominator == 0) ? 0 : ($finalNumerator / $finalDenominator);
                }
            }
            $data->result_old = $resultOld;

            if ($data->indicator->target_type == 1) {
                if ($resultOld >= $data->indicator->target) {
                    $result = 100;
                } else {
                    $numerator = $finalNumerator;
                    $denominator = $finalDenominator;
                    if ($numerator == 0 and $denominator == 0) {
                        $result = 100;
                    } else {
                        if ($denominator == 0) {
                            $result = 0;
                        } else {
                            if ($data->indicator->is_times == 1) {
                                $result = $numerator / ($denominator * $data->indicator->target / 100) * 100;
                            } else {
                                $result = $numerator / ($denominator * $data->indicator->target / 100);
                            }

                        }
                    }
                }
            } else {
                if ($resultOld < $data->indicator->target) {
                    $result = 100;
                } else {
                    $numerator = $finalNumerator;
                    $denominator = $finalDenominator;
                    $oldResult = $resultOld;
                    if ($numerator == 0 and $denominator == 0) {
                        $result = 100;
                    } else {
                        if ($denominator == 0) {
                            $result = 0;
                        } else {
                            if ($data->indicator->exclude_conversion == 0) {
                                $result = 100 - ((($oldResult - $data->indicator->target) / (100 - $data->indicator->target)) * 100);
                            } else {
                                $result = 0;
                            }
                        }
                    }
                }
            }
            $data->result = $result;
            if ($request->document_link != null) {
                $data->document_link = $request->document_link;
            }
            $data->save();

            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $path = '/document/performance';
                $storagePath = Storage::disk('local')->put($path, $file);
                $data->document = $storagePath;
                $data->save();
            }

            $subAssessment->total_filled += 1;
            $update = $this->countSubTotalResult($subAssessment);
            if (!$update) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
            }

            $partAssessment = PartSubAssessment::findOrFail($request->part_id);
            $partAssessment->total_filled += 1;
            $updatePart = $this->countPartSubTotalResult($partAssessment);
            if (!$updatePart) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
            }

            DB::commit();

            try {
                $regId = Auth::user()->region_id ?? null;
                if ($regId) {
                    app(\App\Services\NumeratorRecalculationService::class)->syncPerformancePerRegionsSingle(
                        (int)$regId,
                        (int)$indicator->id,
                        (int)$subAssessment->assessment->year,
                        (int)$subAssessment->assessment->type
                    );
                }
            } catch (\Exception $e) {
                \Log::warning("syncPerformancePerRegionsSingle store failed: " . $e->getMessage());
            }

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error($e->getMessage());
            alert()->error($e->getMessage(), 'Opps!');
            return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Tambah ' . $this->title . ' - ' . $data->id);
        alert()->success('Success', $this->title . ' Baru Berhasil Tersimpan');
        return $this->redirectToPerformanceCluster($request);
    }

    public function countSubTotalResult($subAssessment)
    {
        try {
            $getIndicatorCount = Indicator::count();
            $getAllPerformance = Performance::where('sa_id', $subAssessment->id)->get();
            $sum = 0;
            $sum_sa = 0;
            $actualVerified = 0;
            $actualFilled = 0;
            if ($getAllPerformance->isNotEmpty()) {
                foreach ($getAllPerformance as $item) {
                    if ($item->status == 2) {
                        $sum += $item->result;
                        $actualVerified++;
                    }
                    if ($item->result !== null && $item->result !== '') {
                        $actualFilled++;
                    }
                    $sum_sa += $item->result;
                }
            }
            $subAssessment->total_verified = $actualVerified;
            $subAssessment->total_filled = max($subAssessment->total_filled, $actualFilled, $actualVerified);
            $subAssessment->sub_total_result = ($getIndicatorCount > 0) ? ($sum / $getIndicatorCount) : 0;
            $subAssessment->sub_total_sa = ($getIndicatorCount > 0) ? ($sum_sa / $getIndicatorCount) : 0;
            if ($subAssessment->total_verified >= $getIndicatorCount) {
                $subAssessment->status = 1;
            } else {
                $subAssessment->status = 0;
            }
            if ($subAssessment->total_filled >= $getIndicatorCount) {
                $subAssessment->status_sa = 1;
            } else {
                $subAssessment->status_sa = 0;
            }
            $subAssessment->save();

        } catch (\Exception $e) {
            return false;
        }
        return true;
    }

    public function countPartSubTotalResult(PartSubAssessment $partAssessment)
    {
        try {
            $getIndicatorCount = Indicator::select(
                'indicators.*',
                'categories.cluster as categories_cluster'
            )->join(
                    'categories',
                    'categories.id',
                    '=',
                    'indicators.c_id'
                )->join(
                    'sub_categories',
                    'sub_categories.id',
                    '=',
                    'indicators.sc_id'
                )->whereNull('categories.deleted_at')
                ->whereNull('sub_categories.deleted_at')
                ->where(
                    'categories.cluster',
                    $partAssessment->cluster_type
                )->count();
            $getAllPerformance = Performance::join(
                'indicators',
                'indicators.id',
                '=',
                'performances.i_id'
            )->join(
                    'categories',
                    'categories.id',
                    '=',
                    'indicators.c_id'
                )->join(
                    'sub_categories',
                    'sub_categories.id',
                    '=',
                    'indicators.sc_id'
                )->select([
                        'performances.*',
                        'categories.cluster as categories_cluster'
                    ])->whereNull('categories.deleted_at')
                    ->whereNull('sub_categories.deleted_at')
                    ->where(
                    'categories.cluster',
                    $partAssessment->cluster_type
                )->where('sa_id', $partAssessment->sa_id)->get();
            $sum = 0;
            $sum_sa = 0;
            $actualVerified = 0;
            $actualFilled = 0;
            if ($getAllPerformance->isNotEmpty()) {
                foreach ($getAllPerformance as $item) {
                    if ($item->status == 2) {
                        $sum += $item->result;
                        $actualVerified++;
                    }
                    if ($item->result !== null && $item->result !== '') {
                        $actualFilled++;
                    }
                    $sum_sa += $item->result;
                }
            }
            $partAssessment->total_verified = $actualVerified;
            $partAssessment->total_filled = max($partAssessment->total_filled, $actualFilled, $actualVerified);
            $partAssessment->sub_total_result = ($getIndicatorCount > 0) ? ($sum / $getIndicatorCount) : 0;
            $partAssessment->sub_total_sa = ($getIndicatorCount > 0) ? ($sum_sa / $getIndicatorCount) : 0;
            if ($partAssessment->total_verified >= $getIndicatorCount) {
                $partAssessment->status = 1;
            } else {
                $partAssessment->status = 0;
            }
            if ($partAssessment->total_filled >= $getIndicatorCount) {
                $partAssessment->status_sa = 1;
            } else {
                $partAssessment->status_sa = 0;
            }
            $partAssessment->save();

        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
        return true;
    }

    public function updatePerformance(Request $request, $id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }
        $validator = Validator::make($request->all(), [
            'numerator' => 'required|numeric',
            'denominator' => 'required|numeric',
            'part_id' => 'required',
            'tag' => 'required',
            'document' => 'max:20480|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            'document_link' => 'nullable',
        ]);

        if ($validator->fails()) {
            alert()->error($validator->messages()->first(), 'Opps!');
            return $this->redirectToPerformanceCluster($request)->withErrors($validator)->withInput();
        }
        DB::beginTransaction();

        try {
            $data = Performance::with('indicator')->findorfail($id);
            if (!$data) {
                alert()->error('Data tidak ditemukan', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->withInput();
            }

            // Proteksi penguncian: jika indikator sudah divalidasi oleh Dinkes, akun Puskesmas tidak boleh edit
            if ($data->status == 2 && !Auth::user()->hasAnyRole(['SuperAdmin', 'Kabupaten'])) {
                alert()->error('Indikator ini sudah divalidasi oleh Dinas Kesehatan dan tidak dapat diedit kembali.', 'Akses Ditolak');
                return $this->redirectToPerformanceCluster($request)->withInput();
            }

            $status = $data->status;

            // ---------------------------------------------------------------
            // Hitung Numerator (update/edit):
            // - numerator_input = nilai murni yang diinput user TW ini (selalu disimpan apa adanya)
            // - numerator = nilai kumulatif (dipakai untuk kalkulasi)
            // ---------------------------------------------------------------
            if ($data->indicator && $data->indicator->is_cumulative_numerator == 1) {
                $assessment = $data->subAssessment ? $data->subAssessment->assessment : null;
                if ($assessment && $assessment->type > 1) {
                    $twAddition = $request->has('cumulative_addition') ? (float)$request->cumulative_addition : (float)$request->numerator;
                    $finalNumeratorInput = $twAddition;

                    $prevAssessment = Assessment::where('user_id', $assessment->user_id)
                        ->where('year', $assessment->year)
                        ->where('type', $assessment->type - 1)
                        ->first();
                    $prevPerf = $prevAssessment ? Performance::where('a_id', $prevAssessment->id)->where('i_id', $data->indicator->id)->first() : null;
                    $prevNumerator = $prevPerf ? (float)$prevPerf->numerator : 0;
                    $finalNumerator = $prevNumerator + $twAddition;
                } else {
                    // Kumulatif tapi TW1: numerator_input = numerator = nilai input
                    $finalNumeratorInput = (float)$request->numerator;
                    $finalNumerator = $finalNumeratorInput;
                }
            } else {
                // Non-kumulatif: numerator_input = numerator = nilai input
                $finalNumeratorInput = (float)$request->numerator;
                $finalNumerator = $finalNumeratorInput;
            }
            // Denominator: selalu pakai inputan terakhir (tidak dikumulatif)
            $finalDenominator = (float)$request->denominator;

            $wasRejected = ($data->status == 3 || !empty($data->note));
            $data->status = 1;
            if ($wasRejected) {
                $data->note = !empty($data->note) ? $data->note : 'Telah diperbaiki oleh Puskesmas';
            } else {
                $data->note = null;
            }
            $data->numerator = $finalNumerator;         // nilai kumulatif (untuk kalkulasi)
            if (\Illuminate\Support\Facades\Schema::hasColumn('performances', 'numerator_input')) {
                $data->numerator_input = $finalNumeratorInput; // nilai murni per-TW (tidak pernah berubah)
            }
            $data->denominator = $finalDenominator;
            $data->user_id = Auth::user()->id;

            if ($finalNumerator == 0 and $finalDenominator == 0) {
                $resultOld = 100;
            } else {
                if ($data->indicator) {
                    if ($data->indicator->is_times == 1) {
                        $resultOld = ($finalDenominator == 0) ? 0 : ($finalNumerator / $finalDenominator * 100);
                    } else {
                        $resultOld = ($finalDenominator == 0) ? 0 : ($finalNumerator / $finalDenominator);
                    }
                } else {
                    $resultOld = ($finalDenominator == 0) ? 0 : ($finalNumerator / $finalDenominator * 100);
                }
            }
            $data->result_old = $resultOld;

            if ($data->indicator->target_type == 1) {
                if ($resultOld >= $data->indicator->target) {
                    $result = 100;
                } else {
                    $numerator = $finalNumerator;
                    $denominator = $finalDenominator;
                    if ($numerator == 0 and $denominator == 0) {
                        $result = 100;
                    } else {
                        if ($denominator == 0) {
                            $result = 0;
                        } else {
                            if ($data->indicator->is_times == 1) {
                                $result = $numerator / ($denominator * $data->indicator->target / 100) * 100;
                            } else {
                                $result = $numerator / ($denominator * $data->indicator->target / 100);
                            }

                        }
                    }
                }
            } else {
                if ($resultOld < $data->indicator->target) {
                    $result = 100;
                } else {
                    $numerator = $finalNumerator;
                    $denominator = $finalDenominator;
                    $oldResult = $resultOld;
                    if ($numerator == 0 and $denominator == 0) {
                        $result = 100;
                    } else {
                        if ($denominator == 0) {
                            $result = 0;
                        } else {
                            if ($data->indicator->exclude_conversion == 0) {
                                $result = 100 - ((($oldResult - $data->indicator->target) / (100 - $data->indicator->target)) * 100);
                            } else {
                                $result = 0;
                            }
                        }
                    }
                }
            }
            $data->result = $result;
            if ($request->document_link != null) {
                $data->document_link = $request->document_link;
            }
            $data->save();

            $subAssessment = SubAssessment::with('admins')->find($data->sa_id);
            if ($status == 2) {
                $subAssessment->total_verified -= 1;
                $subAssessment->save();
            }
            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToPerformanceCluster($request)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToPerformanceCluster($request)->withInput();
                    }
                }
            }

            $update = $this->countSubTotalResult($subAssessment);
            if (!$update) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
            }

            $partAssessment = PartSubAssessment::findOrFail($request->part_id);
            if ($status == 2) {
                $partAssessment->total_verified -= 1;
            }
            $updatePart = $this->countPartSubTotalResult($partAssessment);
            if (!$updatePart) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
            }

            if ($request->hasFile('document')) {
                $filename = null;
                if ($data->document) {
                    $filename = $data->document;
                }
                if ($filename != null) {
                    if (Storage::exists($filename)) {
                        Storage::delete($filename);
                    }
                }

                $file = $request->file('document');
                $path = '/document/performance';
                $storagePath = Storage::disk('local')->put($path, $file);
                $data->document = $storagePath;
                $data->save();
            }

            DB::commit();

            try {
                $regId = $subAssessment->admins->region_id ?? (Auth::user()->region_id ?? null);
                if ($regId && $subAssessment && $subAssessment->assessment) {
                    app(\App\Services\NumeratorRecalculationService::class)->syncPerformancePerRegionsSingle(
                        (int)$regId,
                        (int)$data->i_id,
                        (int)$subAssessment->assessment->year,
                        (int)$subAssessment->assessment->type
                    );
                }
            } catch (\Exception $e) {
                \Log::warning("syncPerformancePerRegionsSingle update failed: " . $e->getMessage());
            }

        } catch (\Exception $e) {
            DB::rollback();
            alert()->error('Something Went Wrong!', 'Opps!');
            return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Tambah ' . $this->title . ' - ' . $data->id);
        alert()->success('Success', $this->title . ' Berhasil Tersimpan');
        return $this->redirectToPerformanceCluster($request);
    }

    public function DeletePerformance(Request $request, $id, $part_id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }
        $data = Performance::findOrFail($id);

        // Proteksi penguncian: jika indikator sudah divalidasi oleh Dinkes, akun Puskesmas tidak boleh hapus
        if ($data->status == 2 && !Auth::user()->hasAnyRole(['SuperAdmin', 'Kabupaten'])) {
            alert()->error('Indikator ini sudah divalidasi oleh Dinas Kesehatan dan tidak dapat dihapus.', 'Akses Ditolak');
            return $this->redirectToPerformanceCluster($request, $part_id)->withInput();
        }

        $sa_id = $data->sa_id;
        $status = $data->status;
        $filename = null;
        if ($data->document) {
            $filename = $data->document;
        }
        $data->delete();
        DB::beginTransaction();
        try {
            $subAssessment = SubAssessment::with('assessment', 'admins')->find($sa_id);
            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToPerformanceCluster($request, $part_id)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToPerformanceCluster($request, $part_id)->withInput();
                    }
                }
            }

            $subAssessment->total_filled -= 1;
            if ($status == 2) {
                $subAssessment->total_verified -= 1;
            }
            $update = $this->countSubTotalResult($subAssessment);
            if (!$update) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request, $part_id)->with('warning', 'Something Went Wrong!');
            }

            $partAssessment = PartSubAssessment::findOrFail($part_id);
            $partAssessment->total_filled -= 1;
            if ($status == 2) {
                $partAssessment->total_verified -= 1;
            }
            $updatePart = $this->countPartSubTotalResult($partAssessment);
            if (!$updatePart) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request, $part_id)->with('warning', 'Something Went Wrong!');
            }
            if ($filename != null) {
                if (Storage::exists($filename)) {
                    Storage::delete($filename);
                }
            }
            DB::commit();

            try {
                $regId = $subAssessment->admins->region_id ?? (Auth::user()->region_id ?? null);
                if ($regId && $subAssessment && $subAssessment->assessment) {
                    app(\App\Services\NumeratorRecalculationService::class)->syncPerformancePerRegionsSingle(
                        (int)$regId,
                        (int)$data->i_id,
                        (int)$subAssessment->assessment->year,
                        (int)$subAssessment->assessment->type
                    );
                }
            } catch (\Exception $e) {
                \Log::warning("syncPerformancePerRegionsSingle delete failed: " . $e->getMessage());
            }

        } catch (\Exception $e) {
            DB::rollback();
            alert()->error('Something Went Wrong!', 'Opps!');
            return $this->redirectToPerformanceCluster($request, $part_id)->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Hapus ' . $this->title . ' - ' . $data->id);
        alert()->success('Success', $this->title . ' Berhasil Terhapus');
        return $this->redirectToPerformanceCluster($request, $part_id);
    }


    public function nonActive(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sa_id' => 'required',
            'part_id' => 'required',
            'i_id' => 'required',
            'document' => 'max:20480|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            'document_link' => 'nullable'
        ]);

        if ($validator->fails()) {
            alert()->error($validator->messages()->first(), 'Opps!');
            return $this->redirectToPerformanceCluster($request, null, '#row' . $request->i_id)->withErrors($validator)->withInput();
        }

        if ($request->document_link == null) {
            $validator = Validator::make($request->all(), [
                'document' => 'required|max:20480|mimes:pdf,doc,docx,csv,xls,xlsx,jpg,jpeg,png',
            ]);
            if ($validator->fails()) {
                alert()->error($validator->messages()->first(), 'Opps!');
                return $this->redirectToPerformanceCluster($request)->withErrors($validator)->withInput();
            }
        }
        $i_id = $request->i_id;
        $tag = '#row' . $i_id;
        DB::beginTransaction();
        try {
            $subAssessment = SubAssessment::with('assessment', 'admins')->find($request->sa_id);
            if (!$subAssessment) {
                alert()->error('ID Sub Assessment tidak valid', 'Opps!');
                return $this->redirectToPerformanceCluster($request, null, $tag)->withInput();
            }

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToPerformanceCluster($request, null, $tag)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToPerformanceCluster($request, null, $tag)->withInput();
                    }
                }
            }

            $indicator = Indicator::find($i_id);
            if (!$indicator) {
                alert()->error('ID Indikator tidak valid', 'Opps!');
                return $this->redirectToPerformanceCluster($request, null, $tag)->withInput();
            }

            $check = Performance::where('a_id', $subAssessment->assessment->id)
                ->where('i_id', $indicator->id)
                ->where('sa_id', $subAssessment->id)
                ->first();
            if ($check) {
                alert()->error('Data sudah terinput', 'Opps!');
                return $this->redirectToPerformanceCluster($request, null, $tag)->withInput();
            }

            $data = new Performance();
            $data->numerator = 0;
            if (\Illuminate\Support\Facades\Schema::hasColumn('performances', 'numerator_input')) {
                $data->numerator_input = 0;
            }
            $data->denominator = 0;
            $data->user_id = Auth::user()->id;
            $data->a_id = $subAssessment->assessment->id;
            $data->i_id = $indicator->id;
            $data->sa_id = $subAssessment->id;
            $data->is_nonactive = 1;
            $data->result = 100;
            if ($request->document_link != null) {
                $data->document_link = $request->document_link;
            }
            $data->save();

            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $path = '/document/performance';
                $storagePath = Storage::disk('local')->put($path, $file);
                $data->document = $storagePath;
                $data->save();
            }

            $subAssessment->total_filled += 1;
            $update = $this->countSubTotalResult($subAssessment);
            if (!$update) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request, null, $tag)->with('warning', 'Something Went Wrong!');
            }

            $partAssessment = PartSubAssessment::findOrFail($request->part_id);
            $partAssessment->total_filled += 1;
            $updatePart = $this->countPartSubTotalResult($partAssessment);
            if (!$updatePart) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            alert()->error('Something Went Wrong!', 'Opps!');
            return $this->redirectToPerformanceCluster($request, null, $tag)->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Non Aktifkan ' . $this->title . ' - ' . $data->id);
        alert()->success('Success', $this->title . ' Baru Berhasil Dinonaktifkan');
        return $this->redirectToPerformanceCluster($request, null, $tag);
    }

    public function validation(Request $request, $id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }
        $isAjax = $request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest';
        $validator = Validator::make($request->all(), [
            'validation' => 'required|numeric|in:2,3',
            'part_id' => 'required',
        ]);
        if ($validator->fails()) {
            if ($isAjax) {
                return response()->json(['success' => false, 'message' => 'Tolong periksa kembali data anda'], 422);
            }
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return $this->redirectToPerformanceCluster($request)->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $data = Performance::findorfail($id);
            if (!$data) {
                if ($isAjax) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
                alert()->error('Data tidak ditemukan', 'Opps!');
                return $this->redirectToPerformanceCluster($request)->withInput();
            }

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                $subAssessment = SubAssessment::with('admins')->find($data->sa_id);
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        if ($isAjax) return response()->json(['success' => false, 'message' => 'Anda tidak berada di daerah yang sama'], 403);
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToPerformanceCluster($request)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        if ($isAjax) return response()->json(['success' => false, 'message' => 'Anda tidak dapat mengubah data puskesmas lain'], 403);
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToPerformanceCluster($request)->withInput();
                    }
                }
            }

            $oldStatus = $data->status;

            if ($request->validation == 3) {
                $data->note = $request->note;
            } else {
                $data->note = null;
            }
            $data->status = $request->validation;
            $data->save();

            $subAssessment = SubAssessment::findorfail($data->sa_id);
            $partAssessment = PartSubAssessment::findOrFail($request->part_id);

            if ($request->validation == 2) {
                if ($oldStatus != 2) {
                    $subAssessment->total_verified += 1;
                    $partAssessment->total_verified += 1;
                }
                $update = $this->countSubTotalResult($subAssessment);
                if (!$update) {
                    if ($isAjax) return response()->json(['success' => false, 'message' => 'Gagal memperbarui total SA.'], 500);
                    alert()->error('Something Went Wrong!', 'Opps!');
                    return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
                }

                $updatePart = $this->countPartSubTotalResult($partAssessment);
                if (!$updatePart) {
                    if ($isAjax) return response()->json(['success' => false, 'message' => 'Gagal memperbarui total Part.'], 500);
                    alert()->error('Something Went Wrong!', 'Opps!');
                    return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
                }
            } elseif ($request->validation == 3) {
                if ($oldStatus == 2) {
                    $subAssessment->total_verified = max(0, $subAssessment->total_verified - 1);
                    $partAssessment->total_verified = max(0, $partAssessment->total_verified - 1);
                }
                // Reject: recalculate aggregates so sub-total reflects rejected (non-validated) status
                $update = $this->countSubTotalResult($subAssessment);
                if (!$update) {
                    if ($isAjax) return response()->json(['success' => false, 'message' => 'Gagal memperbarui total SA.'], 500);
                    alert()->error('Something Went Wrong!', 'Opps!');
                    return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
                }

                $updatePart = $this->countPartSubTotalResult($partAssessment);
                if (!$updatePart) {
                    if ($isAjax) return response()->json(['success' => false, 'message' => 'Gagal memperbarui total Part.'], 500);
                    alert()->error('Something Went Wrong!', 'Opps!');
                    return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
                }
            }
            DB::commit();

            try {
                $sub = SubAssessment::with('admins', 'assessment')->find($data->sa_id);
                $regId = $sub->admins->region_id ?? null;
                if ($regId && $sub && $sub->assessment) {
                    app(\App\Services\NumeratorRecalculationService::class)->syncPerformancePerRegionsSingle(
                        (int)$regId,
                        (int)$data->i_id,
                        (int)$sub->assessment->year,
                        (int)$sub->assessment->type
                    );
                }
            } catch (\Exception $e) {
                \Log::warning("syncPerformancePerRegionsSingle validation failed: " . $e->getMessage());
            }

        } catch (\Exception $e) {
            DB::rollback();
            if ($isAjax) return response()->json(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()], 500);
            alert()->error('Something Went Wrong!', 'Opps!');
            return $this->redirectToPerformanceCluster($request)->with('warning', 'Something Went Wrong!');
        }

        $tag = $request->input('tag');
        \LogActivity::addToLog('Validasi ' . $this->title . ' - ' . $data->id);
        if ($isAjax) {
            $status_text = ($request->validation == 2) ? 'Disetujui' : 'Ditolak';
            return response()->json([
                'success' => true,
                'message' => $this->title . ' Berhasil ' . $status_text,
                'status' => (int)$request->validation,
                'status_text' => $status_text,
                'note' => $data->note
            ]);
        }
        alert()->success('Success', $this->title . ' Berhasil Divalidasi');
        return $this->redirectToPerformanceCluster($request, null, $tag ?: null);
    }

}
