<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:setting-all');
    }

    public function index(Request $request)
    {
        $data = Permission::orderBy('id','DESC')->paginate(5);
        return view('admin.pkm.permissions.index',compact('data'));
    }


    public function create()
    {
        $permission = Permission::get();
        return view('admin.pkm.permissions.create',compact('permission'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:permissions,name'
        ]);

        $permission = Permission::create(['name' => $request->input('name')]);
        alert()->success('Success','Permission created successfully');
        return redirect()->route('admin.permission.index');
    }
   
    public function edit($id)
    {
        $data = Permission::findOrFail($id);
        return view('admin.pkm.permissions.edit',compact('data'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);

        $permission = Permission::findOrFail($id);
        $permission->name = $request->input('name');
        $permission->save();
        alert()->success('Success','Permission updated successfully');
        return redirect()->route('admin.permission.index');
    }
 
    public function destroy($id)
    {
        $data = Permission::findOrFail($id);
        $data->delete();
        alert()->success('Success','Permission deleted successfully');
        return redirect()->route('admin.permission.index');
    }
}
