<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Hash;
use Illuminate\Http\Request;

class TransactionPinController extends Controller
{
    public function index()
    {
        return view('profile.transaction-pin.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tpin' => 'required|numeric|digits:6|confirmed'
        ]);
        $user = $request->user();
        $user->transaction_pin = Hash::make($request->tpin);
        $user->save();
        return redirect()->route('transaction-pin.index')->with('message', 'Transaction Pin changed successfully.');
    }
}
