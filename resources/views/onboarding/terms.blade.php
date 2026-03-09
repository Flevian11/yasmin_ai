<x-app-layout>
    @section('title', 'Onboarding · Terms')
    @section('meta_description', 'Accept Yasmin AI terms to complete onboarding.')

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
                Terms & Consent
            </h1>

            <p class="mt-2 text-[#6a5649] max-w-xl">
                Please accept the terms to finish setup. This keeps Yasmin professional and safe to use.
            </p>
        </div>

        <!-- Progress -->
        <div class="yasmin-animate mt-8">
            <div class="flex items-center justify-between text-xs font-semibold text-[#6a5649]">
                <span>Step 3 of 3</span>
                <span>Terms</span>
            </div>

            <div class="mt-2 h-2 rounded-full bg-white/60 border border-[#e7cfbe] overflow-hidden">
                <div class="h-full w-full bg-[#2e221b] rounded-full"></div>
            </div>
        </div>

        <!-- Terms panel -->
        <div class="yasmin-animate mt-8 rounded-[28px] border border-[#e7cfbe] bg-white/60 backdrop-blur-md shadow-sm p-6 sm:p-8">
            <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-5">
                <div class="flex items-center justify-between gap-3">
                    <div class="text-sm font-extrabold text-[#2c241e]">Yasmin AI Terms</div>
                    <div class="text-xs font-semibold text-[#6a5649]">Version: <span class="font-bold">v1.0</span></div>
                </div>

                <div class="mt-3 text-sm text-[#5a4537] leading-relaxed space-y-3">
                    <p>
                        This is a placeholder terms summary. Later we’ll create a full Terms & Privacy page with proper wording.
                    </p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Use Yasmin responsibly and professionally.</li>
                        <li>Do not misuse the system to harm others.</li>
                        <li>Your onboarding preferences help personalize responses.</li>
                        <li>Offline mode allows viewing saved data; AI replies require internet unless a local model is used.</li>
                    </ul>
                </div>
            </div>

            <form method="POST" action="{{ route('onboarding.terms.accept') }}" class="mt-6 space-y-4">
                @csrf

                <label class="flex items-start gap-3 text-sm text-[#2c241e]">
                    <input type="checkbox" name="accept"
                           class="mt-1 rounded border-[#e7cfbe] focus:ring-[#e7cfbe]">
                    <span>
                        I agree to the <span class="font-bold">Yasmin AI Terms</span> and understand how onboarding and offline mode work.
                    </span>
                </label>

                @error('accept')
                <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                    <a href="{{ route('onboarding.preferences') }}"
                       class="inline-flex items-center justify-center rounded-full px-6 py-3 font-bold
                              bg-white/70 border border-[#e7cfbe] text-[#5a4537]
                              hover:bg-white transition">
                        Back
                    </a>

                    <button
                        class="inline-flex items-center justify-center rounded-full bg-[#2e221b] px-7 py-3 font-bold text-[#fdeee1]
                               hover:opacity-95 focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] transition">
                        Finish setup
                    </button>
                </div>
            </form>
        </div>

        <div class="yasmin-animate mt-6 text-center text-xs text-[#6a5649]">
            After this, Yasmin will open your dashboard and you can start chatting.
        </div>
    </div>
</x-app-layout>