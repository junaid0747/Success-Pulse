<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseFaqs;
use App\Models\Courses;
use Illuminate\Http\Request;

class CourseFaqsController extends Controller
{
    public function index()
    {
        $courseFaqs = CourseFaqs::all();
        return view('admin.courses.faqs.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Courses::get();
        return view('admin.courses.faqs.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);


        // Save the courses data to the database
        $data = $request->all();
        CourseFaqs::create($data);

        return redirect()->route('admin.courses.faqs.index')->with('success', 'courses faqs created successfully!');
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
        $courseFaqs = CourseFaqs::find($id);
        $courses = Courses::get();
        return view('admin.courses.faqs.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $data = $request->all();
        $courseFaqs = CourseFaqs::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $courseFaqs->update($data);

        return redirect()->route('admin.courses.faqs.index')->with('success', 'courses faqs updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $courseFaqs = CourseFaqs::findOrFail($id);

            // Delete the courses
            $courseFaqs->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'courses faqs deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the courses.faqs.',
            ], 500);
        }
    }
}
