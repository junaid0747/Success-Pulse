<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUsPageContent;
use App\Models\CaseStudiesPageContent;
use App\Models\IndustriesPageContent;
use App\Models\InterviewsPageSetting;
use App\Models\ServicePageContent;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{


    public function index()
    {
        $setting = Setting::first();
        $interviewsPageSetting = InterviewsPageSetting::first();
        // $industriesPageContent = IndustriesPageContent::first();
        // $caseStudiesPageContent = CaseStudiesPageContent::first();
        // $aboutUsPageContent = AboutUsPageContent::first();

        return view('admin.setting.index', get_defined_vars());
    }

    public function interviewsPageSettingStore(Request $request)
    {


        $data = $request->all();
        $setting = InterviewsPageSetting::first();

        if ($setting) {

            $setting->update($data);
            $message = 'Settings updated successfully!';
        } else {
            $validatedData = $request->validate([
                'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'heading' => 'required|string',
                'description' => 'required|string',
            ]);
            InterviewsPageSetting::create($data);
            $message = 'Settings created successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    // public function interviewsPageContentStore(Request $request)
    // {


    //     $data = $request->except('image');
    //     $setting = InterviewsPageSetting::first();

    //     if ($setting) {

    //         $setting->update($data);
    //         $message = 'Settings updated successfully!';
    //     } else {
    //         $validatedData = $request->validate([
    //             'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //             'heading' => 'required|string',
    //             'description' => 'required|string',
    //         ]);

    //         InterviewsPageSetting::create($data);
    //         $message = 'Settings created successfully!';
    //     }

    //     return redirect()->back()->with('success', $message);
    // }

    // public function industriesPageContentStore(Request $request)
    // {


    //     $data = $request->all();
    //     $setting = IndustriesPageContent::first();

    //     if ($setting) {

    //         $setting->update($data);
    //         $message = 'Settings updated successfully!';
    //     } else {
    //         $validatedData = $request->validate([
    //             'header_image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //             'header_heading_one' => 'required|string',
    //             'header_description' => 'required|string',
    //             'main_image_center' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //             'main_image_top' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //             'main_image_bottom' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //             'main_heading_one' => 'required|string',
    //         ]);
    //         IndustriesPageContent::create($data);
    //         $message = 'Settings created successfully!';
    //     }

    //     return redirect()->back()->with('success', $message);
    // }

    // public function caseStudiesPageContentStore(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'header_image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'header_heading_one' => 'required|string',
    //         'header_description' => 'required|string',
    //         'main_image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'main_heading_one' => 'required|string',
    //         'main_year_of_experience' => 'required|string',
    //         'case_studies_heading_one' => 'required|string',
    //         'case_studies_description' => 'required|string',
    //     ]);


    //     $data = $request->all();
    //     $setting = CaseStudiesPageContent::first();

    //     if ($setting) {

    //         $setting->update($data);
    //         $message = 'Settings updated successfully!';
    //     } else {
    //         CaseStudiesPageContent::create($data);
    //         $message = 'Settings created successfully!';
    //     }

    //     return redirect()->back()->with('success', $message);
    // }

    // public function aboutUsPageContentStore(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'header_image' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'header_heading_one' => 'required|string',
    //         'header_description' => 'required|string',
    //         'values_and_mission_heading_one' => 'required|string',
    //         'values_and_mission_description' => 'required|string',
    //         'story_and_vision_heading_one' => 'required|string',
    //         'story_and_vision_heading_two' => 'required|string',
    //         'story_and_vision_description' => 'required|string',
    //         'story_and_vision_founder_in_description' => 'required|string',
    //         'story_and_vision_certifications_description' => 'required|string',
    //         'story_and_vision_countries_description' => 'required|string',
    //         'story_and_vision_certified_description' => 'required|string',
    //         'story_and_vision_active_learners' => 'required|string',
    //     ]);

    //     $data = $request->all();
    //     $setting = AboutUsPageContent::first();

    //     if ($setting) {

    //         $setting->update($data);
    //         $message = 'Settings updated successfully!';
    //     } else {
    //         AboutUsPageContent::create($data);
    //         $message = 'Settings created successfully!';
    //     }

    //     return redirect()->back()->with('success', $message);
    // }
}
