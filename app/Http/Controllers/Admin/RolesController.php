<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:view roles', only: ['index']),
            // new Middleware('permission:add roles', only: ['create', 'store']),
            // new Middleware('permission:edit roles', only: ['edit', 'update', 'addPermissionToRole', 'givePermissionToRole']),
            // new Middleware('permission:delete roles', only: ['destroy']),
        ];
    }

    public function index()
    {
        $roles = Role::get();
        return view('admin/roles/index', compact('roles'));
    }

    public function edit(Role $role)
    {
        return view('admin/roles/edit', [
            'role' => $role,
        ]);
    }
    public function addPermissionToRole($roleId)
    {
        $permissions = Permission::get();
        $role = Role::findOrFail($roleId);
        $rolePermissions = DB::table('role_has_permissions')
            ->where('role_has_permissions.role_id', $roleId)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('admin/roles/givePermission', [
            'role' => $role,
            'permissions' => $permissions,
            'rolePermissions' => $rolePermissions,
        ]);
    }

    public function givePermissionToRole(Request $request, $roleId)
    {
        $request->validate([
            'rolePermission' => 'required',
        ]);

        $role = Role::findOrFail($roleId);
        $role->syncPermissions($request->rolePermission);
        return redirect()->to('/admin/roles');
    }
}
