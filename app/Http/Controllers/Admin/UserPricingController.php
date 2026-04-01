<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User\UserPricing;
use Illuminate\Http\Request;

class UserPricingController extends Controller
{
    public function index()
    {
        $pricings = UserPricing::all();
        return view('admin.user-pricing.index', compact('pricings'));
    }

    public function edit($id)
    {
        $pricing = UserPricing::find($id);
        return view('admin.user-pricing.edit', compact('pricing'));
    }

    public function update(Request $request, $role)
    {
        $pricing = UserPricing::find($role);
        $pricingData = [];
        foreach ($request->except(['_token', '_method', 'by_role']) as $key => $value) {
            $pricingData[str_replace('_', ' ', $key)] = $value;
        }
        $pricing->pricing = $pricingData;
        $pricing->save();
        return redirect()->route('user-pricing.index')->with('message', 'User Pricing updated successfully');
    }
}
