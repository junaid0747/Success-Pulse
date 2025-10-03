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

class CoursesController extends Controller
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
        $data = Courses::search($query)->with(['relatedItems'])->paginate(10);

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
        $businessNews = BusinessNews::all();
        $resources = Resource::all();
        $courses = Courses::all();
        $books = Book::all();
        $parentModel = 'Courses';

        return view('admin.courses.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategory = SubCategory::where('type','Courses')->get();
        $categories = Category::where('type','Courses')->get();
        $tags = Tag::all();

        return view('admin.courses.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'tag' => 'required|string|max:255',
            'heading' => 'required|string',
            'duration' => 'required|string',
            'study' => 'required|string',
            'requirements' => 'required|string',
            'certificate' => 'required|string',
            'enrolled' => 'required|string',
            'rating' => 'required|string',
            'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);


        // Save the courses data to the database
        $data = $request->all();
        $course = Courses::create($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($course, $request->subcategory_id, 'Courses');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($course, $tagsArray,'Courses');
        }

        return redirect()->route('admin.courses.index')->with('success', 'courses created successfully!');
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
        $course = Courses::with('tags')->find($id);
        $categories = Category::where('type','Courses')->get(); // Fetch all categories
        $selectedCategories = $course->category_id;
        $selectedSubcategories = $course->subcategory_id;
        $tags = Tag::all();
        $relatedTags = $course->tags;

        return view('admin.courses.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'tag' => 'required|string|max:255',
            'heading' => 'required|string',
            'duration' => 'required|string',
            'study' => 'required|string',
            'requirements' => 'required|string',
            'certificate' => 'required|string',
            'enrolled' => 'required|string',
            'rating' => 'required|string',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
        ]);

        $data = $request->all();
        $course = Courses::findOrFail($id);

        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filePath;
        }

        $course->update($data);
        $this->moduleCategorySubcategoryService->updateModuleCategories($course, $request->subcategory_id, 'Courses');

        if ($request->has('tags')) {
            $tagsArray = explode(',', $request->tags); // Convert string to array
            $this->tagService->storeTags($course, $tagsArray,'Courses');
        }

        return redirect()->route('admin.courses.index')->with('success', 'courses updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $course = Courses::findOrFail($id);

            // Delete the courses
            $course->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'courses deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the courses.',
            ], 500);
        }
    }
}
