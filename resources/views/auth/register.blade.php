<x-guest-layout>
    @section('title', 'Register · Yasmin AI')
    @section('meta_description', 'Create your Yasmin AI account to unlock onboarding and personalized assistance.')

    <x-auth-shell
        title="Create your account"
        subtitle="Start with a quick setup so Yasmin can respond in your preferred tone and detail level."
    >
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Name')" class="text-[#5a4537] font-bold" />
                <x-text-input id="name" class="mt-2 block w-full"
                              type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-[#5a4537] font-bold" />
                <x-text-input id="email" class="mt-2 block w-full"
                              type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-[#5a4537] font-bold" />
                <x-text-input id="password" class="mt-2 block w-full"
                              type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-[#5a4537] font-bold" />
                <x-text-input id="password_confirmation" class="mt-2 block w-full"
                              type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full justify-center">
                    {{ __('Create account') }}
                </x-primary-button>
            </div>

            <p class="text-sm text-[#6a5649] text-center">
                Already have an account?
                <a href="{{ route('login') }}" class="font-bold text-[#2e221b] hover:underline">Sign in</a>
            </p>
        </form>
    </x-auth-shell>
</x-guest-layout>