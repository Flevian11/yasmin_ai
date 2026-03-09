<x-guest-layout>
    @section('title', 'Verify Email · Yasmin AI')
    @section('meta_description', 'Enter the 6-digit verification code to access Yasmin AI.')

    <div class="w-full max-w-lg">
        <div class="rounded-[28px] border border-[#e7cfbe] bg-white/65 backdrop-blur-md shadow-sm p-7">
            <div class="flex items-center gap-3">
                <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI"
                     class="h-12 w-12 rounded-2xl border border-white/70 shadow-sm object-cover">
                <div>
                    <div class="font-extrabold tracking-tight text-[#2c241e]">Verify your email</div>
                    <div class="text-xs text-[#6a5649]">Enter the code we sent to your inbox</div>
                </div>
            </div>

            @if (session('status'))
                <div class="mt-4 rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-sm font-semibold text-[#2e221b]">
                    {{ session('status') }}
                </div>
            @endif

            <form class="mt-6 space-y-4" method="POST" action="{{ route('otp.verify') }}">
                @csrf

                <div>
                    <x-input-label for="code" value="Verification code" class="text-[#5a4537] font-bold" />
                    <x-text-input id="code" name="code" type="text" inputmode="numeric"
                                  autocomplete="one-time-code" maxlength="6"
                                  class="mt-2 block w-full text-center tracking-[0.35em] text-lg font-black"
                                  placeholder="••••••" required />
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>

                <x-primary-button class="w-full justify-center">
                    Verify and continue
                </x-primary-button>
            </form>

            @php($cooldown = (int) session('cooldown', 0))

            <form class="mt-4" method="POST" action="{{ route('otp.resend') }}">
                @csrf
                <button
                    id="resendBtn"
                    {{ $cooldown > 0 ? 'disabled' : '' }}
                    data-cooldown="{{ $cooldown }}"
                    class="w-full rounded-full border border-[#e7cfbe] bg-white/70 px-5 py-2.5 text-sm font-bold
                        text-[#5a4537] hover:bg-white transition
                        disabled:opacity-60 disabled:cursor-not-allowed">
                    <span id="resendText">
                        {{ $cooldown > 0 ? "Resend available in {$cooldown}s" : 'Resend code' }}
                    </span>
                </button>
            </form>

            @if ($cooldown > 0)
                <div class="mt-3 text-xs text-[#6a5649]">
                    You can request another code shortly. Please avoid repeated requests.
                </div>
            @endif

            <script>
            (() => {
                const btn = document.getElementById('resendBtn');
                const text = document.getElementById('resendText');
                if (!btn || !text) return;

                let remaining = parseInt(btn.dataset.cooldown || '0', 10);
                if (!Number.isFinite(remaining) || remaining <= 0) return;

                const tick = () => {
                    remaining -= 1;

                    if (remaining <= 0) {
                        btn.disabled = false;
                        text.textContent = 'Resend code';
                        btn.dataset.cooldown = '0';
                        return;
                    }

                    text.textContent = `Resend available in ${remaining}s`;
                    setTimeout(tick, 1000);
                };

                setTimeout(tick, 1000);
            })();
            </script>

            <p class="mt-5 text-xs text-[#6a5649]">
                Tip: Check spam/junk folder if you don’t see the email within a minute.
            </p>
        </div>
    </div>
</x-guest-layout>