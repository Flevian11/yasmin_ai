<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Auth\EmailOtpController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::view('/offline', 'offline')->name('offline');

/*
|--------------------------------------------------------------------------
| Email OTP Verification (must be logged in)
|--------------------------------------------------------------------------
| Keep ONLY auth here so the user can reach OTP before emailotp middleware passes.
*/
Route::middleware('auth')->group(function () {
    Route::get('/verify-email-code', [EmailOtpController::class, 'show'])->name('otp.notice');
    Route::post('/verify-email-code', [EmailOtpController::class, 'verify'])->name('otp.verify');
    Route::post('/verify-email-code/resend', [EmailOtpController::class, 'resend'])->name('otp.resend');
});

/*
|--------------------------------------------------------------------------
| App (Protected) - must be logged in, OTP verified, and onboarded
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'emailotp', 'onboarded'])->group(function () {

    // Main app entry
    Route::get('/chat', function () {
        return view('chat.index');
    })->name('chat');

    // Chat send endpoint (makes "Send" actually work)
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');

    Route::post('/chat/new', [ChatController::class, 'create'])->name('chat.new');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::delete('/chat/{conversation}', [ChatController::class, 'destroy'])->name('chat.delete');

    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

    
    // Backward compatibility for anything still using dashboard
    Route::get('/dashboard', function () {
        return redirect()->route('chat');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile / Settings
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Preferences (tone/detail/language) save
    Route::put('/profile/preferences', [ProfileController::class, 'updatePreferences'])
        ->name('profile.preferences.update');
});

/*
|--------------------------------------------------------------------------
| Onboarding (must be logged in + OTP, but NOT yet onboarded)
|--------------------------------------------------------------------------
| Allow onboarding before "onboarded" middleware passes.
*/
Route::middleware(['auth', 'emailotp'])->group(function () {

    Route::get('/onboarding', [OnboardingController::class, 'purpose'])
        ->name('onboarding.purpose');

    Route::post('/onboarding/purpose', [OnboardingController::class, 'storePurpose'])
        ->name('onboarding.purpose.store');

    Route::get('/onboarding/preferences', [OnboardingController::class, 'preferences'])
        ->name('onboarding.preferences');

    Route::post('/onboarding/preferences', [OnboardingController::class, 'storePreferences'])
        ->name('onboarding.preferences.store');

    Route::get('/onboarding/terms', [OnboardingController::class, 'terms'])
        ->name('onboarding.terms');

    Route::post('/onboarding/terms', [OnboardingController::class, 'acceptTerms'])
        ->name('onboarding.terms.accept');
});

require __DIR__ . '/auth.php';