<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseLearnerStories;
use App\Models\Courses;
use Illuminate\Http\Request;

class CourseLearnerStoriesController extends Controller
{
    public function index()
    {
        $courses = CourseLearnerStories::all();
        return view('admin.courses.learners.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Courses::get();
        return view('admin.courses.learners.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string',
            'comment' => 'required|string',
            'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        // Save the courses data to the database
        $data = $request->all();
        CourseLearnerStories::create($data);

        return redirect()->route('admin.courses.learner.stories.index')->with('success', 'courses learner stories created successfully!');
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
        $courseLearnerStories = CourseLearnerStories::find($id);
        $courses = Courses::get();
        return view('admin.courses.learners.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string',
            'comment' => 'required|string',
        ]);

        $data = $request->all();
        $course = CourseLearnerStories::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $course->update($data);

        return redirect()->route('admin.courses.learner.stories.index')->with('success', 'courses learner stories updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $course = CourseLearnerStories::findOrFail($id);

            // Delete the courses
            $course->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'courses learner stories deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the courses learners stories',
            ], 500);
        }
    }
}
