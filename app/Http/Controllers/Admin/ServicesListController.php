<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ServicesListController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin/services/list', compact('services'));
    }

    // public function update($id, Request $request)
    // {
    //     $service = Service::find($id);
    //     $extras = $service->extras;
    //     $extras['description'] = $request->description;
    //     $service->status = $request->status;
    //     $service->roles = $request->roles;
    //     $service->extras = $extras;
    //     $service->save();
    //     return redirect(route('service-management.index'));
    // }

    public function destroy($id)
    {
        $service = Service::find($id);
        if ($service->status == 'active') {
            $service->status = 'inactive';
        } else {
            $service->status = 'active';
        }
        $service->save();
        return redirect()->route('services-list.index')->with('message', 'Service status updated successfully.');
    }
}
