<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Hash;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:supplier_view')->only(['index', 'show']);
        $this->middleware('permission:supplier_create')->only(['create', 'store']);
        $this->middleware('permission:supplier_update')->only(['edit', 'update']);
        $this->middleware('permission:supplier_delete')->only(['destroy']);
    }
    public function index()
    {
        $data['title'] = 'View Supplier | SNP';
        $data['users'] = User::with('role')->whereNotNull('supplier_id')->get();

        return view('masters.supplier.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add User | SNP';
        $data['roles'] = Role::pluck('id', 'name')->all();
        return view('masters.supplier.create', $data);
    }

    public function store(Request $request)
    {

        $request->validate([
            'supplier_id' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'mobile' => 'required|numeric|digits_between:8,15|unique:users,mobile',
            'password' => 'required|min:8|max:20',
            'role_id' => 'required'

        ]);

        $user = User::create([
            'supplier_id' => $request->supplier_id,
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id
        ]);

        // $user->syncRoles($request->roles);

        return redirect('snp/supplier')->with('success', 'User created successfully with roles');
    }

    public function edit(User $user, $id)
    {

        $data['title'] = 'Edit User | SNP';
        $data['roles'] = Role::get();
        // $data['userRoles'] = $user->whereId($id)->first();
        // $data['userRoles'] = $user->roles->pluck('id','name')->all();
        $data['user'] =  $user->whereId($id)->first();
        return view('masters.supplier.edit', $data);
    }

    public function update(Request $request, User $user, $id)
    {
        $request->validate([
            'supplier_id' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:8|max:20',
            'role_id' => 'required'

        ]);
        $user = $user->whereId($id)->first();
        $data = [
            'supplier_id' => $request->supplier_id,
            'role_id' => $request->role_id,
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
        ];

        if (!empty($request->password)) {
            $data += [
                'password' => Hash::make($request->password),
            ];
        }

        $user->update($data);
        $user->syncRoles($request->roles);
        return redirect('snp/supplier')->with('success', 'User updated successfully with roles');
    }

    public function destroy($userId)
    {
        $user =  User::find($userId);
        $user->delete();
        return redirect('snp/supplier')->with('success', 'User deleted successfully');
    }
}
