<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendOtpMail;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // Generate OTP
        $otp = rand(100000, 999999); // Or use Str::random(6) for alphanumeric

        // Store OTP
        Otp::create([
            'user_id' => $user->id,
            'otp' => $otp,
            'expire_at' => now()->addMinutes(10),
        ]);

        // Send OTP email
        Mail::to($user->email)->send(new SendOtpMail($otp));

        Auth::login($user);

        // Redirect to OTP verification page
        return redirect()->route('otp.verify.form');
    }

    public function showVerifyForm()
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required']);

        $otpRecord = Otp::where('user_id', auth()->id())
            ->where('otp', $request->otp)
            ->where('expire_at', '>=', now())
            ->latest()
            ->first();

        if ($otpRecord) {
            // Optional: mark user email as verified
            $user = auth()->user();
            $user->email_verified_at = now();
            $user->save();

            return redirect()->route('user.dashboard')->with('success', 'Email verified successfully!');
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
    }
}
