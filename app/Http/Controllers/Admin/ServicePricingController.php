<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\User\UserPricing;
use Illuminate\Http\Request;

class ServicePricingController extends Controller
{
    public function index()
    {
        $pricings = Service::all();
        return view('admin.service-pricing.index', compact('pricings'));
    }

    public function edit($id)
    {
        $pricing = Service::find($id);
        return view('admin.service-pricing.edit', compact('pricing'));
    }

    public function update(Request $request, $id)
    {
        $pricing = Service::find($id);
        $pricing->update([
            'pricing' => $request->pricing,
            'commission' => $request->commission, // auto JSON
            'status' => $request->status,
        ]);
        return redirect()->route('service-pricing.index')->with('message', 'Service Pricing updated successfully');
    }
}
