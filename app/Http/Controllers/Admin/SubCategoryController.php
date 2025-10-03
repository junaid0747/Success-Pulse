<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategoryBlogs = SubCategory::where('type','Blogs')->get();
        $subcategoryInterviews = SubCategory::where('type','Interviews')->get();
        $subcategorySuccessStories = SubCategory::where('type','Success Stories')->get();
        $subcategoryBusinessIdeas = SubCategory::where('type','Business Ideas')->get();
        $subcategoryBusinessNews = SubCategory::where('type','Business News')->get();
        $subcategoryCourses = SubCategory::where('type','Courses')->get();
        $subcategoryResources = SubCategory::where('type','Resources')->get();
        $subcategoryBooks = SubCategory::where('type','Book')->get();

        return view('admin.subcategory.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $type = ucwords(str_replace('-', ' ', $id));
        $subcategory = SubCategory::where('type',$type)->get();
        $category = Category::where('type',$type)->get();

        return view('admin.subcategory.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required',
            'name' => 'required|string',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);


        // Save the courses data to the database
        $data = $request->all();
        $slug = Str::slug($data['name']);
        $originalSlug = $slug;
        $count = 1;

        while (SubCategory::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        $data['slug'] = $slug;
        SubCategory::create($data);

        return redirect()->route('admin.subcategory.index')->with('success', 'Subcategory created successfully!');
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
        $subcategory = SubCategory::find($id);
        $type = $subcategory->type;
        $category = Category::where('type',$type)->get();
        return view('admin.subcategory.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|string',
            'name' => 'required|string',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $data = $request->all();
        $subcategory = SubCategory::findOrFail($id);

        $subcategory->update($data);

        return redirect()->route('admin.subcategory.index')->with('success', 'Subcategory updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $subcategory = SubCategory::findOrFail($id);

            // Delete the courses
            $subcategory->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Subcategory deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the subcategory.',
            ], 500);
        }
    }

    public function getSubcategories(Request $request)
    {
        $subcategories = SubCategory::where('category_id', $request->category_id)->get();

        return response()->json([
            'subcategories' => $subcategories
        ]);
    }
}
