<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function index()
    {
        $aboutUs = AboutUs::first();
        return view('admin.about-us.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.about-us.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $setting = AboutUs::first();

        if ($setting) {
            $setting->update($data);
            $message = 'About Us updated successfully!';
        } else {
            $validatedData = $request->validate([
                'about_us' => 'required',
                'mission_vision' => 'required',
                'mission_one' => 'required',
                'mission_two' => 'required',
                'mission_three' => 'required',
                'video_link' => 'required',
                'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            AboutUs::create($data);
            $message = 'About Us created successfully!';
        }

        return redirect()->route('admin.about.us.index')->with('success', 'About Us created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $aboutUs = AboutUs::find($id);
        return view('admin.about-us.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'about_us' => 'required',
            'mission_vision' => 'required',
            'mission_one' => 'required',
            'mission_two' => 'required',
            'mission_three' => 'required',
            'video_link' => 'required',
        ]);

        $data = $request->all();
        $aboutUs = AboutUs::findOrFail($id);
        $aboutUs->update($data);

        return redirect()->route('admin.about.us.index')->with('success', 'About Us updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the About Us by ID
            $aboutUs = AboutUs::findOrFail($id);

            // Delete the About Us
            $aboutUs->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'About Us deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the metadmin.about-us.',
            ], 500);
        }
    }
}
