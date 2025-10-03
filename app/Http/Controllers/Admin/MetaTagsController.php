<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BusinessIdeas;
use App\Models\BusinessNews;
use App\Models\Courses;
use App\Models\Interview;
use App\Models\MetaTag;
use App\Models\SuccessStories;
use Illuminate\Http\Request;

class MetaTagsController extends Controller
{
    public static function getMetaTags($page)
    {

        $id = request()->route('id');

        if ($page == 'interview-detail' && $id) {
            return Interview::find($id) ?? new Interview();
        } elseif ($page == 'success-stories-detail' && $id) {
            return SuccessStories::find($id) ?? new SuccessStories();
        } elseif ($page == 'business-ideas-detail' && $id) {
            return BusinessIdeas::find($id) ?? new BusinessIdeas();
        } elseif ($page == 'business-news-detail' && $id) {
            return BusinessNews::find($id) ?? new BusinessNews();
        } elseif ($page == 'blog-detail' && $id) {
            return Blog::find($id) ?? new Blog();
        } elseif ($page == 'course-detail' && $id) {
            return Courses::find($id) ?? new Courses();
        } else {
            return MetaTag::where('page', $page)->first() ?? new MetaTag();
        }
    }

    public function index()
    {
        $metaTag = MetaTag::all();
        return view('admin.meta-tag.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.meta-tag.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'page' => 'required|unique:meta_tags,page',
            'meta_title' => 'required',
            'meta_description' => 'required',
            'meta_keywords' => 'required',

        ]);

        $data = $request->all();
        MetaTag::create($data);

        return redirect()->route('admin.meta.tag.index')->with('success', 'Meta tag created successfully!');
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
        $metaTag = MetaTag::find($id);
        return view('admin.meta-tag.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'meta_title' => 'required',
            'meta_description' => 'required',
            'meta_keywords' => 'required',

        ]);

        $data = $request->all();
        $metaTag = MetaTag::findOrFail($id);
        $metaTag->update($data);

        return redirect()->route('admin.meta.tag.index')->with('success', 'Meta tag updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the Meta tag by ID
            $metaTag = MetaTag::findOrFail($id);

            // Delete the Meta tag
            $metaTag->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Meta tag deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the metadmin.meta-tag.',
            ], 500);
        }
    }
}
