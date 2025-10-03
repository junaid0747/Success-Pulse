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
use App\Models\Interviews;
use App\Models\Resource;
use App\Models\SubCategory;
use App\Models\SuccessStories;
use App\Models\Tag;
use App\Services\ModuleCategorySubcategoryService;
use App\Services\TagService;
use App\Traits\HasCategoryAndSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InterviewsController extends Controller
{

    protected $moduleCategorySubcategoryService;
    protected $tagService;

    public function __construct(ModuleCategorySubcategoryService $moduleCategorySubcategoryService, TagService $tagService)
    {
        $this->moduleCategorySubcategoryService = $moduleCategorySubcategoryService;
        $this->tagService = $tagService;
    }

    // use HasCategoryAndSubcategory;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('query');
        $data = Interview::search($query)->with(['user', 'relatedItems'])->paginate(10);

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

        $businessNews = BusinessNews::all();
        $successStories = SuccessStories::all();
        $blogs = Blog::all();
        $businessIdeas = BusinessIdeas::all();
        $courses = Courses::all();
        $resources = Resource::all();
        $interviews = Interview::all();
        $books = Book::all();
        $parentModel = 'Interview';

        return view('admin.interviews.index', get_defined_vars());
    }


    public function search(Request $request)
    {
        $query = $request->input('query');
        $data = Interview::search($query)->with(['user', 'relatedItems'])->paginate(10);

        if ($request->ajax()) {
            return response()->json(['data' => $data->items()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('type', 'Interviews')->get();
        $tags = Tag::all();

        return view('admin.interviews.create', get_defined_vars());
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|array',
            'subcategory_id' => 'required|array',
            'type' => 'required|string',
            'region' => 'required|string',
            'video_link' => 'required|url',
        ]);

        if (!auth()->check()) {
            return redirect()->back()->withErrors(['error' => 'User must be logged in.']);
        }

        $data = $request->all();
        $data['user_id'] = auth()->id();
        // $data['slug'] = $this->generateUniqueSlug($request->title);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('interviews', 'public');
        }

        $interview = Interview::create($data);
        $this->moduleCategorySubcategoryService->storeModuleCategories($interview, $request->subcategory_id, 'Interview');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($interview, $tagsArray, 'Interviews');
        }

        return redirect()->route('admin.interviews.index')->with('success', 'Interview created successfully!');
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
    public function edit($id)
    {
        $interview = Interview::with('tags')->findOrFail($id);
        $categories = Category::where('type', 'Interviews')->get();
        $selectedCategories = $interview->category_id;
        $selectedSubcategories = $interview->subcategory_id;
        $tags = Tag::all();
        $relatedTags = $interview->tags;
// dd($interview);
        return view('admin.interviews.edit', get_defined_vars());
    }

    public function update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|array',
            'subcategory_id' => 'required|array',
            'type' => 'required|string',
            'region' => 'required|string',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $interview = Interview::findOrFail($id);
        $data = $request->except(['_token', '_method']);


        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('interviews', 'public');
        }

        $interview->update($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($interview, $request->subcategory_id, 'Interview');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($interview, $tagsArray, 'Interviews');
        }

        return redirect()->route('admin.interviews.index')->with('success', 'Interview updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the Interview by ID
            $Interview = Interview::findOrFail($id);

            // Delete the Interview
            $Interview->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Interview deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the Interview.',
            ], 500);
        }
    }
}
