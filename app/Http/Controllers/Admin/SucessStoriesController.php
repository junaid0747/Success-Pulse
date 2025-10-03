<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Book;
use App\Models\BusinessIdeas;
use App\Models\BusinessNews;
use App\Models\Category;
use App\Models\Courses;
use App\Models\Interview;
use App\Models\Resource;
use App\Models\SubCategory;
use App\Models\SuccessStories;
use App\Models\Tag;
use App\Services\ModuleCategorySubcategoryService;
use App\Services\TagService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SucessStoriesController extends Controller
{
    protected $moduleCategorySubcategoryService;
    protected $tagService;

    public function __construct(ModuleCategorySubcategoryService $moduleCategorySubcategoryService, TagService $tagService)
    {
        $this->moduleCategorySubcategoryService = $moduleCategorySubcategoryService;
        $this->tagService = $tagService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('query');
        $data = SuccessStories::search($query)->with(['user', 'relatedItems'])->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'data' => $data->items(),
                'links' => $data->links()->toHtml(), // Add pagination links
                'meta' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                ]
            ]);
        }

        $interviews = Interview::all();
        $businessNews = BusinessNews::all();
        $blogs = Blog::all();
        $businessIdeas = BusinessIdeas::all();
        $courses = Courses::all();
        $resources = Resource::all();
        $successStories = SuccessStories::all();
        $books = Book::all();
        $parentModel = 'SuccessStories';

        return view('admin.success-stories.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategory = SubCategory::where('type','Success Stories')->get();
        $categories  = Category::where('type','Success Stories')->get();
        $tags = Tag::all();

        return view('admin.success-stories.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'title' => 'required',
        'content' => 'required',
        'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'video_thumbnail' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'category_id' => 'required',
        'subcategory_id' => 'required',
        'type' => 'required',
        'region' => 'required',
        'video_link' => 'required',
        'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
    ]);


    if (!$validatedData['title']) {
        return redirect()->back()->withErrors(['All fields are required if one is missing.']);
    }
    if (!auth()->check()) {
        return redirect()->back()->withErrors(['error' => 'User must be logged in.']);
    }

    $data = $request->all();
    $data['user_id'] = auth()->id();

    $successStories = SuccessStories::create($data);
    $this->moduleCategorySubcategoryService->updateModuleCategories($successStories, $request->subcategory_id, 'Success Stories');

    if ($request->has('tags')) {
        $tagsArray = explode(',', $request->tags); // Convert string to array
        $this->tagService->storeTags($successStories, $tagsArray,'Success Stories');
    }

    return redirect()->route('admin.success.stories.index')->with('success', 'Success Stories created successfully!');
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
        $successStories = SuccessStories::with('tags')->find($id);
        $categories = Category::where('type','Success Stories')->get(); // Fetch all categories
        $selectedCategories = $successStories->category_id;
        $selectedSubcategories = $successStories->subcategory_id;
        $tags = Tag::all();
        $relatedTags = $successStories->tags;

        return view('admin.success-stories.edit',get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
        'title' => 'required',
        'content' => 'required',
        'category_id' => 'required',
        'subcategory_id' => 'required',
        'type' => 'required',
        'region' => 'required',
        'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $data = $request->all();
        $successStories = SuccessStories::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $successStories->update($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($successStories, $request->subcategory_id, 'Success Stories');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($successStories, $tagsArray,'Success Stories');
        }

        return redirect()->route('admin.success.stories.index')->with('success', 'Success Stories updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the Interview by ID
            $successStories = SuccessStories::findOrFail($id);

            // Delete the Interview
            $successStories->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Success Stories deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the Interview.',
            ], 500);
        }
    }
}
