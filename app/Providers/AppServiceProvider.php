<?php

namespace App\Providers;

use App\Models\AboutUs;
use App\Models\AboutUsPageContent;
use App\Models\BasicSetting;
use App\Models\Blog;
use App\Models\Book;
use App\Models\BusinessIdeas;
use App\Models\BusinessNews;
use App\Models\CareerOpportunities;
use App\Models\CaseStudies;
use App\Models\CaseStudiesPageContent;
use App\Models\ChooseUs;
use App\Models\CourseCertifications;
use App\Models\CourseKeyAspects;
use App\Models\CourseLearnerStories;
use App\Models\Courses;
use App\Models\IndustriesPageContent;
use App\Models\Industry;
use App\Models\Interview;
use App\Models\Interviews;
use App\Models\InterviewsPageSetting;
use App\Models\OurCommunity;
use App\Models\OurConsultingProcess;
use App\Models\OurDedicatedTeam;
use App\Models\OurSuccessStories;
use App\Models\Resource;
use App\Models\Service;
use App\Models\ServicePageContent;
use App\Models\Setting;
use App\Models\SuccessStories;
use App\Models\Testimonials;
use App\Observers\AboutUsObserver;
use App\Observers\AboutUsPageContentObserver;
use App\Observers\BasicSettingObserver;
use App\Observers\BlogObserver;
use App\Observers\BookObserver;
use App\Observers\BusinessIdeasObserver;
use App\Observers\BusinessNewsObserver;
use App\Observers\CareerOpportunitiesUsObserver;
use App\Observers\CaseStudiesObserver;
use App\Observers\CaseStudiesPageContentObserver;
use App\Observers\ChooseUsObserver;
use App\Observers\CourseCertificationsObserver;
use App\Observers\CourseKeyAspectsObserver;
use App\Observers\CourseLearnerStoriesObserver;
use App\Observers\CoursesObserver;
use App\Observers\IndustriesPageContentObserver;
use App\Observers\IndustryObserver;
use App\Observers\InterviewsObserver;
use App\Observers\InterviewsPageSettingObserver;
use App\Observers\OurCommunityObserver;
use App\Observers\OurConsultingProcessObserver;
use App\Observers\OurDedicatedTeamObserver;
use App\Observers\OurSuccessStoriesObserver;
use App\Observers\ResourceObserver;
use App\Observers\ServiceObserver;
use App\Observers\ServicePageContentObserver;
use App\Observers\SettingObserver;
use App\Observers\SuccessStoriesObserver;
use App\Observers\TestimonialsUsObserver;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Blog::observe(BlogObserver::class);
        Setting::observe(SettingObserver::class);
        Courses::observe(CoursesObserver::class);
        CourseKeyAspects::observe(CourseKeyAspectsObserver::class);
        CourseCertifications::observe(CourseCertificationsObserver::class);
        CourseLearnerStories::observe(CourseLearnerStoriesObserver::class);
        BasicSetting::observe(BasicSettingObserver::class);
        SuccessStories::observe(SuccessStoriesObserver::class);
        Interview::observe(InterviewsObserver::class);
        BusinessIdeas::observe(BusinessIdeasObserver::class);
        AboutUs::observe(AboutUsObserver::class);
        InterviewsPageSetting::observe(InterviewsPageSettingObserver::class);
        BusinessNews::observe(BusinessNewsObserver::class);
        Resource::observe(ResourceObserver::class);
        Book::observe(BookObserver::class);

        if (Schema::hasTable('basic_settings')) {
            $settings = \App\Models\BasicSetting::first();
            if ($settings) {
                View::share('navLogo', $settings->nav_logo);
                View::share('footerLogo', $settings->footer_logo);
                View::share('navLogoAlt', $settings->nav_logo_alt);
                View::share('footerLogoAlt', $settings->footer_logo_alt);
                View::share('contact', $settings->contact);
                View::share('email', $settings->email);
                View::share('location', $settings->location);
            } else {
                // You can set default values if settings are not found
                View::share('navLogo',  URL::asset('assets_frontend/assets/Logo-black.png')); // Provide a default value
                View::share('footerLogo',  URL::asset('assets_frontend/assets/Logo-black.png')); // Provide a default value
                View::share('navLogoAlt',  'nav logo'); // Provide a default value
                View::share('footerLogoAlt',  'footer logo'); // Provide a default value
                View::share('contact', 'contact not provided'); // Provide a default value
                View::share('email', 'email not provided'); // Provide a default value
                View::share('location', 'location not provided'); // Provide a default value


            }
        }

        // Check if settings are found, and then share them with views

    }
}
