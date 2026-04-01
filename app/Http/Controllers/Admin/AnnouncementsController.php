<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Website\Announcements;
use Illuminate\Http\Request;

class AnnouncementsController extends Controller
{
    public function index()
    {
        $announcements = Announcements::all()->where('status', '=', 'active');
        return view('admin.announcements.index', compact('announcements'));
    }
    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'description' => 'required'
        ]);

        $announcements = new Announcements;
        $announcements->type = $request->type;
        $announcements->description = $request->description;
        $announcements->status = 'active';
        $announcements->save();

        return redirect()->route('announcements.index')->with('message', 'Announcements added succefully.');
    }

    public function destroy($id)
    {
        $announcements = Announcements::find($id);
        $announcements->status = 'inactive';
        $announcements->save();

        return redirect()->route('announcements.index')->with('message', 'Announcements deleted succefully.');
    }
}
