<x-app-layout>
    <div class="w-full max-w-md rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-7">
        <div class="flex items-center gap-3">
            <img src="{{ asset('brand/yasmin-icon.png') }}" class="h-12 w-12 rounded-2xl object-cover border border-white/70" alt="">
            <div>
                <div class="font-extrabold">You’re offline</div>
                <div class="text-sm text-[#6a5649]">Yasmin will open saved chats and cached pages.</div>
            </div>
        </div>

        <div class="mt-5 text-sm text-[#5a4537] leading-relaxed">
            When you’re back online, you can continue chatting normally.
        </div>

        <div class="mt-6">
            <a href="{{ route('landing') }}"
               class="inline-flex items-center justify-center rounded-full bg-[#2e221b] px-5 py-2.5 text-sm font-bold text-[#fdeee1]">
                Go to Home
            </a>
        </div>
    </div>
</x-app-layout>