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

class BusinessNewsController extends Controller
{

    protected $moduleCategorySubcategoryService;
    protected $tagService;

    public function __construct(ModuleCategorySubcategoryService $moduleCategorySubcategoryService, TagService $tagService)
    {
        $this->moduleCategorySubcategoryService = $moduleCategorySubcategoryService;
        $this->tagService = $tagService;
    }

    public function index(Request $request)
    {
        $query = $request->input('query');
        $data = BusinessNews::search($query)->with(['user', 'relatedItems'])->paginate(10);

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
        $successStories = SuccessStories::all();
        $blogs = Blog::all();
        $businessIdeas = BusinessIdeas::all();
        $courses = Courses::all();
        $resources = Resource::all();
        $businessNews = BusinessNews::all();
        $books = Book::all();
        $parentModel = 'BusinessNews';

        return view('admin.business-news.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategory = SubCategory::where('type','Business News')->get();
        $categories = Category::where('type','Business News')->get();
        $tags = Tag::all();

        return view('admin.business-news.create', get_defined_vars());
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
            'document' => 'nullable|mimes:pdf,doc,docx,txt|max:2048',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'type' => 'required',
            'region' => 'required',
            'video_link' => 'required',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        // Check if one field is missing, others shouldn't be empty
        if (!$validatedData['title']) {
            return redirect()->back()->withErrors(['All fields are required if one is missing.']);
        }
        if (!auth()->check()) {
            return redirect()->back()->withErrors(['error' => 'User must be logged in.']);
        }

        $data = $request->all();
        $data['user_id'] = auth()->id();

        $businessNews = BusinessNews::create($data);
        $this->moduleCategorySubcategoryService->storeModuleCategories($businessNews, $request->subcategory_id, 'Business News');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($businessNews, $tagsArray,'Business News');
        }

        return redirect()->route('admin.business.news.index')->with('success', 'Business News created successfully!');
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
        $businessIdeas = BusinessNews::with('tags')->find($id);
        $categories = Category::where('type','Business News')->get(); // Fetch all categories
        $selectedCategories = $businessIdeas->category_id;
        $selectedSubcategories = $businessIdeas->subcategory_id;
        $tags = Tag::all();
        $relatedTags = $businessIdeas->tags;

        return view('admin.business-news.edit', get_defined_vars());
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
            'type' => 'required',
            'region' => 'required',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $data = $request->all();
        $businessNews = BusinessNews::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $businessNews->update($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($businessNews, $request->subcategory_id, 'Business News');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($businessNews, $tagsArray,'Business News');
        }

        return redirect()->route('admin.business.news.index')->with('success', 'Business News updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the businessIdeas by ID
            $businessIdeas = BusinessNews::findOrFail($id);

            // Delete the businessIdeas
            $businessIdeas->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Business News deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the business News.',
            ], 500);
        }
    }
}
