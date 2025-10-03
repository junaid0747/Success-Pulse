<?php

namespace App\Http\Controllers;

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


class ResourcesController extends Controller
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
        $data = Resource::search($query)->with(['user', 'relatedItems'])->paginate(10);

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
        $successStories = SuccessStories::all();
        $resources = Resource::all();
        $books = Book::all();
        $parentModel = 'Resource';

        return view('admin.resources.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategory = SubCategory::where('type','Resources')->get();
        $categories  = Category::where('type','Resources')->get();
        $tags = Tag::all();

        return view('admin.resources.create',get_defined_vars());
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
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        // Check if one field is missing, others shouldn't be empty
        $data = $request->all();
        $data['user_id'] = auth()->id();
        $slug = Str::slug($data['title']);
        $originalSlug = $slug;
        $count = 1;

        // while (Resource::where('slug', $slug)->exists()) {
        //     $slug = "{$originalSlug}-{$count}";
        //     $count++;
        // }

        // $data['slug'] = $slug; // Assign unique slug
        // Save the Resource data to the database
        $blog = Resource::create($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($blog, $request->subcategory_id, 'Resources');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($blog, $tagsArray,'Resources');
        }

        return redirect()->route('admin.resources.index')->with('success', 'Resource created successfully!');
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
        $resource = Resource::with('tags')->find($id);
        $categories = Category::where('type','Resources')->get(); // Fetch all categories
        $selectedCategories = $resource->category_id;
        $selectedSubcategories = $resource->subcategory_id;
        $tags = Tag::all();
        $relatedTags = $resource->tags;

        return view('admin.resources.edit', get_defined_vars());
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
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $data = $request->all();
        $blog = Resource::findOrFail($id);

        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('images', 'public');
            $data['image'] = $filePath;
        }

        $blog->update($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($blog, $request->subcategory_id, 'Resources');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($blog, $tagsArray,'Resources');
        }

        return redirect()->route('admin.resources.index')->with('success', 'Resource updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the Resource by ID
            $blog = Resource::findOrFail($id);

            // Delete the Resource
            $blog->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Resource deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the Resource.',
            ], 500);
        }
    }
}
