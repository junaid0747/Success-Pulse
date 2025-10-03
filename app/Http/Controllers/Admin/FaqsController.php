<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Book;
use App\Models\BusinessIdeas;
use App\Models\BusinessNews;
use App\Models\Courses;
use App\Models\Interview;
use App\Models\RelatedFaqs;
use App\Models\Resource;
use App\Models\SuccessStories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FaqsController extends Controller
{
    public function index()
    {
        // $faqs = RelatedFaqs::query();
        $faqsBlogs = RelatedFaqs::where('type','Blogs')->get();
        $faqsInterviews = RelatedFaqs::where('type','Interviews')->get();
        $faqsSuccessStories = RelatedFaqs::where('type','Success Stories')->get();
        $faqsBusinessIdeas = RelatedFaqs::where('type','Business Ideas')->get();
        $faqsBusinessNews = RelatedFaqs::where('type','Business News')->get();
        $faqsCourses = RelatedFaqs::where('type','Courses')->get();
        $faqsResources = RelatedFaqs::where('type','Resources')->get();
        $faqsBooks = RelatedFaqs::where('type','Book')->get();

        return view('admin.related-faqs.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $type = ucwords(str_replace('-', ' ', $id));

        $faqs = RelatedFaqs::where('type',$type)->get();

        if($type == 'Interviews'){
            $data = Interview::get();
        }elseif($type == 'Courses'){
            $data = Courses::get();
        }elseif($type == 'Success Stories'){
            $data = SuccessStories::get();
        }elseif($type == 'Blogs'){
            $data = Blog::get();
        }elseif($type == 'Business Ideas'){
            $data = BusinessIdeas::get();
        }elseif($type == 'Business News'){
            $data = BusinessNews::get();
        }elseif($type == 'Resources'){
            $data = Resource::get();
        }elseif($type == 'Book'){
            $data = Book::get();
        }else{
            $data = [];
        }

        return view('admin.related-faqs.create',get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $data = $request->all();
        RelatedFaqs::create($data);

        return redirect()->route('admin.faqs.index')->with('success', 'Faqs created successfully!');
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
        $faqs = RelatedFaqs::find($id);

        if($faqs->type == 'Interviews'){
            $data = Interview::get();
        }elseif($faqs->type == 'Courses'){
            $data = Courses::get();
        }elseif($faqs->type == 'Success Stories'){
            $data = SuccessStories::get();
        }elseif($faqs->type == 'Blogs'){
            $data = Blog::get();
        }elseif($faqs->type == 'Business Ideas'){
            $data = BusinessIdeas::get();
        }elseif($faqs->type == 'Business News'){
            $data = BusinessNews::get();
        }elseif($faqs->type == 'Resources'){
            $data = Resource::get();
        }elseif($faqs->type == 'Book'){
            $data = Book::get();
        }else{
            $data = [];
        }
        return view('admin.related-faqs.edit', get_defined_vars());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $data = $request->all();
        $faqs = RelatedFaqs::findOrFail($id);

        $faqs->update($data);

        return redirect()->route('admin.faqs.index')->with('success', 'Faqs updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the courses by ID
            $faqs = RelatedFaqs::findOrFail($id);

            // Delete the courses
            $faqs->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Faqs deleted successfully!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the related-faqs.',
            ], 500);
        }
    }
}
