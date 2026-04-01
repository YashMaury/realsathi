<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserStatusController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::select('id', 'name', 'username', 'status')
            ->get()
            ->map(function ($user) {
                $user->status = match ($user->status) {
                    '1' => 'Paid',
                    '0' => 'Unpaid',
                    default => 'Blocked'
                };
                return $user;
            });
        return view('tools.user.user-status', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:users,id',
            'user_status' => 'required',
        ]);

        $user = \App\Models\User::find($request->username);
        switch ($request->user_status) {
            case 'paid':
                $status = '1';
                break;
            case 'unpaid':
                $status = '0';
                break;
            case 'blocked':
                $status = '2';
                break;
            default:
                $status = 0;
                break;
        }
        $user->status = $status;
        $user->save();

        return redirect()->route('user-status.index')->with('message', 'User status updated successfully.');
    }
}
