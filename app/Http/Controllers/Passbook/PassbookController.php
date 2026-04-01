<?php

namespace App\Http\Controllers\Passbook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PassbookController extends Controller
{
    public function index()
    {
        $transactions = auth()->user()->transactions()->latest()->get();
        return view('passbook.index', compact('transactions'));
    }
}
