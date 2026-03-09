@props([
    'title' => 'Welcome',
    'subtitle' => 'Secure access to Yasmin AI',
])

<div class="w-full max-w-5xl">
    <div class="grid lg:grid-cols-2 gap-6 items-stretch">
        {{-- Left: Brand + features --}}
        <div class="rounded-[28px] border border-[#e7cfbe] bg-white/55 backdrop-blur-md shadow-sm p-7 sm:p-9">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI"
                     class="h-12 w-12 rounded-2xl border border-white/70 shadow-sm object-cover">
                <div class="leading-tight">
                    <div class="font-extrabold tracking-tight text-[#2c241e]">Yasmin AI</div>
                    <div class="text-xs text-[#6a5649]">private · tool-powered · offline-ready</div>
                </div>
            </a>

            <h1 class="mt-7 text-3xl sm:text-4xl font-black tracking-tight text-[#251d17]">{{ $title }}</h1>
            <p class="mt-2 text-[#6a5649] max-w-prose">{{ $subtitle }}</p>

            <div class="mt-6 grid gap-3">
                <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-4">
                    <div class="text-sm font-extrabold">Personalized onboarding</div>
                    <div class="mt-1 text-xs text-[#6a5649]">Purpose, tone, detail level and language saved to your profile.</div>
                </div>

                <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-4">
                    <div class="text-sm font-extrabold">Professional & secure</div>
                    <div class="mt-1 text-xs text-[#6a5649]">Verified access, clean sessions, and privacy-first settings.</div>
                </div>

                <div class="rounded-2xl border border-[#e7cfbe] bg-white/55 p-4">
                    <div class="text-sm font-extrabold">PWA support</div>
                    <div class="mt-1 text-xs text-[#6a5649]">Install the app and view saved chats offline (coming next).</div>
                </div>
            </div>

            <div class="mt-7 text-xs text-[#6a5649]">
                By continuing, you agree to use Yasmin responsibly and professionally.
            </div>
        </div>

        {{-- Right: Form slot --}}
        <div class="rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-7 sm:p-9">
            {{ $slot }}
        </div>
    </div>
</div>