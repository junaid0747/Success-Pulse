<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BusinessIdeas;
use App\Models\Category;
use App\Models\SubCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessIdeasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $businessIdeass = BusinessIdeas::where('user_id',auth()->user()->id)->paginate(10);
        return view('user.business-ideas.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategory = SubCategory::get();
        $category = Category::where('type','Business Ideas')->get();
        return view('user.business-ideas.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'category_id' => 'required|string|max:255',
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $data = $request->all();
    $data['user_id'] = auth()->id();
    $data['published_at'] = Carbon::now();

    // Generate a unique slug
    $slug = Str::slug($data['title']);
    $originalSlug = $slug;
    $count = 1;

    while (BusinessIdeas::where('slug', $slug)->exists()) {
        $slug = "{$originalSlug}-{$count}";
        $count++;
    }

    $data['slug'] = $slug; // Assign unique slug

    BusinessIdeas::create($data);

    return redirect()->route('user.business.ideas.index')->with('success', 'Business Ideas created successfully!');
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
        $businessIdeas = BusinessIdeas::findOrFail($id);
        $categories = Category::where('type','Business Ideas')->get(); // Fetch all categories
        $subcategories = SubCategory::where('category_id', $businessIdeas->category_id)->get(); // Fetch subcategories for selected category

        return view('user.business-ideas.edit', get_defined_vars());
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'content' => 'required|string',
        ]);

        $data = $request->all();
        $businessIdeas = BusinessIdeas::findOrFail($id);

        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('images', 'public');
            $data['image'] = $filePath;
        }

        $businessIdeas->update($data);

        return redirect()->route('user.business.ideas.index')->with('success', 'Business Ideas updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the Blog by ID
            $businessIdeas = BusinessIdeas::findOrFail($id);

            // Delete the Blog
            $businessIdeas->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Business Ideas deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the Blog.',
            ], 500);
        }
    }
}
