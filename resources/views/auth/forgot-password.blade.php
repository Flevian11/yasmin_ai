<x-guest-layout>
    @section('title', 'Forgot Password · Yasmin AI')

    <div class="w-full max-w-lg">
        <div class="rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-7">
            <div class="flex items-center gap-3">
                <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI"
                     class="h-12 w-12 rounded-2xl border border-white/70 shadow-sm object-cover">
                <div>
                    <div class="font-extrabold tracking-tight text-[#2c241e]">Reset your password</div>
                    <div class="text-xs text-[#6a5649]">We’ll send a reset link to your email</div>
                </div>
            </div>

            <p class="mt-5 text-sm text-[#5a4537] leading-relaxed">
                Enter the email address you used for Yasmin AI. If it exists, we’ll email you a password reset link.
            </p>

            <x-auth-session-status class="mb-4 mt-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="mt-4 space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-[#5a4537] font-bold" />
                    <x-text-input id="email" class="mt-2 block w-full"
                                  type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <x-primary-button class="w-full justify-center">
                    Send reset link
                </x-primary-button>

                <a href="{{ route('login') }}" class="block text-center text-sm font-bold text-[#2e221b] hover:underline">
                    Back to login
                </a>
            </form>
        </div>
    </div>
</x-guest-layout>