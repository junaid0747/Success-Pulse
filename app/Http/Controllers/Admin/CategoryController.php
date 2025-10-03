<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    public function index()
    {
        // $category = Category::query();
        $categoryBlogs = Category::where('type','Blogs')->get();
        $categoryInterviews = Category::where('type','Interviews')->get();
        $categorySuccessStories = Category::where('type','Success Stories')->get();
        $categoryBusinessIdeas = Category::where('type','Business Ideas')->get();
        $categoryBusinessNews = Category::where('type','Business News')->get();
        $categoryCourses = Category::where('type','Courses')->get();
        $categoryResources = Category::where('type','Resources')->get();
        $categoryBooks = Category::where('type','Book')->get();

        return view('admin.category.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $type = ucwords(str_replace('-', ' ', $id));
        $category = Category::where('type',$type)->get();

        return view('admin.category.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $data = $request->all();
        $slug = Str::slug($data['name']);
        $originalSlug = $slug;
        $count = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        $data['slug'] = $slug;
        Category::create($data);

        return redirect()->route('admin.category.index')->with('success', 'Category created successfully!');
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
        $category = Category::find($id);
        return view('admin.category.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $data = $request->all();
        $category = Category::findOrFail($id);

        $category->update($data);

        return redirect()->route('admin.category.index')->with('success', 'Category updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $category = Category::findOrFail($id);

            // Delete the courses
            $category->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Category deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the category.',
            ], 500);
        }
    }
}
