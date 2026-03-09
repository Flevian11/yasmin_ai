<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmailOtpMail;
use App\Models\EmailVerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailOtpController extends Controller
{
    private int $expiryMinutes = 10;
    private int $resendCooldownSeconds = 60;
    private int $maxAttempts = 5;

    public function show(Request $request)
    {
        $user = $request->user();

        if ($user->email_verified_at) {
            return redirect()->route('onboarding.purpose');
        }

        return view('auth.verify-email-code');
    }

    public function verify(Request $request)
    {
        $user = $request->user();

        if ($user->email_verified_at) {
            return redirect()->route('onboarding.purpose');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.digits' => 'Enter the 6-digit code sent to your email.',
        ]);

        $record = EmailVerificationCode::where('user_id', $user->id)->first();

        if (!$record) {
            return back()->withErrors(['code' => 'No verification code found. Please resend a new code.']);
        }

        if (now()->greaterThan($record->expires_at)) {
            return back()->withErrors(['code' => 'This code has expired. Please resend a new code.']);
        }

        if ($record->attempts >= $this->maxAttempts) {
            return back()->withErrors(['code' => 'Too many attempts. Please resend a new code.']);
        }

        $ok = Hash::check($request->code, $record->code_hash);

        if (!$ok) {
            $record->increment('attempts');
            return back()->withErrors(['code' => 'Incorrect code. Please try again.']);
        }

        // Mark verified
        $user->forceFill(['email_verified_at' => now()])->save();

        // Cleanup
        $record->delete();

        return redirect()->route('onboarding.purpose')
            ->with('success', 'Email verified. Welcome to Yasmin AI.');
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if ($user->email_verified_at) {
            return redirect()->route('onboarding.purpose');
        }

        $record = EmailVerificationCode::firstOrNew(['user_id' => $user->id]);

        $lastSent = $record->last_sent_at ? $record->last_sent_at->copy() : null;

        if ($lastSent) {
            $elapsed = $lastSent->diffInSeconds(now()); // <-- correct direction
            if ($elapsed < $this->resendCooldownSeconds) {
                $wait = (int) max(1, $this->resendCooldownSeconds - $elapsed);
                return back()->with('cooldown', $wait);
            }
        }

        $code = (string) random_int(100000, 999999);

        $record->fill([
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($this->expiryMinutes),
            'attempts' => 0,
            'last_sent_at' => now(),
        ])->save();

        Mail::to($user->email)->send(
            new VerifyEmailOtpMail(
                name: $user->name,
                code: $code,
                minutesValid: $this->expiryMinutes
            )
        );

        return back()->with('status', 'A new verification code has been sent to your email.');
    }
}