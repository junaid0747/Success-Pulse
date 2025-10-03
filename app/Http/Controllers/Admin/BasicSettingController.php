<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BasicSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class BasicSettingController extends Controller
{
    public function index()
    {
        $setting = BasicSetting::first();
        return view('admin.basic-setting.index', get_defined_vars());
    }

    public function logoStore(Request $request)
    {
        $data = $request->all();
        $setting = BasicSetting::first();

        if ($setting) {

            $setting->update($data);
            $message = 'Basic Settings updated successfully!';
        } else {
            $validatedData = $request->validate([
                'nav_logo' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'footer_logo' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            BasicSetting::create($data);
            $message = 'Basic Settings created successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function footerStore(Request $request)
    {
        $data = $request->all();
        $setting = BasicSetting::first();

        if ($setting) {
            $setting->update($data);
            $message = 'Basic Settings updated successfully!';
        } else {
            $validatedData = $request->validate([
                'location' => 'required|string',
                'contact' => 'required|string',
                'email' => 'required|string',
            ]);

            BasicSetting::create($data);
            $message = 'Basic Settings created successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ]);

    $user = Auth::user();

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Current password is incorrect');
    }

    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with('success', 'Password updated successfully');
}
}
