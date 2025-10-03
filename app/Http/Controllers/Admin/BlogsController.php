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
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogsController extends Controller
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
        $data = Blog::search($query)->with(['user', 'relatedItems'])->paginate(10);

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
        $businessIdeas = BusinessIdeas::all();
        $businessNews = BusinessNews::all();
        $courses = Courses::all();
        $resources = Resource::all();
        $blogs = Blog::all();
        $books = Book::all();
        $parentModel = 'Blog';
        // dd($blogs);
        return view('admin.blogs.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategory = SubCategory::where('type', 'Blogs')->get();
        $categories  = Category::where('type', 'Blogs')->get();
        // In your controller or blade view, fetch tags
        $tags = Tag::all();

        return view('admin.blogs.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'category_id' => 'required',
        'title' => 'required|string|max:255',
        'short_content' => 'required|string',
        'content_image_one' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'content_image_two' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
    ]);

    // Start the transaction
    DB::beginTransaction();

    try {
        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['published_at'] = Carbon::now();

        $blog = Blog::create($data);

        $this->moduleCategorySubcategoryService->updateModuleCategories($blog, $request->subcategory_id, 'Blogs');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($blog, $tagsArray,'Blogs');
        }


        DB::commit();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    }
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
        $blog = Blog::with('tags')->findOrFail($id);
        $categories = Category::where('type', 'Blogs')->get();
        $selectedCategories = $blog->category_id;
        $selectedSubcategories = $blog->subcategory_id;
        $tags = Tag::all();
        $relatedTags = $blog->tags;

        return view('admin.blogs.edit', get_defined_vars());
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'short_content' => 'required|string',
            'content_one' => 'required|string',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],

        ]);

        $data = $request->all();
        $blog = Blog::findOrFail($id);

        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('images', 'public');
            $data['image'] = $filePath;
        }

        $blog->update($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($blog, $request->subcategory_id, 'Blogs');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($blog, $tagsArray,'Blogs');
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the Blog by ID
            $blog = Blog::findOrFail($id);

            // Delete the Blog
            $blog->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Blog deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the Blog.',
            ], 500);
        }
    }
}
