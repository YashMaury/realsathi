<?php

namespace App\Http\Controllers\Services\Lists;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use Illuminate\Http\Request;

class ServiceListController extends Controller
{
    public function index()
    {
        $services = Service::all()->where('status', '=', 'active');
        return view('services.lists.index', compact('services'));
    }
}
