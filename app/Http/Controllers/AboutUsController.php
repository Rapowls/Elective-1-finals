<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutUs;

class AboutUsController extends Controller
{
    // Public + Student view
    public function show()
    {
        $about = AboutUs::first();
        return view('about', compact('about'));
    }

    // Staff edit page
    public function edit()
    {
        $about = AboutUs::first();
        return view('staff.about.edit', compact('about'));
    }

    // Save update
    public function update(Request $request)
    {
        $request->validate([
            'content' => 'required',
        ]);

        AboutUs::updateOrCreate(
            ['id' => 1],
            ['content' => $request->input('content')]
        );

        return redirect()->route('about')
            ->with('success', 'About Us updated successfully.');
    }
}
