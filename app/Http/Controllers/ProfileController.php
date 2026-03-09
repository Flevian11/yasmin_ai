<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\OnboardingProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's settings page.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $profile = OnboardingProfile::firstOrNew(['user_id' => $user->id]);

        return view('profile.edit', [
            'user' => $user,
            'yasminProfile' => $profile,
        ]);
    }

    /**
     * Update the user's profile information (name/email).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update Yasmin AI preferences (stored in onboarding_profiles).
     */
    public function updatePreferences(Request $request): RedirectResponse
{
    $user = $request->user();

    $validated = $request->validate([
        'purpose' => ['required', 'string', 'max:80'],
        'tone' => ['required', Rule::in(['friendly', 'professional', 'balanced'])],
        'detail_level' => ['required', Rule::in(['short', 'normal', 'deep'])],
        'language' => ['required', Rule::in(['en', 'sw'])],
    ], [
        'purpose.required' => 'Please select what you want to use Yasmin AI for.',
    ]);

    OnboardingProfile::updateOrCreate(
        ['user_id' => $user->id],
        [
            'purpose' => $validated['purpose'],
            'tone' => $validated['tone'],
            'detail_level' => $validated['detail_level'],
            'language' => $validated['language'],
        ]
    );

    return Redirect::route('profile.edit')->with('status', 'yasmin-updated');
}

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}