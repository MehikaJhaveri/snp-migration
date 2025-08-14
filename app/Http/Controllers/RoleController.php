<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use App\Models\Module;
use Illuminate\Http\Request;
use DB;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {

        // $this->middleware('permission:roles_view')->only(['index', 'show']);
        // $this->middleware('permission:roles_create')->only(['create', 'store']);
        // $this->middleware('permission:roles_update')->only(['edit', 'update']);
        // $this->middleware('permission:roles_delete')->only(['destroy']);
    }

    public function index()
    {

        $data['title'] = 'View Role | SNP';
        $data['role'] = Role::get();
        return view('role-permission.role.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Role | SNP';
        return view('role-permission.role.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name'
        ]);

        Role::create([
            'name' => $request->name
        ]);

        return redirect('snp/roles')->with('success', 'Role created successfully');
    }

    public function edit(Role $role)
    {
        $data['title'] = 'Edit Role | SNP';
        $data['role'] = $role;
        return view('role-permission.role.edit', $data);
    }

    public function update(Request $request, Role $role)
    {

        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id
        ]);



        Role::where('id', $role->id)->update([
            'name' => $request->name
        ]);

        return redirect('snp/roles')->with('success', 'Role updated successfully');
    }

    public function destroy($roleId)
    {
        $role =  Role::find($roleId);
        $role->delete();
        return redirect('snp/roles')->with('success', 'Role deleted successfully');
    }


    public function AddPermisstionToRole(Request $request, $roleId)
    {
        $data['roles'] = Role::all();

        // Get all modules
        $data['modules'] = Module::all();

        // Get selected role if role_id is passed (GET param)
        $selectedRole = null;

        if ($roleId) {
            $data['selectedRole'] = Role::find($roleId);
        }

        // $data['permissions'] = Permission::get();
        // $data['roles'] = Role::get();
        // $data['rolePermissions'] = DB::table('role_has_permissions')
        //     ->where('role_has_permissions.role_id', $roleId)
        //     ->pluck('role_has_permissions.permission_id')->all();
        return view('role-permission.role.add-permissions', $data);
    }

    public function givePermisstionToRole(Request $request, $roleId)
    {
        $request->validate([
            'permission' => 'Required'
        ]);

        $role = Role::findOrFail($roleId);
        $role->syncPermissions($request->permission);
        return redirect('snp/roles')->with('success', 'Permission added to Role successfully');
    }
}
