<x-app-layout>
    @section('title', 'Onboarding · Purpose')
    @section('meta_description', 'Set up Yasmin AI: choose your purpose so Yasmin can personalize tone and tools.')

    <style>
        /* lightweight animations */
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
                Welcome to Yasmin
            </h1>

            <p class="mt-2 text-[#6a5649] max-w-xl">
                First-time setup takes less than a minute. Tell Yasmin what you want to use the assistant for.
            </p>
        </div>

        <!-- Progress -->
        <div class="yasmin-animate mt-8">
            <div class="flex items-center justify-between text-xs font-semibold text-[#6a5649]">
                <span>Step 1 of 3</span>
                <span>Purpose</span>
            </div>

            <div class="mt-2 h-2 rounded-full bg-white/60 border border-[#e7cfbe] overflow-hidden">
                <div class="h-full w-1/3 bg-[#2e221b] rounded-full"></div>
            </div>
        </div>

        <!-- Main form panel -->
        <div class="yasmin-animate mt-8 rounded-[28px] border border-[#e7cfbe] bg-white/60 backdrop-blur-md shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('onboarding.purpose.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-[#2c241e]">Choose your main purpose</label>
                    <p class="mt-1 text-sm text-[#6a5649]">This helps Yasmin pick the right tone and tools by default.</p>

                    <select name="purpose"
                            class="mt-3 w-full rounded-2xl border border-[#e7cfbe] bg-white/70 p-4 text-[#2c241e]
                                   focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] transition">
                        <option value="coding">Coding & Development</option>
                        <option value="school">School / Learning</option>
                        <option value="business">Business & Productivity</option>
                        <option value="research">Research</option>
                        <option value="general">General Assistant</option>
                    </select>

                    @error('purpose')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Quick preview cards -->
                <div class="grid sm:grid-cols-3 gap-3">
                    <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-4 hover:bg-white/75 transition">
                        <div class="text-sm font-extrabold">Coding</div>
                        <div class="mt-1 text-xs text-[#6a5649]">Step-by-step fixes, clean examples.</div>
                    </div>
                    <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-4 hover:bg-white/75 transition">
                        <div class="text-sm font-extrabold">School</div>
                        <div class="mt-1 text-xs text-[#6a5649]">Simple explanations, practice questions.</div>
                    </div>
                    <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-4 hover:bg-white/75 transition">
                        <div class="text-sm font-extrabold">Business</div>
                        <div class="mt-1 text-xs text-[#6a5649]">Emails, planning, summaries.</div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                    <a href="{{ route('landing') }}"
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

        <!-- Footer hint -->
        <div class="yasmin-animate mt-6 text-center text-xs text-[#6a5649]">
            Yasmin uses your setup to keep responses consistent. You can change preferences later.
        </div>
    </div>
</x-app-layout>