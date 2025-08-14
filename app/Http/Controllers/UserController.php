<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\District;
use App\Models\UserDetail;
use Spatie\Permission\Models\Role;
use Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:supervisor_view')->only(['getSupervisor']);
        $this->middleware('permission:users_create')->only(['create', 'store']);
        $this->middleware('permission:users_update')->only(['edit', 'update']);
        $this->middleware('permission:users_delete')->only(['destroy']);
        $this->middleware('permission:users_view')->only(['index', 'show']);
    }
    public function index(Request $request)
    {

        $data['title'] = 'User List';
        $data['users'] = User::with('role')->get();
        $data["userAction"] = true;
        return view('role-permission.user.index', $data);
    }

    public function getSupervisor(Request $request)
    {

        $data['title'] = 'Supervisor List';
        $data['users'] = User::with('role')->where('role_id', 5)->get();

        return view('role-permission.user.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add User | SNP';
        $data['roles'] = Role::pluck('id', 'name')->all();
        $data['districts'] = District::get();
        return view('role-permission.user.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'mobile' => 'required|numeric|digits_between:8,15|unique:users,mobile',
            'password' => 'required|min:8|max:20',
            'role_id' => 'required',
            'district_id' => 'required_if:role_id,5',
            'block_id' => 'required_if:role_id,5',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id
        ]);
        if ($request->district_id && $request->block_id) {
            UserDetail::create([
                'user_id' => $user->id,
                'district_id' => $request->district_id,
                'block_id' => $request->block_id,
            ]);
        }
        $user->assignRole(Role::find($user->role_id));

        return redirect('snp/users')->with('success', 'User created successfully with roles');
    }

    public function edit(Request $request, $id)
    {
        $data['title'] = 'Edit User | SNP';
        $data['roles'] = Role::pluck('id', 'name')->all();
        // $data['userRoles'] = $user->roles->pluck('id', 'name')->all();
        $data['user'] = User::with('UserDetail')->where('id', $id)->first();
        // dd($data['user']->toArray());
        $data['districts'] = District::get();
        return view('role-permission.user.edit', $data);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:8|max:20',
            'role_id' => 'required',
            'district_id' => 'required_if:role_id,5',
            'block_id' => 'required_if:role_id,5',

        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'role_id' => $request->role_id,

        ];

        if (!empty($request->password)) {
            $data += [
                'password' => Hash::make($request->password),
            ];
        }

        $user->update($data);

        if ($request->district_id && $request->block_id) {
            UserDetail::where(['user_id' => $user->id])->update([
                'user_id' => $user->id,
                'district_id' => $request->district_id,
                'block_id' => $request->block_id,
                'supervisor_id' => @$request->supervisor_id ?? null,
                'awc_id' => @$request->awc_id ?? null,
            ]);
        }

        $user->assignRole(Role::find($user->role_id));
        return redirect('snp/users')->with('success', 'User updated successfully with roles');
    }

    public function destroy($userId)
    {
        $user =  User::find($userId);
        $user->delete();
        return redirect('snp/users')->with('success', 'User deleted successfully');
    }
}
