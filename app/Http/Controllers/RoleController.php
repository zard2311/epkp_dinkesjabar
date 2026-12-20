<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:setting-all');
    }

    public function index(Request $request)
    {
        $data = Role::orderBy('id','DESC')->paginate(5);
        return view('admin.pkm.roles.index',compact('data'));
    }


    public function create()
    {
        $permission = Permission::get();
        return view('admin.pkm.roles.create',compact('permission'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:roles,name',
            'permission' => 'required',
        ]);


        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permission'));

        alert()->success('Success','Role created successfully');
        return redirect()->route('admin.role.index');
    }
 
    // public function show($id)
    // {
    //     $role = Role::findOrFail($id);
    //     $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
    //         ->where("role_has_permissions.role_id",$id)
    //         ->get();
    //     return view('roles.show',compact('role','rolePermissions'));
    // }

   
    public function edit($id)
    {
        $data = Role::findOrFail($id);
        $permission = Permission::get();
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
            ->all();

        return view('admin.pkm.roles.edit',compact('data','permission','rolePermissions'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
        ]);


        $role = Role::findOrFail($id);
        $role->name = $request->input('name');
        $role->save();

        $role->syncPermissions($request->input('permission'));

        alert()->success('Success','Role updated successfully');
        return redirect()->route('admin.role.index');
    }
 
    public function destroy($id)
    {
        $data = Role::findOrFail($id);
        $data->delete();
        alert()->success('Success','Role deleted successfully');
        return redirect()->route('admin.role.index');
    }
}
