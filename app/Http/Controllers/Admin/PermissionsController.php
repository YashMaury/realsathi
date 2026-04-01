<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;

class PermissionsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:view permissions', only: ['index']),
            // new Middleware('permission:add permissions', only: ['create|store']),
            // new Middleware('permission:edit permissions', only: ['edit|update']),
            // new Middleware('permission:delete permissions', only: ['destroy']),
        ];
    }
    public function index()
    {
        $permissions = Permission::get();
        return view('admin/permissions/index', compact('permissions'));
    }
}
