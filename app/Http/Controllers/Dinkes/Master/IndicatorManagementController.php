<?php

namespace App\Http\Controllers\Dinkes\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use App\Dinkes\CategoryManagement;
use App\Dinkes\SubCategoryManagement;
use App\Dinkes\IndicatorManagement;
use Alert;
use Auth;

class IndicatorManagementController extends Controller
{
    public $title = 'Indikator Management';

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:setting-superadmin');
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $title = $this->title;
        $category = CategoryManagement::orderBy('orders')->get();
        $data = IndicatorManagement::with('category', 'subCategory')
            ->join('sub_category_managements', 'sub_category_managements.id', '=', 'indicator_managements.sc_id')
            ->where(function ($query) use ($search) {
                $query->Orwhere('indicator_managements.name', 'like', '%'.$search.'%');
            })->select([
                'indicator_managements.*',
                'sub_category_managements.orders as sc_order'
            ])->orderBy('sc_order')->orderBy('orders')->get();
        return view('admin.dinkes.master.indicator_management.index', compact('title', 'data', 'category'));
    }

    public function CreateIndicator()
    {
        $title = 'Tambah '.$this->title;
        $category = CategoryManagement::all();
        $subCategory = SubCategoryManagement::all();
        return view('admin.dinkes.master.indicator_management.create', compact('title', 'category', 'subCategory'));
    }

    public function StoreIndicator(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'c_id' => 'required|numeric',
            'sc_id' => 'required|numeric',
            'value0' => 'nullable|string|max:5000',
            'value4' => 'nullable|string|max:5000',
            'value7' => 'nullable|string|max:5000',
            'value10' => 'nullable|string|max:5000',
            'orders' => 'required|numeric',
            'document_need' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = IndicatorManagement::create([
            'c_id' => $request->c_id,
            'sc_id' => $request->sc_id,
            'name' => $request->name,
            'orders' => $request->orders,
            'value0' => $request->value0,
            'value4' => $request->value4,
            'value7' => $request->value7,
            'value10' => $request->value10,
            'document_need' => $request->document_need
        ]);

        \LogActivity::addToLog('Tambah '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.master.indicator_management.index');
    }

    public function EditIndicator($id)
    {
        $id = Crypt::decryptString($id);
        $data = IndicatorManagement::where('id', $id)->firstOrFail();
        $category = CategoryManagement::all();
        $subCategory = SubCategoryManagement::all();
        $title = 'Edit '.$this->title;
        return view('admin.dinkes.master.indicator_management.edit',
            compact('category', 'title', 'data', 'subCategory'));
    }

    public function UpdateIndicator(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'c_id' => 'required|numeric',
            'sc_id' => 'required|numeric',
            'value0' => 'nullable|string|max:5000',
            'value4' => 'nullable|string|max:5000',
            'value7' => 'nullable|string|max:5000',
            'value10' => 'nullable|string|max:5000',
            'orders' => 'required|numeric',
            'document_need' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = IndicatorManagement::findorfail($id);
        $data = $data->update([
            'c_id' => $request->c_id,
            'sc_id' => $request->sc_id,
            'name' => $request->name,
            'orders' => $request->orders,
            'value0' => $request->value0,
            'value4' => $request->value4,
            'value7' => $request->value7,
            'value10' => $request->value10,
            'document_need' => $request->document_need
        ]);

        \LogActivity::addToLog('Edit '.$this->title.' - '.$id);
        alert()->success('Success', $this->title.' Berhasil Tersimpan');
        return redirect()->route('admin.master.indicator_management.index');
    }

    public function DeleteIndicator($id)
    {
        $id = Crypt::decryptString($id);
        $data = IndicatorManagement::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->title.' - '.$id);
        alert()->success('Success', $this->title.' Berhasil Terhapus');
        return redirect()->back();
    }
}
