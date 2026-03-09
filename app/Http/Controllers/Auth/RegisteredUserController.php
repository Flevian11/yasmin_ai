<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmailVerificationCode;
use App\Mail\VerifyEmailOtpMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Send OTP (single active code per user)
        $expiryMinutes = 10;

        // Avoid duplicate sends if a code was just sent (refresh/duplicate submit)
        $existing = EmailVerificationCode::where('user_id', $user->id)->first();
        if ($existing && $existing->last_sent_at && now()->diffInSeconds($existing->last_sent_at) < 15) {
            return redirect()->route('otp.notice');
        }

        $code = (string) random_int(100000, 999999);

        EmailVerificationCode::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes($expiryMinutes),
                'attempts' => 0,
                'last_sent_at' => now(),
            ]
        );

        Mail::to($user->email)->send(new VerifyEmailOtpMail(
            name: $user->name,
            code: $code,
            minutesValid: $expiryMinutes
        ));

        // After registration, force OTP verification before onboarding
        return redirect()->route('otp.notice');
    }
}