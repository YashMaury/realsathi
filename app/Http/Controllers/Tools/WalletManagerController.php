<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletManagerController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::select('id', 'name', 'username')->with('wallet')->get();
        return view('tools.wallet.wallet-manager', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:users,id',
            'type' => 'required|in:deposit,withdraw',
            'amount' => 'required|numeric|min:0',
        ]);

        $user = \App\Models\User::find($request->username);

        if ($request->type === 'deposit') {
            $user->deposit($request->amount, [
                'type' => 'admin-deposit',
                'service' => 'Deposit By Admin',
                'order_id' => rand(000000, 9999999),
                'meta' => [
                    'amount' => $request->amount,
                    'method' => 'ADMIN DEPOSIT',
                    'gateway' => 'manual',
                    'type' => 'CREDIT',
                    'old_balance' => $user->balance,
                    'new_balance' => $user->balance + $request->amount,
                ],
                'status' => 'SUCCESS',
                'utr' => null,
            ]);
        } else {
            $user->withdraw($request->amount, [
                'type' => 'admin-withdraw',
                'service' => 'Withdraw By Admin',
                'order_id' => rand(000000, 9999999),
                'meta' => [
                    'amount' => $request->amount,
                    'method' => 'ADMIN WITHDRAW',
                    'gateway' => 'manual',
                    'type' => 'DEBIT',
                    'old_balance' => $user->balance,
                    'new_balance' => $user->balance - $request->amount,
                ],
                'status' => 'SUCCESS',
                'utr' => null,
            ]);
        }
        $user->wallet->save();

        return redirect()->route('wallet-manager.index')->with('message', 'Wallet updated successfully.');
    }
}
