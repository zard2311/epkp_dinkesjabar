<?php

namespace App\Http\Controllers\Dinkes\Main;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Dinkes\Main\Concerns\RedirectsToClusterList;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Dinkes\CategoryManagement;
use App\Dinkes\IndicatorManagement;
use App\Dinkes\Assessment;
use App\Dinkes\SubAssessment;
use App\Dinkes\Performance;
use App\Dinkes\Management;
use App\Exports\ManagementPerPuskesmasExport;
use Carbon\Carbon;
use Alert;
use Auth;
use DB;
use Storage;
use Excel;

class ManagementController extends Controller
{
    use RedirectsToClusterList;

    public $title = 'Penilaian Manajemen';

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:assessment-user', [
            'only' =>
                [
                    'index',
                    'StoreManagement',
                    'DeleteManagement',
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
        $sa_id = $id;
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
        $category = CategoryManagement::orderBy('orders')->get();
        $data = IndicatorManagement::with([
            'subCategory',
            'management' => function ($query) use ($id) {
                $query->where('sa_id', $id);
            }
        ])->join('sub_category_managements', 'sub_category_managements.id', '=', 'indicator_managements.sc_id')
            ->join('category_managements', 'category_managements.id', '=', 'indicator_managements.c_id')
            ->whereNull('category_managements.deleted_at')
            ->whereNull('sub_category_managements.deleted_at')
            ->where(function ($query) use ($search) {
                $query->where('indicator_managements.name', 'like', '%' . $search . '%')
                    ->orWhere('sub_category_managements.name', 'like', '%' . $search . '%')
                    ->orWhere('category_managements.name', 'like', '%' . $search . '%');
            })->select([
                    'indicator_managements.*',
                    'sub_category_managements.orders as sc_order'
                ])->orderBy('sc_order')->orderBy('orders')->get();

        $catSummary = [];
        foreach ($category as $cat) {
            $catSummary[$cat->id] = ['total' => 0, 'filled' => 0, 'validated' => 0];
        }
        foreach ($data as $ind) {
            if (isset($catSummary[$ind->c_id])) {
                $catSummary[$ind->c_id]['total']++;
                if ($ind->management) {
                    $catSummary[$ind->c_id]['filled']++;
                    if ($ind->management->status == 2) {
                        $catSummary[$ind->c_id]['validated']++;
                    }
                }
            }
        }

        // Filter by status (PHP-side on collection)
        if ($status_filter) {
            $data = $data->filter(function ($item) use ($status_filter) {
                $mgmt = $item->management;
                switch ($status_filter) {
                    case 'belum_diinput':
                        return $mgmt === null;
                    case 'menunggu':
                        return $mgmt !== null && $mgmt->status == 1;
                    case 'divalidasi':
                        return $mgmt !== null && ($mgmt->status == 2 || $mgmt->status == 3);
                    case 'dinonaktifkan':
                        return $mgmt !== null && $mgmt->is_nonactive == 1;
                    default:
                        return true;
                }
            })->values();
        }
        return view(
            'admin.dinkes.main.management.index',
            compact('title', 'data', 'category', 'sa_id', 'a_id', 'subAssessment', 'status_filter', 'catSummary')
        );
    }

    public function export($id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }
        $sa_id = $id;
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
        $category = CategoryManagement::orderBy('orders')->get();
        $data = IndicatorManagement::with([
            'management' => function ($query) use ($id) {
                $query->where('sa_id', $id);
            }
        ])->orderBy('orders', 'asc')->get();

        return Excel::download(
            new ManagementPerPuskesmasExport($id, $data, $category, $subAssessment),
            Carbon::now() . '-KLASTER 1 ' . '-' . $subAssessment->admins->name . '-' . $subAssessment->admins->region->name . '.xlsx'
        );
    }

    public function download($id)
    {
        try {
            $id = Crypt::decryptString($id);
            $data = Management::findOrFail($id);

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
            alert()->error('Something Went Wrong!', 'Opps!');
            return redirect()->back()->with('warning', 'Something Went Wrong!');
        }
    }

    public function preview($id)
    {
        try {
            $id = Crypt::decryptString($id);
            $data = Management::findOrFail($id);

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

    public function StoreManagement(Request $request)
    {
        $isAjax = $request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest';

        $validator = Validator::make($request->all(), [
            'value' => 'required',
            'sa_id' => 'required',
            'i_id' => 'required',
            'tag' => 'required',
            'document' => 'nullable|max:20480|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            'document_link' => 'nullable',
        ]);

        if ($validator->fails()) {
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->messages()->first(),
                ], 422);
            }
            alert()->error($validator->messages()->first(), 'Opps!');
            return $this->redirectToManagementCluster($request)->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $sa_id = Crypt::decryptString($request->sa_id);
            $subAssessment = SubAssessment::with('assessment', 'admins')->find($sa_id);
            if (!$subAssessment) {
                DB::rollback();
                if ($isAjax)
                    return response()->json(['success' => false, 'message' => 'ID Sub Assessment tidak valid'], 422);
                alert()->error('ID Sub Assessment tidak valid', 'Opps!');
                return $this->redirectToManagementCluster($request)->withInput();
            }

            $i_id = Crypt::decryptString($request->i_id);
            $indicator = IndicatorManagement::find($i_id);
            if (!$indicator) {
                DB::rollback();
                if ($isAjax)
                    return response()->json(['success' => false, 'message' => 'ID Indikator tidak valid'], 422);
                alert()->error('ID Indikator tidak valid', 'Opps!');
                return $this->redirectToManagementCluster($request)->withInput();
            }

            $value = Crypt::decryptString($request->value);

            $check = Management::where('a_id', $subAssessment->assessment->id)
                ->where('i_id', $indicator->id)
                ->where('sa_id', $subAssessment->id)
                ->first();
            if ($check) {
                DB::rollback();
                if ($isAjax)
                    return response()->json(['success' => false, 'message' => 'Data sudah terinput'], 422);
                alert()->error('Data sudah terinput', 'Opps!');
                return $this->redirectToManagementCluster($request)->withInput();
            }

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        DB::rollback();
                        if ($isAjax)
                            return response()->json(['success' => false, 'message' => 'Anda tidak berada di daerah yang sama'], 403);
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToManagementCluster($request)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        DB::rollback();
                        if ($isAjax)
                            return response()->json(['success' => false, 'message' => 'Anda tidak dapat mengubah data puskesmas lain'], 403);
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToManagementCluster($request)->withInput();
                    }
                }
            }

            $previousRejected = Management::withTrashed()
                ->where('sa_id', $subAssessment->id)
                ->where('i_id', $indicator->id)
                ->whereNotNull('note')
                ->where('note', '!=', '')
                ->orderBy('id', 'desc')
                ->first();

            $data = new Management();
            $data->value = $value;
            $data->user_id = Auth::user()->id;
            $data->a_id = $subAssessment->assessment->id;
            $data->i_id = $indicator->id;
            $data->sa_id = $subAssessment->id;
            $data->status = 1;
            if ($previousRejected) {
                $data->note = $previousRejected->note;
            }
            if ($request->document_link != null) {
                $data->document_link = $request->document_link;
            }
            $data->save();

            if ($indicator->document_need == 1) {
                if ($request->hasFile('document')) {
                    $file = $request->file('document');
                    $path = '/document/management';
                    $storagePath = Storage::disk('local')->put($path, $file);
                    $data->document = $storagePath;
                    $data->save();
                } else {
                    if ($request->document_link == null) {
                        DB::rollback();
                        if ($isAjax)
                            return response()->json(['success' => false, 'message' => 'Dokumen Pendukung Diperlukan'], 422);
                        alert()->error('Dokumen Pendukung Diperlukan', 'Opps!');
                        return $this->redirectToManagementCluster($request)->withErrors($validator)->withInput();
                    }
                }
            }

            $subAssessment->total_filled += 1;
            $update = $this->countSubTotalResult($subAssessment);
            if (!$update) {
                DB::rollback();
                if ($isAjax)
                    return response()->json(['success' => false, 'message' => 'Gagal menghitung ulang nilai sub-total manajemen.'], 500);
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToManagementCluster($request)->with('warning', 'Something Went Wrong!');
            }

            DB::commit();

        } catch (\Throwable $e) {
            DB::rollback();
            \Log::error('[StoreManagement] ' . $e->getMessage(), [
                'i_id' => $request->i_id,
                'sa_id' => $request->sa_id,
                'user_id' => optional(Auth::user())->id,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            if ($isAjax)
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'], 500);
            alert()->error('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.', 'Opps!');
            return $this->redirectToManagementCluster($request)->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Tambah ' . $this->title . ' - ' . $data->id);

        $redirectUrl = $this->clusterListUrl($request, 'admin.main.management.index', Crypt::encryptString((string) $sa_id));

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'message' => $this->title . ' Baru Berhasil Tersimpan',
                'redirect' => $redirectUrl,
            ]);
        }

        alert()->success('Success', $this->title . ' Baru Berhasil Tersimpan');
        return redirect()->to($redirectUrl);
    }

    public function countSubTotalResult($subAssessment)
    {
        try {
            $getIndicatorCount = IndicatorManagement::count();
            $getAllManagement = Management::where('sa_id', $subAssessment->id)->get();
            $sum = 0;
            $sum_sa = 0;
            $actualVerified = 0;
            $actualFilled = 0;
            if ($getAllManagement->isNotEmpty()) {
                foreach ($getAllManagement as $item) {
                    // STATUS VALID
                    if ($item->status == 2) {
                        $sum += $item->value;
                        $actualVerified++;
                    }
                    if ($item->value !== null && $item->value !== '') {
                        $actualFilled++;
                    }
                    $sum_sa += $item->value;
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

        } catch (\Throwable $e) {
            \Log::error('[ManagementController@countSubTotalResult] ' . $e->getMessage(), [
                'sa_id' => optional($subAssessment)->id,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return false;
        }
        return true;
    }

    public function DeleteManagement(Request $request, $id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (\Throwable $th) {
            abort(403, 'URL atau link tidak ditemukan. Harap periksa kembali!');
        }
        $data = Management::findOrFail($id);

        // Proteksi penguncian: jika indikator sudah divalidasi oleh Dinkes, akun Puskesmas tidak boleh hapus
        if ($data->status == 2 && !Auth::user()->hasAnyRole(['SuperAdmin', 'Kabupaten'])) {
            alert()->error('Indikator ini sudah divalidasi oleh Dinas Kesehatan dan tidak dapat dihapus.', 'Akses Ditolak');
            return $this->redirectToManagementCluster($request, $data->sa_id)->withInput();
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
                        return $this->redirectToManagementCluster($request, $sa_id)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToManagementCluster($request, $sa_id)->withInput();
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
                return $this->redirectToManagementCluster($request, $sa_id)->with('warning', 'Something Went Wrong!');
            }
            if ($filename != null) {
                if (Storage::exists($filename)) {
                    Storage::delete($filename);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            alert()->error('Something Went Wrong!', 'Opps!');
            return $this->redirectToManagementCluster($request, $sa_id)->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Hapus ' . $this->title . ' - ' . $data->id);
        alert()->success('Success', $this->title . ' Berhasil Terhapus');
        return $this->redirectToManagementCluster($request, $sa_id);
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
        ]);

        if ($validator->fails()) {
            if ($isAjax) {
                return response()->json(['success' => false, 'message' => 'Tolong periksa kembali data anda'], 422);
            }
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return $this->redirectToManagementCluster($request, $request->input('return_sa_id'))->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $data = Management::findorfail($id);
            if (!$data) {
                if ($isAjax) return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
                alert()->error('Data tidak ditemukan', 'Opps!');
                return $this->redirectToManagementCluster($request, $request->input('return_sa_id'))->withInput();
            }

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                $subAssessment = SubAssessment::with('admins')->find($data->sa_id);
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        if ($isAjax) return response()->json(['success' => false, 'message' => 'Anda tidak berada di daerah yang sama'], 403);
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToManagementCluster($request, $data->sa_id)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        if ($isAjax) return response()->json(['success' => false, 'message' => 'Anda tidak dapat mengubah data puskesmas lain'], 403);
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToManagementCluster($request, $data->sa_id)->withInput();
                    }
                }
            }

            $oldStatus = $data->status;

            if ($request->validation == 3) {
                $data->note = $request->note;
                $status_text = 'Ditolak';
            } else {
                $data->note = null;
                $status_text = 'Disetujui';
            }
            $data->status = $request->validation;
            $data->save();

            $subAssessment = SubAssessment::findorfail($data->sa_id);
            if ($request->validation == 2) {
                if ($oldStatus != 2) {
                    $subAssessment->total_verified += 1;
                }
                $update = $this->countSubTotalResult($subAssessment);
                if (!$update) {
                    if ($isAjax) return response()->json(['success' => false, 'message' => 'Gagal memperbarui total SA.'], 500);
                    alert()->error('Something Went Wrong!', 'Opps!');
                    return $this->redirectToManagementCluster($request, $data->sa_id)->with('warning', 'Something Went Wrong!');
                }
            } elseif ($request->validation == 3) {
                if ($oldStatus == 2) {
                    $subAssessment->total_verified = max(0, $subAssessment->total_verified - 1);
                }
                $update = $this->countSubTotalResult($subAssessment);
                if (!$update) {
                    if ($isAjax) return response()->json(['success' => false, 'message' => 'Gagal memperbarui total SA.'], 500);
                    alert()->error('Something Went Wrong!', 'Opps!');
                    return $this->redirectToManagementCluster($request, $data->sa_id)->with('warning', 'Something Went Wrong!');
                }
            }
            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            alert()->error('Something Went Wrong!', 'Opps!');
            return $this->redirectToManagementCluster($request, $request->input('return_sa_id'))->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Accept ' . $this->title . ' - ' . $data->id);
        if ($isAjax) {
            return response()->json([
                'success' => true,
                'message' => $this->title . ' Berhasil ' . $status_text,
                'status' => (int)$request->validation,
                'status_text' => $status_text,
                'note' => $data->note
            ]);
        }
        alert()->success('Success', $this->title . ' Berhasil ' . $status_text);
        return $this->redirectToManagementCluster($request, $data->sa_id);
    }


    public function nonActive(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'value' => 'required',
            'sa_id' => 'required',
            'i_id' => 'required',
            'tag' => 'required',
            'document' => 'max:20480|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            'document_link' => 'nullable'
        ]);

        if ($validator->fails()) {
            alert()->error($validator->messages()->first(), 'Opps!');
            return $this->redirectToManagementCluster($request)->withErrors($validator)->withInput();
        }
        DB::beginTransaction();

        try {
            $sa_id = $request->sa_id;
            $subAssessment = SubAssessment::with('assessment', 'admins')->find($sa_id);
            if (!$subAssessment) {
                alert()->error('ID Sub Assessment tidak valid', 'Opps!');
                return $this->redirectToManagementCluster($request)->withInput();
            }

            $i_id = $request->i_id;
            $indicator = IndicatorManagement::find($i_id);
            if (!$indicator) {
                alert()->error('ID Indikator tidak valid', 'Opps!');
                return $this->redirectToManagementCluster($request)->withInput();
            }

            $value = $request->value;

            $check = Management::where('a_id', $subAssessment->assessment->id)
                ->where('i_id', $indicator->id)
                ->where('sa_id', $subAssessment->id)
                ->first();
            if ($check) {
                alert()->error('Data sudah terinput', 'Opps!');
                return $this->redirectToManagementCluster($request)->withInput();
            }

            if (!Auth::user()->hasPermissionTo('assessment-admin')) {
                if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                    if ($subAssessment->admins->region_id != Auth::user()->region_id) {
                        alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                        return $this->redirectToManagementCluster($request)->withInput();
                    }
                } else {
                    if ($subAssessment->user_id != Auth::user()->id) {
                        alert()->error('Anda tidak dapat mengubah data puskesmas lain', 'Opps!');
                        return $this->redirectToManagementCluster($request)->withInput();
                    }
                }
            }

            $data = new Management();
            $data->value = $value;
            $data->user_id = Auth::user()->id;
            $data->a_id = $subAssessment->assessment->id;
            $data->i_id = $indicator->id;
            $data->sa_id = $subAssessment->id;
            $data->is_nonactive = 1;
            if ($request->document_link != null) {
                $data->document_link = $request->document_link;
            }
            $data->save();

            if ($request->document_link == null) {
                if ($request->hasFile('document')) {
                    $file = $request->file('document');
                    $path = '/document/management';
                    $storagePath = Storage::disk('local')->put($path, $file);
                    $data->document = $storagePath;
                    $data->save();
                } else {
                    alert()->error('Dokumen Pendukung Diperlukan', 'Opps!');
                    return $this->redirectToManagementCluster($request)->withErrors($validator)->withInput();
                }
            }

            $subAssessment->total_filled += 1;
            $update = $this->countSubTotalResult($subAssessment);
            if (!$update) {
                alert()->error('Something Went Wrong!', 'Opps!');
                return $this->redirectToManagementCluster($request)->with('warning', 'Something Went Wrong!');
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            alert()->error($e->getMessage(), 'Opps!');
            return $this->redirectToManagementCluster($request)->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Non Aktifkan ' . $this->title . ' - ' . $data->id);
        alert()->success('Success', $this->title . ' Baru Berhasil Tersimpan');
        return $this->redirectToManagementCluster($request);
    }
}
