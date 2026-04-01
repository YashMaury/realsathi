<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::select('id', 'name', 'username')->with('roles')->get();
        $roles = \Spatie\Permission\Models\Role::all();
        return view('tools.user.user-role', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:users,id',
            'new_role' => 'required|exists:roles,name',
        ]);

        $user = \App\Models\User::find($request->username);
        $user->syncRoles($request->new_role);

        return redirect()->route('user-role.index')->with('message', 'User role updated successfully.');
    }
}
