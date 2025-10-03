<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseKeyConcepts;
use App\Models\Courses;
use Illuminate\Http\Request;

class CourseKeyConceptsController extends Controller
{
    public function index()
    {
        $coursesKeyConcepts = CourseKeyConcepts::all();
        return view('admin.courses.key-concepts.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Courses::get();
        return view('admin.courses.key-concepts.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'course_id' => 'required',
            'title' => 'required|string',
        ]);


        // Save the courses data to the database
        $data = $request->all();
        CourseKeyConcepts::create($data);

        return redirect()->route('admin.courses.key.concept.index')->with('success', 'courses key concept created successfully!');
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
        $courses = Courses::get();
        $coursesKeyConcepts = CourseKeyConcepts::find($id);
        return view('admin.courses.key-concepts.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'course_id' => 'required|string|max:255',
            'title' => 'required|string',
        ]);

        $data = $request->all();
        $course = CourseKeyConcepts::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $course->update($data);

        return redirect()->route('admin.courses.key.concept.index')->with('success', 'courses key concept updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $course = CourseKeyConcepts::findOrFail($id);

            // Delete the courses
            $course->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'courses key concept deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the courses.',
            ], 500);
        }
    }
}
