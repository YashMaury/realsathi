<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{

    public static function middleware()
    {
        return [
            // new Middleware('role:Admin', only: ['index', 'create', 'store', 'edit', 'update', 'destroy']),
        ];
    }
    public function index()
    {
        $users = User::with('roles')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = \Spatie\Permission\Models\Role::all()->except([1]);
        $lastuser = User::orderBy('id', 'desc')->first()->id + 1;
        $username = env('APP_NAME') . str_pad($lastuser, 4, '0', STR_PAD_LEFT);
        return view('admin.users.create', compact('roles', 'username'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required',
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'pincode' => 'required'
        ]);
        if ($request->input('role') == 'Admin') {
            return redirect()->route('dashboard')->with('error', 'Admin registration is not allowed through this form.');
        }
        $lastuser = User::orderBy('id', 'desc')->first()->id + 1;
        $username = env('APP_NAME') . str_pad($lastuser, 4, '0', STR_PAD_LEFT);
        $address = [
            'pincode' => $request->pincode,
            'state' => $request->state,
            'district' => $request->district,
            'subdistrict' => $request->subdistrict,
            'village' => $request->village,
        ];
        $user = User::create([
            'username' => $username,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'address' => $address,
            'status' => '0',
        ]);
        $user->assignRole($request->input('role'));
        return redirect()->route('users.index')->with('message', 'User created successfully.');
    }

    public function show($id)
    {
        return view('admin.users.show', ['user' => User::findOrFail($id)]);
    }

    public function edit($id)
    {
        return view('admin.users.edit', ['user' => User::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
        ]);
        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        if (isset($request->password)) {
            $user->password = Hash::make($request->password);
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->status = '2';
        $user->save();
        // $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
