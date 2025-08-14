<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string'
        ]);

        $role = Role::findOrFail($request->role_id);
        $inputPermissions = $request->permissions ?? [];

        $normalizedPermissions = [];

        foreach ($inputPermissions as $permName) {
            $normalized = str_replace(' ', '_', strtolower($permName));

            // Create permission if it doesn't exist
            Permission::firstOrCreate([
                'name' => $normalized,
                'guard_name' => $role->guard_name, // usually 'web'
            ]);

            $normalizedPermissions[] = $normalized;
        }

        // Sync only normalized permissions
        $role->syncPermissions($normalizedPermissions);

        return redirect('snp/roles')->with('success', 'Permissions updated successfully');
    }
}
