<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courses;
use App\Models\CourseSyllabus;
use Illuminate\Http\Request;

class CourseSyllabusController extends Controller
{
    public function index()
    {
        $courses = CourseSyllabus::all();
        return view('admin.courses.syllabus.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Courses::get();
        return view('admin.courses.syllabus.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'course_id' => 'required',
            'hours' => 'required',
            'title' => 'required',
            'description_one' => 'required',
        ]);


        // Save the courses data to the database
        $data = $request->all();
        CourseSyllabus::create($data);

        return redirect()->route('admin.courses.syllabus.index')->with('success', 'courses created successfully!');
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
        $courseSyllabus = CourseSyllabus::find($id);
        $courses = Courses::get();

        return view('admin.courses.syllabus.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'course_id' => 'required',
            'hours' => 'required',
            'title' => 'required',
            'description_one' => 'required',
        ]);

        $data = $request->all();
        $course = CourseSyllabus::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $course->update($data);

        return redirect()->route('admin.courses.syllabus.index')->with('success', 'courses updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $course = CourseSyllabus::findOrFail($id);

            // Delete the courses
            $course->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'courses deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the courses.',
            ], 500);
        }
    }
}
