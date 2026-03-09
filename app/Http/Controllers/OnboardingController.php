<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OnboardingProfile;
use App\Models\TermsAcceptance;

class OnboardingController extends Controller
{
    // STEP 1
    public function purpose(Request $request)
    {
        // If already onboarded skip onboarding
        if (OnboardingProfile::where('user_id', $request->user()->id)->exists()) {
            return redirect()->route('chat');
        }

        return view('onboarding.purpose');
    }

    public function storePurpose(Request $request)
    {
        $validated = $request->validate([
            'purpose' => ['required','string','max:80'],
        ]);

        session(['onboarding.purpose' => $validated['purpose']]);

        return redirect()->route('onboarding.preferences');
    }

    // STEP 2
    public function preferences()
    {
        if (!session()->has('onboarding.purpose')) {
            return redirect()->route('onboarding.purpose');
        }

        return view('onboarding.preferences');
    }

    public function storePreferences(Request $request)
    {
        $validated = $request->validate([
            'tone' => ['required','string','max:40'],
            'detail_level' => ['required','string','max:40'],
            'language' => ['required','string','max:10'],
        ]);

        session(['onboarding.preferences' => $validated]);

        return redirect()->route('onboarding.terms');
    }

    // STEP 3
    public function terms()
    {
        if (!session()->has('onboarding.purpose') || !session()->has('onboarding.preferences')) {
            return redirect()->route('onboarding.purpose');
        }

        return view('onboarding.terms');
    }

    public function acceptTerms(Request $request)
    {
        $request->validate([
            'accept' => ['accepted']
        ], [
            'accept.accepted' => 'Please tick the box to accept the terms so you can finish setup.'
        ]);

        $user = $request->user();

        $purpose = session('onboarding.purpose');
        $prefs = session('onboarding.preferences');

        // Save onboarding profile
        OnboardingProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'purpose' => $purpose,
                'tone' => $prefs['tone'],
                'detail_level' => $prefs['detail_level'],
                'language' => $prefs['language'],
                'meta' => [
                    'completed_at' => now(),
                    'source' => 'web_onboarding'
                ]
            ]
        );

        // Save terms acceptance
        TermsAcceptance::create([
            'user_id' => $user->id,
            'terms_version' => '1.0',
            'accepted_at' => now(),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(),0,255),
        ]);

        // Clear onboarding session
        session()->forget('onboarding');

        return redirect()->route('chat')
            ->with('success','Welcome to Yasmin AI. Setup complete.');
    }
}