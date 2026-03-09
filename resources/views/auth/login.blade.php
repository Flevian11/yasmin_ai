<x-guest-layout>
    @section('title', 'Login · Yasmin AI')
    @section('meta_description', 'Login to Yasmin AI securely and continue your personalized assistant experience.')

    <x-auth-shell
        title="Welcome back"
        subtitle="Sign in to continue with your Yasmin AI profile, preferences and saved experience."
    >
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-[#5a4537] font-bold" />
                <x-text-input id="email" class="mt-2 block w-full"
                              type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-[#5a4537] font-bold" />
                <x-text-input id="password" class="mt-2 block w-full"
                              type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between gap-3">
                <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-[#6a5649]">
                    <input id="remember_me" type="checkbox"
                           class="rounded border-[#e7cfbe] text-[#2e221b] focus:ring-[#e7cfbe]"
                           name="remember">
                    <span>{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-semibold text-[#7d5f4b] hover:underline"
                       href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full justify-center">
                    {{ __('Sign in') }}
                </x-primary-button>
            </div>

            <p class="text-sm text-[#6a5649] text-center">
                Don’t have an account?
                <a href="{{ route('register') }}" class="font-bold text-[#2e221b] hover:underline">Create one</a>
            </p>
        </form>
    </x-auth-shell>
</x-guest-layout>