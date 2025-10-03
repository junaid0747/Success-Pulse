<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\AboutUsPageContent;
use App\Models\Blog;
use App\Models\Book;
use App\Models\BusinessIdeas;
use App\Models\BusinessNews;
use App\Models\CareerOpportunities;
use App\Models\CaseStudies;
use App\Models\CaseStudiesPageContent;
use App\Models\Category;
use App\Models\ChooseUs;
use App\Models\ContactUs;
use App\Models\CourseFaqs;
use App\Models\CourseLearnerStories;
use App\Models\Courses;
use App\Models\IndustriesPageContent;
use App\Models\Industry;
use App\Models\Interview;
use App\Models\Interviews;
use App\Models\InterviewsPageSetting;
use App\Models\MissionVision;
use App\Models\NewsLetterSubscription;
use App\Models\OurCommunity;
use App\Models\OurConsultingProcess;
use App\Models\OurDedicatedTeam;
use App\Models\OurSuccessStories;
use App\Models\PrivacyPolicy;
use App\Models\RelatedItem;
use App\Models\Requests;
use App\Models\Resource;
use App\Models\Service;
use App\Models\ServicePageContent;
use App\Models\Setting;
use App\Models\SubCategory;
use App\Models\SuccessStories;
use App\Models\Tag;
use App\Models\Testimonials;
use App\Services\StructuredDataService;
use App\Traits\ViewTracker;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Taggable;

class FrontendController extends Controller
{
    use ViewTracker;
    protected $structuredDataService;

    public function __construct(StructuredDataService $structuredDataService)
    {
        $this->structuredDataService = $structuredDataService;
    }
    public function index()
    {

        $setting = Setting::first();


        $successStories = SuccessStories::where('status', 'Published')->get();

        $businessIdeas = BusinessIdeas::with('category.category')->where('status', 'Published')->get();

        $latestBusinessIdeas = BusinessIdeas::where('status', 'Published')->latest()->take(4)->get();

        $interviews = Interview::where('status', 'Published')->get();
        $popularInterviews = Interview::where('type', 'Popular')->where('status', 'Published')->get();
        $latestInterviews = Interview::where('type', 'Latest')->where('status', 'Published')->get();

        $blogs = Blog::with('category.category')->where('status', 'Published')->get();

        $popularBlogs = $blogs->where('type', 'Popular')->where('status', 'Published');
        $latestBlogs = $blogs->where('type', 'Latest')->where('status', 'Published');
        $categories = Category::take(5)->get();

        // Fetch the trending items based on the max likes
        $trendingBlogs = Blog::where('status', 'Published')->orderBy('likes', 'desc')->take(4)->get();
        $trendingInterviews = Interview::where('status', 'Published')->orderBy('likes', 'desc')->take(4)->get();
        $trendingBusinessIdeas = BusinessIdeas::where('status', 'Published')->orderBy('likes', 'desc')->take(4)->get();

        // Merge and sort by likes
        $trending = collect()
            ->merge($trendingBlogs)
            ->merge($trendingInterviews)
            ->merge($trendingBusinessIdeas)
            ->sortByDesc('likes')
            ->take(4);

        $today = Carbon::today();
        $todaysLatestItems = Blog::with('category', 'allLikes', 'comments')->where('status', 'Published')->latest()->take(4)->get();

        $businessNewsQuery = BusinessNews::with('category.category')
            ->where('status', 'Published');
        $latestBusinessNews = (clone $businessNewsQuery)->latest()->take(6)->get();
        $popularBusinessNews = (clone $businessNewsQuery)->where('type', 'Popular')->get();
        $trendingBusinessNews = (clone $businessNewsQuery)->orderByDesc('likes')->orderByDesc('views')->take(6)->get();

        $coursesNewsQuery = Courses::with('category.category')
            ->where('status', 'Published');
        $latestCourses = (clone $coursesNewsQuery)->latest()->take(6)->get();
        $popularCourses = (clone $coursesNewsQuery)->where('type', 'Popular')->get();
        $trendingCourses = (clone $coursesNewsQuery)->orderByDesc('enrolled')->orderByDesc('rating')->take(6)->get();

        $resourcesQuery = Resource::with('category.category')
            ->where('status', 'Published');
        $latestResources = (clone $resourcesQuery)->latest()->take(6)->get();
        $popularResources = (clone $resourcesQuery)->where('type', 'Popular')->get();
        $trendingResources = (clone $resourcesQuery)->orderByDesc('likes')->orderByDesc('views')->take(6)->get();
        // dd($trendingCourses);

        // $todaysLatestItems = collect([
        //     ...Blog::with('category.category')->where('status','Published')->latest()->take(4)->get(),
        //     ...BusinessIdeas::with('category.category')->where('status','Published')->latest()->take(2)->get()
        // ])->sortByDesc('created_at');

        // Generate structured data
        // $structuredServices = $services->map(fn($service) => $this->structuredDataService->generate('service', $service));
        // $structuredBlogs = $blogs->map(fn($blog) => $this->structuredDataService->generate('blog', $blog));
        // $structuredCourses = $courses->map(fn($course) => $this->structuredDataService->generate('course', $course));
        // $structuredIndustries = $industries->map(fn($industry) => $this->structuredDataService->generate('industry', $industry));
        // $structuredCaseStudies = $caseStudies->map(fn($caseStudy) => $this->structuredDataService->generate('caseStudy', $caseStudy));



        return view('frontend.index', get_defined_vars());
    }

    public function interviews(Request $request)
    {
        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');

        $query = Interview::with('category.category', 'moduleCategorySubcategory')->where('status', 'Published');

        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }

        $interviews = $query->get();
        $popularInterviews = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestInterviews = $query->where('type', 'Latest')->where('status', 'Published')->get();
        $allInterviews = Interview::where('status', 'Published')->take(20)->get();
        $categories = Category::where('type', 'Interviews')->get();
        $interviewsPageSetting = InterviewsPageSetting::first();
        // dd($interviews);
        // Return JSON response for AJAX calls
        if ($request->ajax()) {
            return response()->json(['interviews' => $interviews]);
        }

        return view('frontend.interviews', get_defined_vars());
    }


    public function interviewDetail(Request $request, $slug = null, $tag = null)
    {
        $id = Interview::where('slug', $slug)->pluck('id')->first();
        $interviewDetail = Interview::with('category', 'relatedItems.related', 'tags','faqs')->find($id);
        $popularInterviews = Interview::where('type', 'Popular')->get();
        $latestInterviews = Interview::latest()->take(4)->get();
        $latestInterviews = Interview::orderBy('created_at', 'desc')->take(4)->get();

        $goupedMerge = $interviewDetail->getGroupedMergedRelatedItems();
        $faqs = $interviewDetail->faqs;

        $this->trackView($id, 'interview', $request);

        return view('frontend.interview-detail', get_defined_vars());
    }


    public function successStories(Request $request)
    {
        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');
        $today = Carbon::today();

        $query = SuccessStories::with('category.category', 'moduleCategorySubcategory')->where('status', 'Published');
        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }


        $successStories = $query->where('status', 'Published')->get();
        $popularSuccessStories = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestSuccessStories = $query->latest()->take(5)->where('status', 'Published')->get();
        $todaySuccessStories = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allSuccessStories = SuccessStories::take(20)->where('status', 'Published')->get();

        $categories = Category::where('type', 'Success Stories')->get();

        if ($request->ajax()) {
            return response()->json(['successStories' => $successStories]);
        }

        return view('frontend.success-stories', get_defined_vars());
    }

    public function successStoriesDetail(Request $request, $slug = null, $tag = null)
    {
        $id = SuccessStories::where('slug', $slug)->pluck('id')->first();
        $successStoriesDetail = SuccessStories::with('category', 'relatedCourses', 'tags','faqs')->find($id);
        $popularSuccessStories = SuccessStories::where('type', 'Popular')->get();
        $latestSuccessStories = SuccessStories::latest()->take(4)->get();
        $latestSuccessStories = SuccessStories::orderBy('created_at', 'desc')->take(4)->get();

        // $structuredBlogs = $blogDetail->map(fn($blog) => $this->structuredDataService->generate('blog', $blog));
        $goupedMerge = $successStoriesDetail->getGroupedMergedRelatedItems();
        $this->trackView($id, 'success_story', $request);
        $faqs = $successStoriesDetail->faqs;

        return view('frontend.success-stories-detail', get_defined_vars());
    }

    public function businessIdeas(Request $request)
    {
        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');
        $today = Carbon::today();

        $query = BusinessIdeas::with('category.category','moduleCategorySubcategory')->where('status', 'Published');

        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }


        $businessIdeas = $query->with('category.category')->where('status', 'Published')->get();
        $popularBusinessIdeas = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestBusinessIdeas = $query->where('status', 'Published')->latest()->take(10)->get();
        $todayBusinessIdeas = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allBusinessIdeas = BusinessIdeas::where('status', 'Published')->take(20)->get();

        $categories = Category::where('type', 'Business Ideas')->get();

        // $structuredIndustries = $industries->map(fn($industry) => $this->structuredDataService->generate('industry', $industry));
        if ($request->ajax()) {
            return response()->json(['businessIdeas' => $businessIdeas]);
        }
        return view('frontend.business-ideas', get_defined_vars());
    }

    public function businessIdeasDetail(Request $request, $slug = null, $tag = null)
    {
        $id = BusinessIdeas::where('slug', $slug)->pluck('id')->first();
        $businessIdeasDetail = BusinessIdeas::with('category', 'relatedCourses', 'tags','faqs')->find($id);
        $popularBusinessIdeas = BusinessIdeas::where('type', 'Popular')->get();
        $latestBusinessIdeas = BusinessIdeas::latest()->take(4)->get();
        $latestBusinessIdeas = BusinessIdeas::orderBy('created_at', 'desc')->take(4)->get();

        $goupedMerge = $businessIdeasDetail->getGroupedMergedRelatedItems();

        $this->trackView($id, 'business_idea', $request);
        $faqs = $businessIdeasDetail->faqs;

        // $structuredBlogs = $blogDetail->map(fn($blog) => $this->structuredDataService->generate('blog', $blog));

        return view('frontend.business-ideas-detail', get_defined_vars());
    }

    public function businessNews(Request $request)
    {
        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');
        $today = Carbon::today();

        $query = BusinessNews::with('category.category','moduleCategorySubcategory')->where('status', 'Published');
        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }


        $businessIdeas = $query->with('category.category')->where('status', 'Published')->get();
        $popularBusinessIdeas = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestBusinessIdeas = $query->where('status', 'Published')->latest()->take(10)->get();
        $todayBusinessIdeas = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allBusinessIdeas = BusinessNews::where('status', 'Published')->take(20)->get();

        $categories = Category::where('type', 'Business News')->get();

        // dd($businessIdeas);
        // $structuredIndustries = $industries->map(fn($industry) => $this->structuredDataService->generate('industry', $industry));
        if ($request->ajax()) {
            return response()->json(['businessIdeas' => $businessIdeas]);
        }
        return view('frontend.business-news', get_defined_vars());
    }

    public function businessNewsDetail(Request $request, $slug = null, $tag = null)
    {
        $id = BusinessNews::where('slug', $slug)->pluck('id')->first();
        $businessIdeasDetail = BusinessNews::with('category', 'user', 'relatedCourses', 'tags','faqs')->find($id);
        $popularBusinessIdeas = BusinessNews::where('type', 'Popular')->get();
        $latestBusinessIdeas = BusinessNews::latest()->take(4)->get();
        $latestBusinessIdeas = BusinessNews::orderBy('created_at', 'desc')->take(4)->get();

        // $structuredBlogs = $blogDetail->map(fn($blog) => $this->structuredDataService->generate('blog', $blog));
        $goupedMerge = $businessIdeasDetail->getGroupedMergedRelatedItems();

        $this->trackView($id, 'business_news', $request);
        $faqs = $businessIdeasDetail->faqs;

        return view('frontend.business-news-detail', get_defined_vars());
    }

    public function blogs(Request $request)
    {

        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');
        $today = Carbon::today();

        $query = Blog::with('category.category','moduleCategorySubcategory')->where('status', 'Published');
        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }


        $blogs = $query->with('category.category')->where('status', 'Published')->get();
        $popularBlogs = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestBlogs = $query->where('status', 'Published')->latest()->take(10)->get();
        $todayBlogs = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allBlogs = Blog::where('status', 'Published')->take(20)->get();
        $trendingBlogs = Blog::trending()->get();

        $categories = Category::where('type', 'Blogs')->get();

        if ($request->ajax()) {
            return response()->json(['blogs' => $blogs]);
        }


        return view('frontend.blogs', get_defined_vars());
    }


    public function blogDetail(Request $request, $slug = null, $tag = null)
    {
        $id = Blog::where('slug', $slug)->pluck('id')->first();
        $blogDetail = Blog::with(['category', 'allLikes', 'comments', 'relatedCourses', 'tags','faqs'])->find($id);
        $popularBlogs = Blog::where('type', 'Popular')->get();
        $latestBlogs = Blog::latest()->take(4)->get();
        $latestBlogs = Blog::orderBy('created_at', 'desc')->take(4)->get();

        // $structuredBlogs = $blogDetail->map(fn($blog) => $this->structuredDataService->generate('blog', $blog));
        $goupedMerge = $blogDetail->getGroupedMergedRelatedItems();
        $this->trackView($id, 'blog', $request);
        $faqs = $blogDetail->faqs;


        return view('frontend.blog-detail', get_defined_vars());
    }


    public function coursesCategory(Request $request)
    {
        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');
        $search = $request->query('search'); // Get search query
        $today = Carbon::today();

        $query = Courses::with('category.category', 'moduleCategorySubcategory');

        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });

        if ($region) {
            $query->where('region', $region);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('heading', 'LIKE', "%{$search}%")
                    ->orWhere('short_description', 'LIKE', "%{$search}%")
                    ->orWhereHas('category', function ($q) use ($search) { // Search by category name
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $courses = $query->with('category.category')->where('status', 'Published')->get();
        $popularCourses = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestCourses = $query->where('status', 'Published')->latest()->take(10)->get();
        $todayCourses = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allCourses = Courses::where('status', 'Published')->take(20)->get();
        $categories = Category::has('courses')->get();


        if ($request->ajax()) {
            return response()->json(['courses' => $courses]);
        }

        $courseCategories = Category::withCount('courses')->having('courses_count', '>', 0)->get();

        $courseReviews = CourseLearnerStories::get();

        return view('frontend.courses-category', get_defined_vars());
    }


    public function allCategory(Request $request)
    {
        $courseCategories = Category::withCount('courses')->having('courses_count', '>', 0)->get();
        $courseReviews = CourseLearnerStories::get();
        return view('frontend.all-category', get_defined_vars());
    }

    public function coursesSubcategory(Request $request, $id)
    {
        $courseSubcategories = SubCategory::withCount('courses')->where('category_id', $id)->get();
        return view('frontend.courses-subcategory', get_defined_vars());
    }
    public function courses(Request $request, $categorySlug = null, $subcategorySlug = null)
    {

        $categoryId = Category::where('slug', $categorySlug)->pluck('id')->first();
        $subcategoryId = SubCategory::where('slug', $subcategorySlug)->pluck('id')->first();
        // $subcategoryId = $request->query('subcategory_id');
        $subcategoryId = $subcategoryId;

        $region = $request->query('region');
        $search = $request->query('search');
        $today = Carbon::today();

        $query = Courses::query()->with('category.category','moduleCategorySubcategory');

        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('heading', 'LIKE', "%{$search}%")
                    ->orWhere('short_description', 'LIKE', "%{$search}%")
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $courses = $query->where('status', 'Published')->get();
        $popularCourses = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestCourses = $query->where('status', 'Published')->latest()->take(10)->get();
        $todayCourses = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allCourses = Courses::where('status', 'Published')->take(20)->get();
        $categories = Category::get();
        $subcategories = SubCategory::where('category_id', $categoryId)->get();

        if ($request->ajax()) {
            return response()->json(['courses' => $courses]);
        }

        $courseCategories = Category::withCount('courses')->get();
        $courseReviews = CourseLearnerStories::get();

        return view('frontend.courses', get_defined_vars());
    }



    public function courseDetail($slug = null)
    {
        $id = Courses::where('slug', $slug)->pluck('id')->first();
        $course = Courses::with('category', 'courseSyllabus', 'courseFAQs', 'courseLearnerStories', 'courseCertifications', 'courseKeyAspects', 'courseKeyConcepts')->findOrFail($id);
        $relatedCourse = Courses::where('category_id', $course->category_id)->take(3)->get();

        $goupedMerge = $course->getGroupedMergedRelatedItems();

        return view('frontend.course-detail-2', get_defined_vars());
    }

    public function resources(Request $request)
    {
        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');
        $today = Carbon::today();

        $query = Resource::with('category.category','moduleCategorySubcategory')->where('status', 'Published');

        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }


        $resources = $query->with('category.category')->where('status', 'Published')->get();
        $popularResources = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestResources = $query->where('status', 'Published')->latest()->take(10)->get();
        $todayResources = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allResources = Resource::where('status', 'Published')->take(20)->get();

        $categories = Category::where('type', 'Resources')->get();


        // $structuredIndustries = $industries->map(fn($industry) => $this->structuredDataService->generate('industry', $industry));
        if ($request->ajax()) {
            return response()->json(['resources' => $resources]);
        }
        return view('frontend.resources', get_defined_vars());
    }

    public function resourcesDetail(Request $request, $slug = null)
    {

        $resourceId = Resource::where('slug', $slug)->pluck('id')->first();
        if (!$resourceId) {
            abort(404, 'Resource not found');
        }

        $resourceDetail = Resource::with(['category', 'allLikes', 'comments', 'relatedCourses', 'tags','faqs'])->find($resourceId);
        if (!$resourceDetail) {
            abort(404, 'Resource details not found');
        }

        $popularBlogs = Resource::where('type', 'Popular')->get();
        $latestBlogs = Resource::latest()->take(4)->get();

        $goupedMerge = $resourceDetail->getGroupedMergedRelatedItems();

        $this->trackView($resourceId, 'resource', $request);
        $faqs = $resourceDetail->faqs;

        return view('frontend.resources-detail', get_defined_vars());
    }


    public function books(Request $request)
    {
        $categoryId = $request->query('category_id');
        $subcategoryId = $request->query('subcategory_id');
        $region = $request->query('region');
        $today = Carbon::today();

        $query = Book::with('category.category','moduleCategorySubcategory')->where('status', 'Published');

        $query->whereHas('moduleCategorySubcategory', function ($q) use ($categoryId, $subcategoryId) {
            if ($categoryId) {
                $q->where('category_id', $categoryId);
            }
            if ($subcategoryId) {
                $q->where('sub_category_id', $subcategoryId);
            }
        });
        if ($region) {
            $query->where('region', $region);
        }


        $resources = $query->with('category.category')->where('status', 'Published')->get();
        $popularResources = $query->where('type', 'Popular')->where('status', 'Published')->get();
        $latestResources = $query->where('status', 'Published')->latest()->take(10)->get();
        $todayResources = $query->whereDate('created_at', $today)->where('status', 'Published')->latest()->take(5)->get();

        $allResources = Book::where('status', 'Published')->take(20)->get();

        $categories = Category::where('type', 'Book')->get();

        // $structuredIndustries = $industries->map(fn($industry) => $this->structuredDataService->generate('industry', $industry));
        if ($request->ajax()) {
            return response()->json(['resources' => $resources]);
        }
        return view('frontend.book', get_defined_vars());
    }

    public function booksDetail(Request $request, $slug = null)
    {

        $resourceId = Book::where('slug', $slug)->pluck('id')->first();
        if (!$resourceId) {
            abort(404, 'Resource not found');
        }

        $resourceDetail = Book::with(['category', 'allLikes', 'comments', 'relatedCourses', 'tags','faqs'])->find($resourceId);
        if (!$resourceDetail) {
            abort(404, 'Resource details not found');
        }

        $popularBlogs = Book::where('type', 'Popular')->get();
        $latestBlogs = Book::latest()->take(4)->get();
        $goupedMerge = $resourceDetail->getGroupedMergedRelatedItems();

        $this->trackView($resourceId, 'book', $request);
        $faqs = $resourceDetail->faqs;

        return view('frontend.book-detail', get_defined_vars());
    }


    public function contactUs()
    {
        return view('frontend.contact-us');
    }

    public function aboutUs()
    {
        $aboutUs = AboutUs::first();
        return view('frontend.about-us', get_defined_vars());
    }

    public function becomeContributor()
    {
        $aboutUs = AboutUs::first();
        return view('frontend.become-contributor', get_defined_vars());
    }


    public function termAndCondition()
    {
        $termAndCondition = PrivacyPolicy::first();
        return view('frontend.term-and-condition', get_defined_vars());
    }

    public function privacyPolicy()
    {
        $privacyPolicy = PrivacyPolicy::first();
        return view('frontend.privacy-policy', get_defined_vars());
    }

    public function helpAndFaqs()
    {
        $courseFaqs = CourseFaqs::get();
        return view('frontend.faqs', get_defined_vars());
    }

    public function sendRequest(Request $request)
    {
        $validatedData = $request->validate([
            'subject' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|string',
            'message' => 'required|string',
        ]);

        if (!$validatedData['name']  || !$validatedData['email']) {
            return redirect()->back()->withErrors(['All fields are required if one is missing.']);
        }

        // Save the service data to the database
        ContactUs::create($validatedData);

        return redirect()->back()->with('success', 'Request sent successfully!');
    }

    public function newsLetterSubscription(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|string|email',
        ]);

        $existingSubscription = NewsLetterSubscription::where('email', $validatedData['email'])->first();

        if ($existingSubscription) {
            return redirect()->back()->with('error', 'You have already subscribed!');
        }

        NewsLetterSubscription::create($validatedData);

        return redirect()->back()->with('success', 'Subscribed successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return redirect()->back();
        }

        // Search in Blogs
        $blogs = Blog::where('title', 'LIKE', "%{$query}%")
            ->orWhere('short_content', 'LIKE', "%{$query}%")
            ->get();

        // Search in Business Ideas
        $businessIdeas = BusinessIdeas::where('title', 'LIKE', "%{$query}%")
            ->orWhere('content', 'LIKE', "%{$query}%")
            ->get();

        // Search in Interviews
        $interviews = Interview::where('title', 'LIKE', "%{$query}%")
            ->orWhere('content', 'LIKE', "%{$query}%")
            ->get();

        // Search in Success Stories
        $successStories = SuccessStories::where('title', 'LIKE', "%{$query}%")
            ->orWhere('content', 'LIKE', "%{$query}%")
            ->get();

        return view('frontend.search-result', compact('blogs', 'businessIdeas', 'interviews', 'successStories', 'query'));
    }

    public function getSubcategories($category_id)
    {
        $subcategories = SubCategory::where('category_id', $category_id)->get();
        return response()->json($subcategories);
    }


    public function tagPage(Request $request, $type = null, $slug = null)
    {
        $tagId = Tag::where('slug', $slug)->value('id');

        if (!$tagId) {
            abort(404);
        }

        $modelClass = 'App\\Models\\' . Str::studly($type);
        $modelIds = DB::table('taggables')
            ->where('tag_id', $tagId)
            ->where('module_type', $modelClass)
            ->pluck('module_id');

        $tagContent = $modelClass::with('category', 'relatedItems', 'tags')
            ->whereIn('id', $modelIds)
            ->latest()
            ->get();

        if ($tagContent->isNotEmpty()) {
            $this->trackView($tagContent->first()->id, $type, $request);
        }

        return view('frontend.tag-page', get_defined_vars());
    }
}
