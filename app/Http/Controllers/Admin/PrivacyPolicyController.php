<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrivacyPolicy;
use Illuminate\Http\Request;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        $privacyPolicy = PrivacyPolicy::first();
        return view('admin.privacy-policy.index',get_defined_vars());

    }

    public function privacyPolicyStore(Request $request)
    {
        $data = $request->all();
        $setting = PrivacyPolicy::first();

        if ($setting) {
            $setting->update($data);
            $message = 'Privacy policy updated successfully!';
        } else {
            $validatedData = $request->validate([
                'privacy_policy_heading_one' => 'required|string',
                'privacy_policy_description_one' => 'required|string',
            ]);

            PrivacyPolicy::create($data);
            $message = 'Privacy policy created successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function termAndConditionStore(Request $request)
    {
        $data = $request->all();
        $setting = PrivacyPolicy::first();

        if ($setting) {
            $setting->update($data);
            $message = 'Term and Condition updated successfully!';
        } else {
            $validatedData = $request->validate([
                'term_and_condition_heading_one' => 'required|string',
                'term_and_condition_description_one' => 'required|string',
            ]);

            PrivacyPolicy::create($data);
            $message = 'Term and Condition created successfully!';
        }

        return redirect()->back()->with('success', $message);
    }
}
