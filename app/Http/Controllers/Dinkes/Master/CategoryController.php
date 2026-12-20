<?php

namespace App\Http\Controllers\Dinkes\Master;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Alert;
use Auth;
use App\Dinkes\Category;
use App\Dinkes\SubCategory;

class CategoryController extends Controller
{
    public $title = 'Kategori Penilaian';
    public $sub_title = 'Sub Kategori Penilaian';

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:setting-superadmin');
    }

    public function index(Request $request)
    {
        $title = $this->title;
        $data = Category::orderBy('cluster')->orderBy('orders')->get();
        $dataSub = SubCategory::join('categories', 'categories.id', 'sub_categories.c_id')
            ->select('sub_categories.*')->orderBy('categories.cluster')->orderBy('categories.orders')->orderBy('sub_categories.orders')->get();
        return view('admin.dinkes.master.category.index', compact('data', 'dataSub', 'title'));
    }

    public function CreateKategori()
    {
        $title = 'Tambah '.$this->title;
        return view('admin.dinkes.master.category.create', compact('title'));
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
        $data = new Category();
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Tambah '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.master.category.index');
    }

    public function EditKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = Category::where('id', $id)->firstOrFail();
        $title = 'Edit '.$this->title;
        return view('admin.dinkes.master.category.edit', compact('data', 'title'));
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

        $data = Category::findOrFail($id);
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Edit '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Berhasil Tersimpan');
        return redirect()->route('admin.master.category.index');
    }

    public function DeleteKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = Category::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Berhasil Terhapus');
        return redirect()->back();
    }

    // Sub Kategori
    public function CreateSubKategori()
    {
        $title = 'Tambah '.$this->sub_title;
        $data = Category::all();
        return view('admin.dinkes.master.sub_category.create', compact('title', 'data'));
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
        $data = new SubCategory();
        $data->c_id = $request->c_id;
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Tambah '.$this->sub_title.' - '.$data->id);
        alert()->success('Success', $this->sub_title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.master.category.index');
    }

    public function EditSubKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = SubCategory::where('id', $id)->firstOrFail();
        $title = 'Edit '.$this->sub_title;
        return view('admin.dinkes.master.sub_category.edit', compact('data', 'title'));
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

        $data = SubCategory::findOrFail($id);
        $data->name = $request->name;
        $data->orders = $request->orders;
        $data->save();

        \LogActivity::addToLog('Edit '.$this->sub_title.' - '.$data->id);
        alert()->success('Success', $this->sub_title.' Berhasil Tersimpan');
        return redirect()->route('admin.master.category.index');
    }

    public function DeleteSubKategori($id)
    {
        $id = Crypt::decryptString($id);
        $data = SubCategory::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->sub_title.' - '.$data->id);
        alert()->success('Success', $this->sub_title.' Berhasil Terhapus');
        return redirect()->back();
    }
}
