<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Input;
use App\Http\Requests\PasswordRequest;
use App\Http\Requests\UserRequest;
use Spatie\Permission\Models\Role;
use App\User;
use App\Admins;
use App\LogActivity;
use App\Dinkes\Region;
use App\Rules\StrongPasswordRule;
use App\Services\PasswordSyncService;
use Carbon\Carbon;
use Auth;
use Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:setting-all', [
            'only' =>
                [
                    'admin_account',
                    'admin_create',
                    'admin_store',
                    'admin_edit',
                    'admin_update',
                    'blokir',
                    'unblokir',
                    'admin_delete',
                    'admin_reset',
                ]
        ]);
        $this->middleware('permission:setting-user-only', [
            'only' =>
                ['activity_log', 'profile', 'profile_update', 'profile_password']
        ]);
    }

    /**
     * show dashboard.
     *
     * @return \Illuminate\Http\Response
     */

    public function admin_account(Request $request)
    {
        $search = $request->get('search');
        // dd(Auth::user()->hasPermissionTo('setting-superadmin'));
        $data = Admins::query();
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            $currentLevel = Auth::user()->roles->min('level') ?? 2;
            $data = $data->where('region_id', Auth::user()->region_id)
                ->whereHas('roles', function ($query) use ($currentLevel) {
                    $query->where('level', '>=', $currentLevel)
                          ->where('name', '!=', 'SuperAdmin');
                });
        }
        $data = $data->with('region')->where(function ($query) use ($search) {
            $query->Orwhere('name', 'like', '%'.$search.'%')
                ->Orwhere('email', 'like', '%'.$search.'%')
                ->Orwhere('id', 'like', '%'.$search.'%');
        })->orderBy('id', 'desc')->latest()->paginate(20)->withPath('?search='.$search);
        return view('admin.users.index', compact('data'));
    }

    public function admin_create()
    {
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            $roles = Role::where('level', '>', Auth::user()->roles[0]->level)->pluck('name', 'name');
        } else {
            $roles = Role::pluck('name', 'name')->all();
        }
        $region = Region::all();
        return view('admin.users.create', compact('roles', 'region'));
    }

    public function admin_store(UserRequest $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => [
                'required',
                'email',
                \Illuminate\Validation\Rule::unique('admins', 'email')->whereNull('deleted_at')
            ],
            'password' => ['required', 'same:password_confirmation', new StrongPasswordRule],
            'roles' => 'required',
            'region_id' => 'required',
            'code' => 'required'
        ]);
        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            if ($request->region_id != Auth::user()->region_id) {
                alert()->error('Anda tidak berada di daerah yang sama', 'Opps!');
                return redirect()->back()->withInput();
            }
            $this->assertCanManageRoles((array) $request->input('roles'));
        }

        // Cek apakah email ini pernah dipakai oleh akun yang sudah dihapus (soft-deleted)
        $existingAdmin = Admins::withTrashed()->where('email', $request->email)->first();

        if ($existingAdmin && $existingAdmin->trashed()) {
            // Restore dan perbarui akun yang sebelumnya soft-deleted
            $existingAdmin->restore();
            $existingAdmin->update([
                'name' => $request->name,
                'email' => $request->email,
                'region_id' => $request->region_id,
                'code' => $request->code,
                'password' => Hash::make($request->get('password')),
                'status' => 1,
                'img' => config('app.default_img'),
                'deleted_at' => null,
            ]);
            $admin = $existingAdmin;
        } else {
            $input['img'] = config('app.default_img');
            $input['name'] = $request->name;
            $input['email'] = $request->email;
            $input['region_id'] = $request->region_id;
            $input['code'] = $request->code;
            $input['password'] = Hash::make($request->get('password'));
            $input['status'] = 1;
            $admin = Admins::create($input);
        }

        $admin->syncRoles($request->input('roles'));

        // Sinkronkan pembuatan user baru ke seluruh database tahun lainnya
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
        \App\Services\UserSyncService::syncCreateUser($admin, (array) $request->input('roles'), $activeDb);

        \LogActivity::addToLog('Membuat akun baru '.$admin->id.'-'.$admin->name);
        alert()->success('Success', 'Account berhasil dibuat dan disinkronkan ke seluruh database!');
        return redirect()->route('admin.admin_account');
    }

    public function admin_edit($id)
    {
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            $roles = Role::where('level', '>', Auth::user()->roles[0]->level)->pluck('name', 'id');
        } else {
            $roles = Role::pluck('name', 'id')->all();
        }
        $data = Admins::findOrFail($id);
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            if ($data->region_id != Auth::user()->region_id || $data->hasRole('SuperAdmin')) {
                alert()->error('Anda tidak memiliki akses ke akun ini', 'Opps!');
                return redirect()->back();
            }
        }
        $region = Region::all();
        $role = $data->roles;
        $listRoles = [];
        if ($role) {
            foreach ($role as $item) {
                $listRoles[] = $item->id;
            }
        }
        // dd($listRoles);
        return view('admin.users.edit', compact('roles', 'data', 'listRoles', 'region'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function admin_update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => [
                'required',
                'email',
                \Illuminate\Validation\Rule::unique('admins', 'email')->ignore($id)->whereNull('deleted_at')
            ],
            'roles' => 'required',
            'region_id' => 'required',
            'code' => 'required'
        ]);
        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $admin = Admins::findOrFail($id);
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            if ($admin->region_id != Auth::user()->region_id || $admin->hasRole('SuperAdmin')) {
                alert()->error('Anda tidak memiliki akses ke akun ini', 'Opps!');
                return redirect()->back();
            }
            if ($request->region_id != Auth::user()->region_id) {
                alert()->error('Anda tidak dapat memindahkan akun ke wilayah lain', 'Opps!');
                return redirect()->back()->withInput();
            }
            $this->assertCanManageRoles((array) $request->input('roles'));
        }
        $oldEmail = $admin->email;

        // Jika email diubah ke email lain, pastikan tidak terjadi duplikat dengan akun soft-deleted lain
        if ($request->email !== $oldEmail) {
            $otherTrashed = Admins::onlyTrashed()->where('email', $request->email)->first();
            if ($otherTrashed) {
                $otherTrashed->update([
                    'email' => $otherTrashed->email . '.deleted.' . time()
                ]);
            }
        }

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->region_id = $request->region_id;
        $admin->code = $request->code;
        $admin->save();
        // dd($input);
        $admin->syncRoles($request->input('roles'));

        // Sinkronkan update akun ke seluruh database tahun lainnya
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
        \App\Services\UserSyncService::syncUpdateUser($admin, (array) $request->input('roles'), $activeDb, $oldEmail);

        \LogActivity::addToLog('Update akun '.$id.'-'.$admin->name);
        alert()->success('Success', 'Account berhasil diupdate dan disinkronkan ke seluruh database!');
        return redirect()->route('admin.admin_account');
    }

    public function blokir(Request $request, $id)
    {
        $admins = Admins::findOrFail($id);
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            if ($admins->region_id != Auth::user()->region_id || $admins->hasRole('SuperAdmin')) {
                alert()->error('Anda tidak memiliki akses ke akun ini', 'Opps!');
                return redirect()->back();
            }
        }
        $admins->status = 0;
        $admins->save();

        // Sinkronkan status blokir ke seluruh database tahun lainnya
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
        \App\Services\UserSyncService::syncStatusUser($admins->email, 0, $activeDb);

        \LogActivity::addToLog('Memblokir Akun ID-'.$id);
        alert()->success('Success', 'Account berhasil diblokir di semua database!');
        return redirect()->route('admin.admin_account');
    }

    public function unblokir(Request $request, $id)
    {
        $admins = Admins::findOrFail($id);
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            if ($admins->region_id != Auth::user()->region_id || $admins->hasRole('SuperAdmin')) {
                alert()->error('Anda tidak memiliki akses ke akun ini', 'Opps!');
                return redirect()->back();
            }
        }
        $admins->status = 1;
        $admins->save();

        // Sinkronkan status unblokir ke seluruh database tahun lainnya
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
        \App\Services\UserSyncService::syncStatusUser($admins->email, 1, $activeDb);

        \LogActivity::addToLog('Membuka Blokir Akun ID-'.$id);
        alert()->success('Success', 'Account berhasil diaktifkan kembali di semua database!!');
        return redirect()->route('admin.admin_account');
    }

    public function admin_delete($id)
    {
        $admins = Admins::findOrFail($id);
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            if ($admins->region_id != Auth::user()->region_id || $admins->hasRole('SuperAdmin')) {
                alert()->error('Anda tidak memiliki akses untuk akun ini', 'Opps!');
                return redirect()->back();
            }
        }
        $admins->delete();

        // Sinkronkan penghapusan akun ke seluruh database tahun lainnya
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
        \App\Services\UserSyncService::syncDeleteUser($admins->email, $activeDb);

        \LogActivity::addToLog('Menghapus Akun ID-'.$id);
        alert()->success('Success', 'Account berhasil dihapus dari semua database!');
        return redirect()->route('admin.admin_account');
    }


    public function admin_reset(Request $request, $id)
    {
        $admins = Admins::findOrFail($id);
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            if ($admins->region_id != Auth::user()->region_id || $admins->hasRole('SuperAdmin')) {
                alert()->error('Opps!', 'Anda tidak memiliki akses ke akun ini');
                return redirect()->back();
            }
        }

        $validator = Validator::make($request->all(), [
            'password' => ['required', new StrongPasswordRule],
        ], [
            'password.required' => 'Password baru wajib diisi!',
        ]);

        if ($validator->fails()) {
            alert()->error('Gagal Reset Password', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $hashedPassword = Hash::make($request->get('password'));
            $admins->password = $hashedPassword;
            $admins->save();

            // Sinkronkan password ke semua database tahun lainnya
            $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
            PasswordSyncService::syncToAllDatabases($admins->email, $hashedPassword, $activeDb);

            \LogActivity::addToLog('Reset Password Akun ID-'.$id.' ('.$admins->name.')');
            alert()->success('Berhasil', 'Password akun "' . $admins->name . '" berhasil direset di semua database!');
            return redirect()->route('admin.admin_account');
        } catch (\Throwable $e) {
            \Log::error('Reset password error for ID ' . $id . ': ' . $e->getMessage());
            alert()->error('Terjadi Kesalahan', 'Gagal mereset password. Silakan coba lagi.');
            return redirect()->back();
        }
    }

    public function activity_log(Request $request)
    {
        $search = $request->get('search');
        $data = LogActivity::query();
        if (!Auth::user()->hasPermissionTo('setting-superadmin')) {
            $data = $data->where('user_id', Auth::user()->id);
        }
        $data = $data->join('admins', 'admins.id', '=', 'log_activities.user_id')
            ->select('log_activities.*', 'admins.name', 'admins.email')
            ->where(function ($query) use ($search) {
                $query->Orwhere('name', 'like', '%'.$search.'%')
                    ->Orwhere('email', 'like', '%'.$search.'%');
            })->orderBy('id', 'desc')->latest()->paginate(10)->withPath('?search='.$search);
        return view('admin.activity_log', compact('data'));
    }

    public function profile()
    {
        return view('admin.profile.edit');
    }

    public function profile_update(Request $request, $id)
    {
        // dd($request);
        $rules = array(
            'name' => 'required|min:5|max:191',
            'email' => 'required|email|min:5|max:191',
        );

        $validation = Validator::make(Input::all(), $rules);
        if ($validation->fails()) {
            alert()->error('Error', 'Masukan Data yang sesuai!');
            return redirect()->back()->withInput()->withErrors($validation->messages());
        }

        if ($id != Auth::user()->id) {
            alert()->error('Error', 'ID User tidak sesuai!');
            return redirect()->back()->withInput();
        }
        // dd($request);
        $Admin = Admins::findOrFail($id);
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $file_mod_name = $Admin->id.'.'.$file->getClientOriginalName();

            // $path = '/home/coredina/pkmhativekecil/images/profile';
            // if(env('APP_ENV') == 'local'){
            //     $path = public_path().'/images/profile';
            // }else{
            //     $path = env('APP_IMAGE_PATH');
            // }
            // $file->move($path, $file_mod_name);
            // $filename = "images/profile/".$file_mod_name;
            $filename = $Admin->img;
        } else {
            $filename = $Admin->img;
        }
        $oldEmail = $Admin->email;
        $Admin->name = $request->name;
        $Admin->email = $request->email;
        $Admin->img = $filename;
        $Admin->save();

        // Sinkronkan nama, email, dan foto ke seluruh database tahun lainnya
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
        \App\Services\UserSyncService::syncProfile($Admin, $activeDb, $oldEmail);

        alert()->success('Success', 'Data berhasil diubah di semua database!');
        return redirect()->route('admin.profile');
    }

    public function profile_password(PasswordRequest $request)
    {
        $hashedPassword = Hash::make($request->get('password'));
        $admin          = auth('admin')->user();

        // Update password di database aktif
        $admin->update(['password' => $hashedPassword]);

        // Sinkronkan password ke semua database tahun lainnya
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database'));
        PasswordSyncService::syncToAllDatabases($admin->email, $hashedPassword, $activeDb);

        $wasForced = session()->pull('force_password_change', false);

        alert()->success('Success', 'Password berhasil diubah di semua database!');
        if ($wasForced) {
            if ($admin->hasRole('PTSP')) {
                return redirect()->to(route('admin.main.perizinan.index'));
            }
            return redirect()->route('admin.main.assessment.index');
        }

        return back();
    }

    /**
     * Cegah admin non-SuperAdmin menetapkan role SuperAdmin atau role setara/lebih tinggi.
     */
    private function assertCanManageRoles(array $requestedRoles): void
    {
        $currentLevel = Auth::user()->roles->min('level') ?? 99;
        $clean = array_filter(array_map('strval', $requestedRoles), fn($v) => $v !== '');
        if (empty($clean)) {
            abort(403, 'Role tidak valid.');
        }

        $numericIds = array_filter($clean, 'ctype_digit');
        $roleModels = Role::where(function ($q) use ($clean, $numericIds) {
            $q->whereIn('name', $clean);
            if (!empty($numericIds)) {
                $q->orWhereIn('id', array_map('intval', $numericIds));
            }
        })->get();

        if ($roleModels->isEmpty()) {
            abort(403, 'Role tidak ditemukan.');
        }

        foreach ($roleModels as $role) {
            if (strtolower($role->name) === 'superadmin' || ($role->level !== null && $role->level <= $currentLevel)) {
                abort(403, 'Anda tidak diizinkan menetapkan role tersebut.');
            }
        }
    }

}
