<?php

namespace App\Http\Controllers\Services\Forms;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all()->where('status', '=', 'active');
        return view('services.forms.index', compact('services'));
    }
}
