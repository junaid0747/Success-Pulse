<?php

use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BasicSettingController;
use App\Http\Controllers\Admin\BlogsController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BusinessIdeasController;
use App\Http\Controllers\Admin\BusinessNewsController;
use App\Http\Controllers\Admin\CareerOpportunitiesController;
use App\Http\Controllers\Admin\CaseStudiesController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChooseUsController;
use App\Http\Controllers\Admin\CourseCertificationsController;
use App\Http\Controllers\Admin\CourseFaqsController;
use App\Http\Controllers\Admin\CourseKeyAspectsController;
use App\Http\Controllers\Admin\CourseKeyConceptsController;
use App\Http\Controllers\Admin\CourseLearnerStoriesController;
use App\Http\Controllers\Admin\CoursesController;
use App\Http\Controllers\Admin\CourseSyllabusController;
use App\Http\Controllers\Admin\FaqsController;
use App\Http\Controllers\Admin\IndustriesController;
use App\Http\Controllers\Admin\InterviewsController;
use App\Http\Controllers\Admin\MetaTagsController;
use App\Http\Controllers\Admin\OurCommunityController;
use App\Http\Controllers\Admin\OurConsultingProcessController;
use App\Http\Controllers\Admin\OurDedicatedTeamController;
use App\Http\Controllers\Admin\OurSuccessStoriesController;
use App\Http\Controllers\Admin\PrivacyPolicyController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\SucessStoriesController;
use App\Http\Controllers\Admin\TestimonialsController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\User\BlogsController as UserBlogsController;
use App\Http\Controllers\User\BusinessIdeasController as UserBusinessIdeasController;
use App\Http\Controllers\User\BusinessNewsController as UserBusinessNewsController;
use App\Http\Controllers\User\InterviewsController as UserInterviewsController;
use App\Http\Controllers\User\SuccessStoriesController;
use App\Http\Controllers\User\UserController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\CourseSyllabus;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;

// Route::get('/robots.txt', function () {
//     // Get the APP_URL from the environment file
//     $appUrl = env('APP_URL', 'https://yourdomain.com'); // Fallback to your default URL if APP_URL is not set

//     $content = <<<EOT
// User-agent: *
// Allow: /

// # Disallow unnecessary pages
// Disallow: /load-more-case-studies
// Disallow: /admin
// Disallow: /dashboard

// # Allow blog pages
// Allow: /blog
// Allow: /blog-detail/

// # Allow course pages
// Allow: /courses
// Allow: /course-detail/

// # Allow case study pages
// Allow: /case-studies
// Allow: /case-studies-detail/

// # Allow service and industry pages
// Allow: /services
// Allow: /service-detail/
// Allow: /industries
// Allow: /industries-detail/

// # Allow company pages
// Allow: /about-us
// Allow: /contact-us

// Sitemap: {$appUrl}/sitemap.xml
// EOT;

//     return response($content)->header('Content-Type', 'text/plain');
// });

Route::get('/foo', function () {
    Artisan::call('storage:link');

    return response()->json(['message' => 'storage linked']);
});

Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return response()->json(['message' => 'Cache cleared and optimized successfully!']);
});



Route::get('/', [FrontendController::class, 'index'])->name('index');
Route::get('/interviews', [FrontendController::class, 'interviews'])->name('interviews');
Route::get('/interview-detail/{slug?}/{tag?}', [FrontendController::class, 'interviewDetail'])->name('interview-detail');
Route::get('/interviews-featured', [FrontendController::class, 'interviewsFeatured'])->name('interviews-featured');
Route::get('/interviews-industry', [FrontendController::class, 'interviewsIndustry'])->name('interviews-industry');
Route::get('/interviews-region', [FrontendController::class, 'interviewsRegion'])->name('interviews-region');

Route::get('/success-stories', [FrontendController::class, 'successStories'])->name('success-stories');
Route::get('/success-stories-detail/{id?}', [FrontendController::class, 'successStoriesDetail'])->name('success-stories-detail');
Route::get('/success-stories-featured', [FrontendController::class, 'successStoriesFeatured'])->name('success-stories-featured');
Route::get('/success-stories-category', [FrontendController::class, 'successStoriesCategory'])->name('success-stories-category');
Route::get('/success-stories-region', [FrontendController::class, 'successStoriesRegion'])->name('success-stories-region');

Route::get('/business-ideas', [FrontendController::class, 'businessIdeas'])->name('business-ideas');
Route::get('/business-ideas-detail/{id?}', [FrontendController::class, 'businessIdeasDetail'])->name('business-ideas-detail');
Route::post('/business-idea-document-payment/{id}', [PaymentController::class, 'payForDocument']);
Route::get('/payment-success/{id}', [PaymentController::class, 'paymentSuccess'])->name('payment.success');

Route::get('/business-news', [FrontendController::class, 'businessNews'])->name('business-news');
Route::get('/business-news-detail/{id?}', [FrontendController::class, 'businessNewsDetail'])->name('business-news-detail');
Route::post('/business-news-document-payment/{id}', [PaymentController::class, 'payForDocumentBusinessNews']);
Route::get('/payment-success-business-news/{id}', [PaymentController::class, 'paymentSuccessBusinessNews'])->name('payment.success.business.news');


Route::get('/blogs', [FrontendController::class, 'blogs'])->name('blogs');
Route::get('/blog-detail/{id?}', [FrontendController::class, 'blogDetail'])->name('blog-detail');
Route::get('/blogs-latest', [FrontendController::class, 'blogsLatest'])->name('blogs-latest');
Route::get('/blogs-popular', [FrontendController::class, 'blogsPopular'])->name('blogs-popular');
Route::get('/blogs-category', [FrontendController::class, 'blogsCategory'])->name('blogs-category');

Route::get('/courses', [FrontendController::class, 'coursesCategory'])->name('courses-category');
Route::get('/courses/course-detail/{slug?}', [FrontendController::class, 'courseDetail'])->name('course-detail');
Route::get('/courses/all-category', [FrontendController::class, 'allCategory'])->name('all-category');
Route::get('/courses/subcategory/{id?}', [FrontendController::class, 'coursesSubcategory'])->name('courses-subcategory');
Route::get('/courses/{catslug?}/{subcatslug?}', [FrontendController::class, 'courses'])->name('courses');

Route::get('/resources', [FrontendController::class, 'resources'])->name('resources');
Route::get('/resources/resources-detail/{slug?}', [FrontendController::class, 'resourcesDetail'])->name('resources-detail');
Route::post('/resources-document-payment/{id}', [PaymentController::class, 'payForDocumentResources']);

Route::get('/books', [FrontendController::class, 'books'])->name('books');
Route::get('/books/books-detail/{slug?}', [FrontendController::class, 'booksDetail'])->name('books-detail');
Route::post('/books-document-payment/{id}', [PaymentController::class, 'payForBooks']);

Route::get('/payment-success-resources/{id}', [PaymentController::class, 'paymentSuccessResources'])->name('payment.success.resources');
Route::get('/payment-success-books/{id}', [PaymentController::class, 'paymentSuccessBooks'])->name('payment.success.books');



Route::get('/write-for-us', [FrontendController::class, 'writeForUs'])->name('write-for-us');
Route::get('/write-for-us-submission-guidelines', [FrontendController::class, 'writeForUsSubmissionGuidelines'])->name('write-for-us-submission-guidelines');
Route::get('/write-for-us-faq', [FrontendController::class, 'writeForUsFaq'])->name('write-for-us-faq');

Route::get('/contact-us', [FrontendController::class, 'contactUs'])->name('contact-us');
Route::get('/contact-us-general-inquiries', [FrontendController::class, 'contactUsGeneralInquiries'])->name('contact-us-general-inquiries');
Route::get('/contact-us-media-and-partnership', [FrontendController::class, 'contactUsMediaAndPartnership'])->name('contact-us-media-and-partnership');
Route::post('/send-request', [FrontendController::class, 'sendRequest'])->name('send-request');

Route::get('/careers', [FrontendController::class, 'careers'])->name('careers');
Route::get('/careers-application/{id?}', [FrontendController::class, 'careersApplication'])->name('careers-application');
Route::post('/careers-application-store', [FrontendController::class, 'careersApplicationStore'])->name('careers-application-store');

Route::get('/about-us', [FrontendController::class, 'aboutUs'])->name('about-us');
Route::get('/become-a-contributor', [FrontendController::class, 'becomeContributor'])->name('become.contributor');


Route::get('/term-and-condition', [FrontendController::class, 'termAndCondition'])->name('term-and-condition');
Route::get('/privacy-policy', [FrontendController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/help-and-faqs', [FrontendController::class, 'helpAndFaqs'])->name('help-and-faqs');

Route::post('/newsletter-subscription', [FrontendController::class, 'newsLetterSubscription'])->name('newsletter-subscription');
Route::post('/comment/store', [CommentController::class, 'store'])->middleware('auth')->name('comment.store');
Route::post('/like-toggle', [LikeController::class, 'toggleLike'])->name('like.toggle');
Route::get('/search', [FrontendController::class, 'search'])->name('global.search');

Route::get('/get-subcategories', [SubCategoryController::class, 'getSubcategories'])->name('get.subcategories');
Route::get('/subcategories/{id}', [FrontendController::class, 'getSubcategories']);

Route::get('/{type?}/tag/{tagslug?}', [FrontendController::class, 'tagPage'])->name('tag.page');


Route::prefix('admin')->middleware(['auth', 'role:super_admin,admin'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/relate-items', [AdminController::class, 'relateItems'])->name('admin.relate.items');
    Route::get('/search', [AdminController::class, 'search'])->name('admin.search');
    Route::post('/upload-image',  [AdminController::class, 'uploadImage'])->name('admin.upload.image');


    Route::get('/roles', [RolePermissionController::class, 'index'])->name('admin.roles.index');
    Route::post('/roles/create', [RolePermissionController::class, 'createRole'])->name('admin.roles.create');
    Route::post('/permissions/create', [RolePermissionController::class, 'createPermission'])->name('admin.permissions.create');
    Route::post('/roles/assign-permissions', [RolePermissionController::class, 'assignPermissionToRole'])->name('admin.roles.assign.permissions');
    Route::post('/users/assign-role', [RolePermissionController::class, 'assignRoleToUser'])->name('admin.users.assign.role');

    Route::prefix('users')->middleware('permission:manage_users')->group(function () {
        Route::get('/index', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/create', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('/store', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/edit/{id}', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/update/{id}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/delete/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

        Route::get('/login-as/{user}', [AdminUserController::class, 'loginAs'])->name('admin.users.loginAs');


    });

    Route::prefix('category')->group(function () {
        Route::get('/index', [CategoryController::class, 'index'])->name('admin.category.index');
        Route::get('/{type?}/create', [CategoryController::class, 'create'])->name('admin.category.create');
        Route::post('/store', [CategoryController::class, 'store'])->name('admin.category.store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
        Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('admin.category.destroy');
    });

    Route::prefix('subcategory')->group(function () {
        Route::get('/index', [SubCategoryController::class, 'index'])->name('admin.subcategory.index');
        Route::get('/{type?}/create', [SubCategoryController::class, 'create'])->name('admin.subcategory.create');
        Route::post('/store', [SubCategoryController::class, 'store'])->name('admin.subcategory.store');
        Route::get('/edit/{id}', [SubCategoryController::class, 'edit'])->name('admin.subcategory.edit');
        Route::put('/update/{id}', [SubCategoryController::class, 'update'])->name('admin.subcategory.update');
        Route::delete('/delete/{id}', [SubCategoryController::class, 'destroy'])->name('admin.subcategory.destroy');



    });

    Route::prefix('interviews')->group(function () {
        Route::get('/index', [InterviewsController::class, 'index'])->name('admin.interviews.index');
        Route::get('/create', [InterviewsController::class, 'create'])->name('admin.interviews.create');
        Route::post('/store', [InterviewsController::class, 'store'])->name('admin.interviews.store');
        Route::get('/edit/{id}', [InterviewsController::class, 'edit'])->name('admin.interviews.edit');
        Route::post('/update/{id}', [InterviewsController::class, 'update'])->name('admin.interviews.update');
        Route::delete('/delete/{id}', [InterviewsController::class, 'destroy'])->name('admin.interviews.destroy');



    });

    Route::get('get-subcategories1/{category_id}', function ($category_id) {
        return response()->json(SubCategory::whereIn('category_id', explode(',', $category_id))->get());
    })->name('get.subcategories1');

    Route::prefix('business-ideas')->group(function () {
        Route::get('/index', [BusinessIdeasController::class, 'index'])->name('admin.business.ideas.index');
        Route::get('/create', [BusinessIdeasController::class, 'create'])->name('admin.business.ideas.create');
        Route::post('/store', [BusinessIdeasController::class, 'store'])->name('admin.business.ideas.store');
        Route::get('/edit/{id}', [BusinessIdeasController::class, 'edit'])->name('admin.business.ideas.edit');
        Route::put('/update/{id}', [BusinessIdeasController::class, 'update'])->name('admin.business.ideas.update');
        Route::delete('/delete/{id}', [BusinessIdeasController::class, 'destroy'])->name('admin.business.ideas.destroy');
    });

    Route::prefix('business-news')->group(function () {
        Route::get('/index', [BusinessNewsController::class, 'index'])->name('admin.business.news.index');
        Route::get('/create', [BusinessNewsController::class, 'create'])->name('admin.business.news.create');
        Route::post('/store', [BusinessNewsController::class, 'store'])->name('admin.business.news.store');
        Route::get('/edit/{id}', [BusinessNewsController::class, 'edit'])->name('admin.business.news.edit');
        Route::put('/update/{id}', [BusinessNewsController::class, 'update'])->name('admin.business.news.update');
        Route::delete('/delete/{id}', [BusinessNewsController::class, 'destroy'])->name('admin.business.news.destroy');
    });

    Route::prefix('success-stories')->group(function () {
        Route::get('/index', [SucessStoriesController::class, 'index'])->name('admin.success.stories.index');
        Route::get('/create', [SucessStoriesController::class, 'create'])->name('admin.success.stories.create');
        Route::post('/store', [SucessStoriesController::class, 'store'])->name('admin.success.stories.store');
        Route::get('/edit/{id}', [SucessStoriesController::class, 'edit'])->name('admin.success.stories.edit');
        Route::put('/update/{id}', [SucessStoriesController::class, 'update'])->name('admin.success.stories.update');
        Route::delete('/delete/{id}', [SucessStoriesController::class, 'destroy'])->name('admin.success.stories.destroy');
    });



    Route::prefix('blogs')->group(function () {
        Route::get('/index', [BlogsController::class, 'index'])->name('admin.blogs.index');
        Route::get('/create', [BlogsController::class, 'create'])->name('admin.blogs.create');
        Route::post('/store', [BlogsController::class, 'store'])->name('admin.blogs.store');
        Route::get('/edit/{id}', [BlogsController::class, 'edit'])->name('admin.blogs.edit');
        Route::put('/update/{id}', [BlogsController::class, 'update'])->name('admin.blogs.update');
        Route::delete('/delete/{id}', [BlogsController::class, 'destroy'])->name('admin.blogs.destroy');
    });

    Route::prefix('resources')->group(function () {
        Route::get('/index', [ResourcesController::class, 'index'])->name('admin.resources.index');
        Route::get('/create', [ResourcesController::class, 'create'])->name('admin.resources.create');
        Route::post('/store', [ResourcesController::class, 'store'])->name('admin.resources.store');
        Route::get('/edit/{id}', [ResourcesController::class, 'edit'])->name('admin.resources.edit');
        Route::put('/update/{id}', [ResourcesController::class, 'update'])->name('admin.resources.update');
        Route::delete('/delete/{id}', [ResourcesController::class, 'destroy'])->name('admin.resources.destroy');
    });

    Route::prefix('book')->group(function () {
        Route::get('/index', [BookController::class, 'index'])->name('admin.book.index');
        Route::get('/create', [BookController::class, 'create'])->name('admin.book.create');
        Route::post('/store', [BookController::class, 'store'])->name('admin.book.store');
        Route::get('/edit/{id}', [BookController::class, 'edit'])->name('admin.book.edit');
        Route::put('/update/{id}', [BookController::class, 'update'])->name('admin.book.update');
        Route::delete('/delete/{id}', [BookController::class, 'destroy'])->name('admin.book.destroy');
    });

    Route::prefix('courses')->group(function () {
        Route::get('/index', [CoursesController::class, 'index'])->name('admin.courses.index');
        Route::get('/create', [CoursesController::class, 'create'])->name('admin.courses.create');
        Route::post('/store', [CoursesController::class, 'store'])->name('admin.courses.store');
        Route::get('/edit/{id}', [CoursesController::class, 'edit'])->name('admin.courses.edit');
        Route::put('/update/{id}', [CoursesController::class, 'update'])->name('admin.courses.update');
        Route::delete('/delete/{id}', [CoursesController::class, 'destroy'])->name('admin.courses.destroy');

        Route::prefix('kay-aspects')->group(function () {
            Route::get('/index', [CourseKeyAspectsController::class, 'index'])->name('admin.courses.key.aspects.index');
            Route::get('/create', [CourseKeyAspectsController::class, 'create'])->name('admin.courses.key.aspects.create');
            Route::post('/store', [CourseKeyAspectsController::class, 'store'])->name('admin.courses.key.aspects.store');
            Route::get('/edit/{id}', [CourseKeyAspectsController::class, 'edit'])->name('admin.courses.key.aspects.edit');
            Route::put('/update/{id}', [CourseKeyAspectsController::class, 'update'])->name('admin.courses.key.aspects.update');
            Route::delete('/delete/{id}', [CourseKeyAspectsController::class, 'destroy'])->name('admin.courses.key.aspects.destroy');
        });

        Route::prefix('faqs')->group(function () {
            Route::get('/index', [CourseFaqsController::class, 'index'])->name('admin.courses.faqs.index');
            Route::get('/create', [CourseFaqsController::class, 'create'])->name('admin.courses.faqs.create');
            Route::post('/store', [CourseFaqsController::class, 'store'])->name('admin.courses.faqs.store');
            Route::get('/edit/{id}', [CourseFaqsController::class, 'edit'])->name('admin.courses.faqs.edit');
            Route::put('/update/{id}', [CourseFaqsController::class, 'update'])->name('admin.courses.faqs.update');
            Route::delete('/delete/{id}', [CourseFaqsController::class, 'destroy'])->name('admin.courses.faqs.destroy');
        });

        Route::prefix('learner-stories')->group(function () {
            Route::get('/index', [CourseLearnerStoriesController::class, 'index'])->name('admin.courses.learner.stories.index');
            Route::get('/create', [CourseLearnerStoriesController::class, 'create'])->name('admin.courses.learner.stories.create');
            Route::post('/store', [CourseLearnerStoriesController::class, 'store'])->name('admin.courses.learner.stories.store');
            Route::get('/edit/{id}', [CourseLearnerStoriesController::class, 'edit'])->name('admin.courses.learner.stories.edit');
            Route::put('/update/{id}', [CourseLearnerStoriesController::class, 'update'])->name('admin.courses.learner.stories.update');
            Route::delete('/delete/{id}', [CourseLearnerStoriesController::class, 'destroy'])->name('admin.courses.learner.stories.destroy');
        });

        Route::prefix('certifications')->group(function () {
            Route::get('/index', [CourseCertificationsController::class, 'index'])->name('admin.courses.certifications.index');
            Route::get('/create', [CourseCertificationsController::class, 'create'])->name('admin.courses.certifications.create');
            Route::post('/store', [CourseCertificationsController::class, 'store'])->name('admin.courses.certifications.store');
            Route::get('/edit/{id}', [CourseCertificationsController::class, 'edit'])->name('admin.courses.certifications.edit');
            Route::put('/update/{id}', [CourseCertificationsController::class, 'update'])->name('admin.courses.certifications.update');
            Route::delete('/delete/{id}', [CourseCertificationsController::class, 'destroy'])->name('admin.courses.certifications.destroy');
        });

        Route::prefix('syllabus')->group(function () {
            Route::get('/index', [CourseSyllabusController::class, 'index'])->name('admin.courses.syllabus.index');
            Route::get('/create', [CourseSyllabusController::class, 'create'])->name('admin.courses.syllabus.create');
            Route::post('/store', [CourseSyllabusController::class, 'store'])->name('admin.courses.syllabus.store');
            Route::get('/edit/{id}', [CourseSyllabusController::class, 'edit'])->name('admin.courses.syllabus.edit');
            Route::put('/update/{id}', [CourseSyllabusController::class, 'update'])->name('admin.courses.syllabus.update');
            Route::delete('/delete/{id}', [CourseSyllabusController::class, 'destroy'])->name('admin.courses.syllabus.destroy');
        });

        Route::prefix('key-concept')->group(function () {
            Route::get('/index', [CourseKeyConceptsController::class, 'index'])->name('admin.courses.key.concept.index');
            Route::get('/create', [CourseKeyConceptsController::class, 'create'])->name('admin.courses.key.concept.create');
            Route::post('/store', [CourseKeyConceptsController::class, 'store'])->name('admin.courses.key.concept.store');
            Route::get('/edit/{id}', [CourseKeyConceptsController::class, 'edit'])->name('admin.courses.key.concept.edit');
            Route::put('/update/{id}', [CourseKeyConceptsController::class, 'update'])->name('admin.courses.key.concept.update');
            Route::delete('/delete/{id}', [CourseKeyConceptsController::class, 'destroy'])->name('admin.courses.key.concept.destroy');
        });
    });

    Route::prefix('setting')->group(function () {


        Route::get('/index', [SettingController::class, 'index'])->name('admin.setting.index');
        Route::post('/interviews-page-setting-store', [SettingController::class, 'interviewsPageSettingStore'])->name('admin.setting.interviews.page.setting.store');
        Route::post('/service-page-content-store', [SettingController::class, 'servicePageContentStore'])->name('admin.setting.service.page.content.store');
        Route::post('/industries-page-content-store', [SettingController::class, 'industriesPageContentStore'])->name('admin.setting.industries.page.content.store');
        Route::post('/case-studies-page-content-store', [SettingController::class, 'caseStudiesPageContentStore'])->name('admin.setting.case.studies.page.content.store');
        Route::post('/about-us-page-content-store', [SettingController::class, 'aboutUsPageContentStore'])->name('admin.setting.about.us.page.content.store');
    });

    Route::prefix('basic-setting')->group(function () {
        Route::get('/index', [BasicSettingController::class, 'index'])->name('admin.basic.setting.index');
        Route::post('/logo-store', [BasicSettingController::class, 'logoStore'])->name('admin.basic.setting.logo.store');
        Route::post('/footer-store', [BasicSettingController::class, 'footerStore'])->name('admin.basic.setting.footer.store');
        Route::post('/update-password', [BasicSettingController::class, 'updatePassword'])->name('admin.basic.setting.update.password');
    });

    Route::prefix('metaTag')->group(function () {
        Route::get('/index', [MetaTagsController::class, 'index'])->name('admin.meta.tag.index');
        Route::get('/create', [MetaTagsController::class, 'create'])->name('admin.meta.tag.create');
        Route::post('/store', [MetaTagsController::class, 'store'])->name('admin.meta.tag.store');
        Route::get('/edit/{id}', [MetaTagsController::class, 'edit'])->name('admin.meta.tag.edit');
        Route::put('/update/{id}', [MetaTagsController::class, 'update'])->name('admin.meta.tag.update');
        Route::delete('/delete/{id}', [MetaTagsController::class, 'destroy'])->name('admin.meta.tag.destroy');
    });

    Route::prefix('about-us')->group(function () {
        Route::get('/index', [AboutUsController::class, 'index'])->name('admin.about.us.index');
        Route::get('/create', [AboutUsController::class, 'create'])->name('admin.about.us.create');
        Route::post('/store', [AboutUsController::class, 'store'])->name('admin.about.us.store');
        Route::get('/edit/{id}', [AboutUsController::class, 'edit'])->name('admin.about.us.edit');
        Route::put('/update/{id}', [AboutUsController::class, 'update'])->name('admin.about.us.update');
        Route::delete('/delete/{id}', [AboutUsController::class, 'destroy'])->name('admin.about.us.destroy');
    });

    Route::prefix('privacy-policy')->group(function () {
        Route::get('/index', [PrivacyPolicyController::class, 'index'])->name('admin.privacy.policy.index');
        Route::post('/privacy-policy-store', [PrivacyPolicyController::class, 'privacyPolicyStore'])->name('admin.privacy.policy.store');
        Route::post('/term-and-condition-store', [PrivacyPolicyController::class, 'termAndConditionStore'])->name('admin.term.and.condition.store');
    });

    Route::prefix('faqs')->group(function () {
        Route::get('/index', [FaqsController::class, 'index'])->name('admin.faqs.index');
        Route::get('/{type?}/create', [FaqsController::class, 'create'])->name('admin.faqs.create');
        Route::post('/store', [FaqsController::class, 'store'])->name('admin.faqs.store');
        Route::get('/edit/{id}', [FaqsController::class, 'edit'])->name('admin.faqs.edit');
        Route::put('/update/{id}', [FaqsController::class, 'update'])->name('admin.faqs.update');
        Route::delete('/delete/{id}', [FaqsController::class, 'destroy'])->name('admin.faqs.destroy');
    });
});

Route::prefix('user')->middleware(['auth', 'role:user,admin,super_admin'])->group(function () {

    Route::get('/end-impersonation', [AdminUserController::class, 'endImpersonation'])->name('admin.users.endImpersonation');

    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::get('/blogs', [UserController::class, 'blogs'])->name('user.blogs');
    Route::get('/interviews', [UserController::class, 'interviews'])->name('user.interviews');
    Route::get('/success-stories', [UserController::class, 'successStories'])->name('user.success.stories');
    Route::get('/business-ideas', [UserController::class, 'businessIdeas'])->name('user.business.ideas');

    Route::prefix('blogs')->group(function () {
        Route::get('/index', [UserBlogsController::class, 'index'])->name('user.blogs.index');
        Route::get('/create', [UserBlogsController::class, 'create'])->name('user.blogs.create');
        Route::post('/store', [UserBlogsController::class, 'store'])->name('user.blogs.store');
        Route::get('/edit/{id}', [UserBlogsController::class, 'edit'])->name('user.blogs.edit');
        Route::put('/update/{id}', [UserBlogsController::class, 'update'])->name('user.blogs.update');
        Route::delete('/delete/{id}', [UserBlogsController::class, 'destroy'])->name('user.blogs.destroy');
    });

    Route::prefix('business-ideas')->group(function () {
        Route::get('/index', [UserBusinessIdeasController::class, 'index'])->name('user.business.ideas.index');
        Route::get('/create', [UserBusinessIdeasController::class, 'create'])->name('user.business.ideas.create');
        Route::post('/store', [UserBusinessIdeasController::class, 'store'])->name('user.business.ideas.store');
        Route::get('/edit/{id}', [UserBusinessIdeasController::class, 'edit'])->name('user.business.ideas.edit');
        Route::put('/update/{id}', [UserBusinessIdeasController::class, 'update'])->name('user.business.ideas.update');
        Route::delete('/delete/{id}', [UserBusinessIdeasController::class, 'destroy'])->name('user.business.ideas.destroy');
    });

    Route::prefix('business-news')->group(function () {
        Route::get('/index', [UserBusinessNewsController::class, 'index'])->name('user.business.news.index');
        Route::get('/create', [UserBusinessNewsController::class, 'create'])->name('user.business.news.create');
        Route::post('/store', [UserBusinessNewsController::class, 'store'])->name('user.business.news.store');
        Route::get('/edit/{id}', [UserBusinessNewsController::class, 'edit'])->name('user.business.news.edit');
        Route::put('/update/{id}', [UserBusinessNewsController::class, 'update'])->name('user.business.news.update');
        Route::delete('/delete/{id}', [UserBusinessNewsController::class, 'destroy'])->name('user.business.news.destroy');
    });

    Route::prefix('interviews')->group(function () {
        Route::get('/index', [UserInterviewsController::class, 'index'])->name('user.interviews.index');
        Route::get('/create', [UserInterviewsController::class, 'create'])->name('user.interviews.create');
        Route::post('/store', [UserInterviewsController::class, 'store'])->name('user.interviews.store');
        Route::get('/edit/{id}', [UserInterviewsController::class, 'edit'])->name('user.interviews.edit');
        Route::put('/update/{id}', [UserInterviewsController::class, 'update'])->name('user.interviews.update');
        Route::delete('/delete/{id}', [UserInterviewsController::class, 'destroy'])->name('user.interviews.destroy');
    });

    Route::prefix('success-stories')->group(function () {
        Route::get('/index', [SuccessStoriesController::class, 'index'])->name('user.success.stories.index');
        Route::get('/create', [SuccessStoriesController::class, 'create'])->name('user.success.stories.create');
        Route::post('/store', [SuccessStoriesController::class, 'store'])->name('user.success.stories.store');
        Route::get('/edit/{id}', [SuccessStoriesController::class, 'edit'])->name('user.success.stories.edit');
        Route::put('/update/{id}', [SuccessStoriesController::class, 'update'])->name('user.success.stories.update');
        Route::delete('/delete/{id}', [SuccessStoriesController::class, 'destroy'])->name('user.success.stories.destroy');
    });
});


require __DIR__ . '/auth.php';
