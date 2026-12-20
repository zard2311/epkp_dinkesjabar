<?php

namespace App\Http\Controllers\Dinkes\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Alert;
use Auth;
use App\Dinkes\CategoryManagement;
use App\Dinkes\SubCategoryManagement;

class CategoryManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:setting-superadmin');
    }

    public $title = 'Kategori Management';
    public $sub_title = 'Sub Kategori Management';

    public function index(Request $request){
        $title = $this->title;
        $data = CategoryManagement::orderBy('orders')->get();
        $dataSub = SubCategoryManagement::join('category_managements','category_managements.id','sub_category_managements.c_id')
        ->select('sub_category_managements.*')->orderBy('category_managements.orders')->orderBy('sub_category_managements.orders')->get();
        return view('admin.dinkes.master.category_management.index', compact('data','dataSub','title'));
    }

    public function CreateKategori()
    {
        $title = 'Tambah '.$this->title;
        return view('admin.dinkes.master.category_management.create',compact('title'));
    }

    public function StoreKategori(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'orders' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = new CategoryManagement();
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Tambah '.$this->title.' - '.$data->id);
        alert()->success('Success',$this->title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.master.category_management.index');
    }

    public function EditKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = CategoryManagement::where('id',$id)->firstOrFail();
        $title = 'Edit '.$this->title;
        return view('admin.dinkes.master.category_management.edit',compact('data','title'));
    }

    public function UpdateKategori(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'orders' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = CategoryManagement::findOrFail($id);
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Edit '.$this->title.' - '.$data->id);
        alert()->success('Success',$this->title.' Berhasil Tersimpan');
        return redirect()->route('admin.master.category_management.index');
    }

    public function DeleteKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = CategoryManagement::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->title.' - '.$data->id);
        alert()->success('Success',$this->title.' Berhasil Terhapus');
        return redirect()->back();
    }

    // Sub Kategori
    public function CreateSubKategori()
    {
        $title = 'Tambah '.$this->sub_title;
        $data = CategoryManagement::all();
        return view('admin.dinkes.master.sub_category_management.create',compact('title','data'));
    }

    public function StoreSubKategori(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'c_id' => 'required',
            'name' => 'required|max:255',
            'orders' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = new SubCategoryManagement();
        $data->c_id = $request->c_id;
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Tambah '.$this->sub_title.' - '.$data->id);
        alert()->success('Success',$this->sub_title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.master.category_management.index');
    }

    public function EditSubKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = SubCategoryManagement::where('id',$id)->firstOrFail();
        $title = 'Edit '.$this->sub_title;
        return view('admin.dinkes.master.sub_category_management.edit',compact('data','title'));
    }

    public function UpdateSubKategori(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'orders' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = SubCategoryManagement::findOrFail($id);
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Edit '.$this->sub_title.' - '.$data->id);
        alert()->success('Success',$this->sub_title.' Berhasil Tersimpan');
        return redirect()->route('admin.master.category_management.index');
    }

    public function DeleteSubKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = SubCategoryManagement::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->sub_title.' - '.$data->id);
        alert()->success('Success',$this->sub_title.' Berhasil Terhapus');
        return redirect()->back();
    }
}
