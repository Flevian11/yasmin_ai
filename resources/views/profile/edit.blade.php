<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-[#251d17]">
                    Settings
                </h2>
                <p class="mt-1 text-sm text-[#6a5649]">
                    Account, security, and Yasmin AI preferences.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center justify-center rounded-full border border-[#e7cfbe] bg-white/70 px-4 py-2
                      text-sm font-bold text-[#5a4537] hover:bg-white transition">
                Back to Chat
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Status banners --}}
        @if (session('status') === 'profile-updated')
            <div class="rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-sm font-semibold text-[#2e221b]">
                Account details updated successfully.
            </div>
        @endif

        @if (session('status') === 'yasmin-updated')
            <div class="rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-sm font-semibold text-[#2e221b]">
                Yasmin preferences updated successfully.
            </div>
        @endif

        {{-- Yasmin Preferences --}}
        <section class="rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-6 sm:p-8">
            <div class="max-w-2xl">
                <h3 class="text-lg font-extrabold text-[#2c241e]">Yasmin Preferences</h3>
                <p class="mt-1 text-sm text-[#6a5649]">
                    These settings personalize how Yasmin responds and what it focuses on.
                </p>
            </div>

            <form method="POST" action="{{ route('profile.preferences.update') }}" class="mt-6 max-w-2xl space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="purpose" value="Primary purpose" class="text-[#5a4537] font-bold" />
                    <select id="purpose" name="purpose"
                            class="mt-2 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-[#2c241e]
                                   focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] focus:border-[#e7cfbe] transition">
                        @php
                            $purposeValue = old('purpose', $yasminProfile->purpose ?? '');
                        @endphp
                        <option value="" disabled {{ $purposeValue === '' ? 'selected' : '' }}>Select one…</option>
                        <option value="Coding & Development" {{ $purposeValue === 'Coding & Development' ? 'selected' : '' }}>Coding & Development</option>
                        <option value="School / Teaching" {{ $purposeValue === 'School / Teaching' ? 'selected' : '' }}>School / Teaching</option>
                        <option value="Business & Admin" {{ $purposeValue === 'Business & Admin' ? 'selected' : '' }}>Business & Admin</option>
                        <option value="Research & Writing" {{ $purposeValue === 'Research & Writing' ? 'selected' : '' }}>Research & Writing</option>
                        <option value="Personal Productivity" {{ $purposeValue === 'Personal Productivity' ? 'selected' : '' }}>Personal Productivity</option>
                    </select>
                    <x-input-error :messages="$errors->get('purpose')" class="mt-2" />
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="tone" value="Tone" class="text-[#5a4537] font-bold" />
                        @php($toneValue = old('tone', $yasminProfile->tone ?? 'balanced'))
                        <select id="tone" name="tone"
                                class="mt-2 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-[#2c241e]
                                    focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] focus:border-[#e7cfbe] transition">
                            <option value="professional" {{ $toneValue === 'professional' ? 'selected' : '' }}>Professional</option>
                            <option value="friendly" {{ $toneValue === 'friendly' ? 'selected' : '' }}>Friendly</option>
                            <option value="balanced" {{ $toneValue === 'balanced' ? 'selected' : '' }}>Balanced</option>
                        </select>
                        <x-input-error :messages="$errors->get('tone')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="detail_level" value="Detail level" class="text-[#5a4537] font-bold" />
                        @php($detailValue = old('detail_level', $yasminProfile->detail_level ?? 'normal'))
                        <select id="detail_level" name="detail_level"
                                class="mt-2 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-[#2c241e]
                                    focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] focus:border-[#e7cfbe] transition">
                            <option value="short" {{ $detailValue === 'short' ? 'selected' : '' }}>Short</option>
                            <option value="normal" {{ $detailValue === 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="deep" {{ $detailValue === 'deep' ? 'selected' : '' }}>Deep</option>
                        </select>
                        <x-input-error :messages="$errors->get('detail_level')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="language" value="Language" class="text-[#5a4537] font-bold" />
                        @php($langValue = old('language', $yasminProfile->language ?? 'en'))
                        <select id="language" name="language"
                                class="mt-2 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-[#2c241e]
                                       focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] focus:border-[#e7cfbe] transition">
                            <option value="en" {{ $langValue === 'en' ? 'selected' : '' }}>English</option>
                            <option value="sw" {{ $langValue === 'sw' ? 'selected' : '' }}>Kiswahili</option>
                        </select>
                        <x-input-error :messages="$errors->get('language')" class="mt-2" />
                    </div>
                </div>

                <div class="pt-2">
                    <x-primary-button class="justify-center">
                        Save preferences
                    </x-primary-button>
                </div>
            </form>
        </section>

        {{-- Account --}}
        <section class="rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-6 sm:p-8">
            <div class="max-w-2xl">
                <h3 class="text-lg font-extrabold text-[#2c241e]">Account</h3>
                <p class="mt-1 text-sm text-[#6a5649]">
                    Update your name and email address.
                </p>
            </div>

            <div class="mt-6 max-w-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </section>

        {{-- Security --}}
        <section class="rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-6 sm:p-8">
            <div class="max-w-2xl">
                <h3 class="text-lg font-extrabold text-[#2c241e]">Security</h3>
                <p class="mt-1 text-sm text-[#6a5649]">
                    Change your password.
                </p>
            </div>

            <div class="mt-6 max-w-2xl">
                @include('profile.partials.update-password-form')
            </div>
        </section>

        {{-- Danger --}}
        <section class="rounded-[28px] border border-[#f1c6c6] bg-white/65 backdrop-blur-md shadow-sm p-6 sm:p-8">
            <div class="max-w-2xl">
                <h3 class="text-lg font-extrabold text-[#7a1f1f]">Danger Zone</h3>
                <p class="mt-1 text-sm text-[#6a5649]">
                    Delete your account permanently.
                </p>
            </div>

            <div class="mt-6 max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>
        </section>

    </div>
</x-app-layout>