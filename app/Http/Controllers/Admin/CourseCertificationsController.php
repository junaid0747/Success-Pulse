<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCertifications;
use App\Models\Courses;
use Illuminate\Http\Request;

class CourseCertificationsController extends Controller
{
    public function index()
    {
        $courses = CourseCertifications::all();
        return view('admin.courses.certifications.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Courses::get();
        return view('admin.courses.certifications.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_id'=> 'required|string|max:255',
            'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title'=> 'required|string|max:255',
            'description_one'=> 'required|string|max:255',
        ]);

        // Save the courses data to the database
        $data = $request->all();
        CourseCertifications::create($data);

        return redirect()->route('admin.courses.certifications.index')->with('success', 'courses created successfully!');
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
        $courseCertifications = CourseCertifications::find($id);
        $courses = Courses::get();
        return view('admin.courses.certifications.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'course_id'=> 'required|string|max:255',
            'title'=> 'required|string|max:255',
            'description_one'=> 'required|string|max:255',
        ]);

        $data = $request->all();
        $course = CourseCertifications::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $course->update($data);

        return redirect()->route('admin.courses.certifications.index')->with('success', 'courses updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $course = CourseCertifications::findOrFail($id);

            // Delete the courses
            $course->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'courses deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the certifiadmin.courses.certifications.',
            ], 500);
        }
    }
}
