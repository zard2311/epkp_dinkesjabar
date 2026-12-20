<?php

namespace App\Http\Controllers\Dinkes\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Dinkes\Category;
use App\Dinkes\SubCategory;
use App\Dinkes\Indicator;
use App\Services\NumeratorRecalculationService;
use Alert;
use Auth;

class IndicatorController extends Controller
{
    public $title = 'Indikator Penilaian';

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:setting-superadmin');
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $title = $this->title;
        $category = Category::orderBy('cluster')->orderBy('orders')->get();
        $data = Indicator::where(function ($query) use ($search) {
            $query->Orwhere('indicators.name', 'like', '%'.$search.'%');
        })->join('sub_categories', 'sub_categories.id', '=', 'indicators.sc_id')
            ->join('categories', 'categories.id', '=', 'indicators.c_id')
            ->select([
                'indicators.*',
                'sub_categories.orders as sc_order',
                'categories.cluster as c_cluster'
            ])->orderBy('c_cluster')->orderBy('sc_order')->orderBy('orders')->get();
        return view('admin.dinkes.master.indicator.index', compact('title', 'data', 'category'));
    }

    public function CreateIndicator()
    {
        $title = 'Tambah '.$this->title;
        $category = Category::all();
        $subCategory = SubCategory::all();
        return view('admin.dinkes.master.indicator.create', compact('title', 'category', 'subCategory'));
    }

    public function StoreIndicator(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'c_id' => 'required|numeric',
            'sc_id' => 'required|numeric',
            'desc_numerator' => 'required|string',
            'desc_denominator' => 'required|string',
            'target' => 'required|numeric',
            'target_type' => 'required|numeric',
            'orders' => 'required|numeric',
            'document_need' => 'required|numeric',
            'is_times' => 'required|numeric',
            'is_cumulative_numerator' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = Indicator::create([
            'c_id' => $request->c_id,
            'sc_id' => $request->sc_id,
            'name' => $request->name,
            'desc' => $request->desc,
            'unit' => $request->unit,
            'orders' => $request->orders,
            'target' => $request->target,
            'target_type' => $request->target_type,
            'desc_numerator' => $request->desc_numerator,
            'desc_denominator' => $request->desc_denominator,
            'document_need' => $request->document_need,
            'is_times' => $request->is_times,
            'is_cumulative_numerator' => $request->is_cumulative_numerator ?? 0,
        ]);

        \LogActivity::addToLog('Tambah '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.master.indicator.index');
    }

    public function EditIndicator($id)
    {
        $id = Crypt::decryptString($id);
        $data = Indicator::where('id', $id)->firstOrFail();
        $category = Category::all();
        $subCategory = SubCategory::all();
        $title = 'Edit '.$this->title;
        return view('admin.dinkes.master.indicator.edit', compact('category', 'title', 'data', 'subCategory'));
    }

    public function UpdateIndicator(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'c_id' => 'required|numeric',
            'sc_id' => 'required|numeric',
            'desc_numerator' => 'required|string',
            'desc_denominator' => 'required|string',
            'target' => 'required|numeric',
            'target_type' => 'required|numeric',
            'orders' => 'required|numeric',
            'document_need' => 'required|numeric',
            'is_times' => 'required|numeric',
            'is_cumulative_numerator' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = Indicator::findorfail($id);

        // Simpan setting lama sebelum update
        $oldIsCumulative = (int)$data->is_cumulative_numerator;
        $newIsCumulative = (int)($request->is_cumulative_numerator ?? 0);

        $data->update([
            'c_id'                   => $request->c_id,
            'sc_id'                  => $request->sc_id,
            'name'                   => $request->name,
            'desc'                   => $request->desc,
            'unit'                   => $request->unit,
            'target'                 => $request->target,
            'orders'                 => $request->orders,
            'target_type'            => $request->target_type,
            'desc_numerator'         => $request->desc_numerator,
            'desc_denominator'       => $request->desc_denominator,
            'document_need'          => $request->document_need,
            'is_times'               => $request->is_times,
            'is_cumulative_numerator'=> $newIsCumulative,
        ]);

        // Jika setting kumulatif berubah, recalculate semua numerator performances
        // menggunakan numerator_input (nilai murni per-TW yang diinput puskesmas)
        // sehingga data yang sudah diinput TIDAK PERLU diinput ulang.
        if ($oldIsCumulative !== $newIsCumulative) {
            $service = new NumeratorRecalculationService();
            $rowsUpdated = $service->recalculateForIndicator($id, $newIsCumulative);
            \LogActivity::addToLog('Recalculate numerator indikator #' . $id . ' - ' . $rowsUpdated . ' rows');
        }

        \LogActivity::addToLog('Edit '.$this->title.' - '.$id);
        alert()->success('Success', $this->title.' Berhasil Tersimpan');
        return redirect()->route('admin.master.indicator.index');
    }

    public function DeleteIndicator($id)
    {
        $id = Crypt::decryptString($id);
        $data = Indicator::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->title.' - '.$id);
        alert()->success('Success', $this->title.' Berhasil Terhapus');
        return redirect()->back();
    }
}
