<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    // STAFF ONLY — add announcement
    public function store(Request $request)
    {
        $request->validate([
            'header'  => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Announcement::create([
            'header'  => $request->input('header'),
            'content' => $request->input('content'),
        ]);

        return back()->with('success', 'Announcement added.');
    }

    // SHARED DATA (NO VIEW)
    public static function all()
    {
        return Announcement::latest()->get();
    }
}
