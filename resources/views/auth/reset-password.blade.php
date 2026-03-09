<x-guest-layout>
    @section('title', 'Set New Password · Yasmin AI')

    <div class="w-full max-w-lg">
        <div class="rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-7">
            <div class="flex items-center gap-3">
                <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI"
                     class="h-12 w-12 rounded-2xl border border-white/70 shadow-sm object-cover">
                <div>
                    <div class="font-extrabold tracking-tight text-[#2c241e]">Create a new password</div>
                    <div class="text-xs text-[#6a5649]">Choose something strong and memorable</div>
                </div>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-[#5a4537] font-bold" />
                    <x-text-input id="email" class="mt-2 block w-full"
                                  type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('New Password')" class="text-[#5a4537] font-bold" />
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

                <x-primary-button class="w-full justify-center">
                    Update password
                </x-primary-button>
            </form>
        </div>
    </div>
</x-guest-layout>