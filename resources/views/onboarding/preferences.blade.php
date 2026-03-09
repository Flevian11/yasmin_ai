<x-app-layout>
    @section('title', 'Onboarding · Preferences')
    @section('meta_description', 'Set up Yasmin AI preferences: tone, detail level, and language.')

    <style>
        @keyframes yasminFadeUp { from { opacity:0; transform: translateY(10px); } to { opacity:1; transform: translateY(0); } }
        .yasmin-animate { animation: yasminFadeUp .35s ease-out both; }
    </style>

    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="yasmin-animate flex flex-col items-center text-center mt-6">
            <div class="h-14 w-14 rounded-3xl border border-white/70 shadow-sm bg-white/70 overflow-hidden">
                <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI" class="h-full w-full object-cover">
            </div>

            <h1 class="mt-4 text-3xl sm:text-4xl font-black tracking-tight text-[#251d17]">
                Preferences
            </h1>

            <p class="mt-2 text-[#6a5649] max-w-xl">
                Choose how Yasmin should respond by default. You can change these later.
            </p>
        </div>

        <!-- Progress -->
        <div class="yasmin-animate mt-8">
            <div class="flex items-center justify-between text-xs font-semibold text-[#6a5649]">
                <span>Step 2 of 3</span>
                <span>Preferences</span>
            </div>

            <div class="mt-2 h-2 rounded-full bg-white/60 border border-[#e7cfbe] overflow-hidden">
                <div class="h-full w-2/3 bg-[#2e221b] rounded-full"></div>
            </div>
        </div>

        <!-- Form -->
        <div class="yasmin-animate mt-8 rounded-[28px] border border-[#e7cfbe] bg-white/60 backdrop-blur-md shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('onboarding.preferences.store') }}" class="space-y-6">
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <!-- Tone -->
                    <div>
                        <label class="block text-sm font-bold text-[#2c241e]">Tone</label>
                        <p class="mt-1 text-sm text-[#6a5649]">How Yasmin should “sound”.</p>

                        <select name="tone"
                                class="mt-3 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 p-4 text-[#2c241e]
                                       focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] transition">
                            <option value="balanced" selected>Balanced</option>
                            <option value="friendly">Friendly</option>
                            <option value="professional">Professional</option>
                        </select>

                        @error('tone')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Detail Level -->
                    <div>
                        <label class="block text-sm font-bold text-[#2c241e]">Detail level</label>
                        <p class="mt-1 text-sm text-[#6a5649]">How deep the answers should go.</p>

                        <select name="detail_level"
                                class="mt-3 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 p-4 text-[#2c241e]
                                       focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] transition">
                            <option value="short">Short</option>
                            <option value="normal" selected>Normal</option>
                            <option value="deep">Deep</option>
                        </select>

                        @error('detail_level')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Language -->
                <div>
                    <label class="block text-sm font-bold text-[#2c241e]">Language</label>
                    <p class="mt-1 text-sm text-[#6a5649]">Pick a default language for replies.</p>

                    <select name="language"
                            class="mt-3 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 p-4 text-[#2c241e]
                                   focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] transition">
                        <option value="en" selected>English</option>
                        <option value="sw">Swahili</option>
                    </select>

                    @error('language')
                    <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Preview strip -->
                <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-4">
                    <div class="text-sm font-extrabold">Preview</div>
                    <div class="mt-2 text-sm text-[#5a4537] leading-relaxed">
                        “I’ll answer in a <span class="font-bold">clear</span> way with your preferred
                        <span class="font-bold">tone</span>, and adjust detail based on your chosen level.”
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                    <a href="{{ route('onboarding.purpose') }}"
                       class="inline-flex items-center justify-center rounded-full px-6 py-3 font-bold
                              bg-white/70 border border-[#e7cfbe] text-[#5a4537]
                              hover:bg-white transition">
                        Back
                    </a>

                    <button
                        class="inline-flex items-center justify-center rounded-full bg-[#2e221b] px-7 py-3 font-bold text-[#fdeee1]
                               hover:opacity-95 focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] transition">
                        Continue
                    </button>
                </div>
            </form>
        </div>

        <div class="yasmin-animate mt-6 text-center text-xs text-[#6a5649]">
            Preferences help Yasmin feel consistent — not random.
        </div>
    </div>
</x-app-layout>