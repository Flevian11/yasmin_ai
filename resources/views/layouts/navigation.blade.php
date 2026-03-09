@php
    use App\Models\OnboardingProfile;

    $user = Auth::user();
    $hasOnboarded = $user
        ? OnboardingProfile::where('user_id', $user->id)->exists()
        : false;
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-[#e7cfbe] bg-white/55 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left: Brand + Links -->
            <div class="flex items-center gap-8">
                <!-- Brand -->
                <a href="{{ $hasOnboarded ? route('chat') : route('onboarding.purpose') }}" class="flex items-center gap-3">
                    <img src="{{ asset('brand/yasmin-icon.png') }}"
                         alt="Yasmin AI"
                         class="h-10 w-10 rounded-2xl border border-white/70 shadow-sm object-cover">
                    <div class="leading-tight hidden sm:block">
                        <div class="font-extrabold tracking-tight text-[#2c241e]">Yasmin AI</div>
                        <div class="text-xs text-[#6a5649]">by YaliTech</div>
                    </div>
                </a>

                <!-- Desktop links -->
                <div class="hidden sm:flex items-center gap-2">
                    {{-- Main app entry: Chat --}}
                    <a href="{{ route('chat') }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold transition
                              {{ request()->routeIs('dashboard') ? 'bg-[#2e221b] text-[#fdeee1] shadow-sm' : 'text-[#5a4537] hover:bg-white/70 border border-transparent hover:border-[#e7cfbe]' }}">
                        Chat
                    </a>

                    {{-- Only show onboarding if not completed --}}
                    @if(!$hasOnboarded)
                        <a href="{{ route('onboarding.purpose') }}"
                           class="px-4 py-2 rounded-full text-sm font-semibold transition
                                  {{ request()->routeIs('onboarding.*') ? 'bg-[#2e221b] text-[#fdeee1] shadow-sm' : 'text-[#5a4537] hover:bg-white/70 border border-transparent hover:border-[#e7cfbe]' }}">
                            Setup
                        </a>
                    @endif

                    {{-- Future pages (create these routes later) --}}
                    <a href="{{ route('profile.edit') }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold transition
                              {{ request()->routeIs('profile.*') ? 'bg-[#2e221b] text-[#fdeee1] shadow-sm' : 'text-[#5a4537] hover:bg-white/70 border border-transparent hover:border-[#e7cfbe]' }}">
                        Settings
                    </a>
                </div>
            </div>

            <!-- Right: User Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-4 py-2 rounded-full
                                       bg-white/70 border border-[#e7cfbe]
                                       text-sm font-semibold text-[#5a4537]
                                       hover:bg-white transition">
                            <span class="max-w-[180px] truncate">{{ $user->name }}</span>

                            <svg class="h-4 w-4 text-[#6a5649]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3">
                            <div class="text-sm font-extrabold text-[#2c241e] truncate">{{ $user->name }}</div>
                            <div class="text-xs text-[#6a5649] truncate">{{ $user->email }}</div>
                        </div>

                        <div class="border-t border-[#e7cfbe]"></div>

                        {{-- Core --}}
                        <x-dropdown-link :href="route('chat')">
                            Chat
                        </x-dropdown-link>

                        @if(!$hasOnboarded)
                            <x-dropdown-link :href="route('onboarding.purpose')">
                                Setup
                            </x-dropdown-link>
                        @endif

                        {{-- Settings + future --}}
                        <x-dropdown-link :href="route('profile.edit')">
                            Settings
                        </x-dropdown-link>

                        {{-- Placeholders for later routes (we’ll create these) --}}
                        {{-- <x-dropdown-link :href="route('memories.index')">Memories</x-dropdown-link> --}}
                        {{-- <x-dropdown-link :href="route('chats.index')">Saved chats</x-dropdown-link> --}}

                        <div class="border-t border-[#e7cfbe]"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-xl
                               text-[#6a5649] hover:text-[#2c241e]
                               hover:bg-white/70 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[#e7cfbe] bg-white/55">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-2">
            <a href="{{ route('chat') }}"
               class="px-4 py-2 rounded-2xl text-sm font-semibold transition
                      {{ request()->routeIs('dashboard') ? 'bg-[#2e221b] text-[#fdeee1]' : 'text-[#5a4537] hover:bg-white/70' }}">
                Chat
            </a>

            @if(!$hasOnboarded)
                <a href="{{ route('onboarding.purpose') }}"
                   class="px-4 py-2 rounded-2xl text-sm font-semibold transition
                          {{ request()->routeIs('onboarding.*') ? 'bg-[#2e221b] text-[#fdeee1]' : 'text-[#5a4537] hover:bg-white/70' }}">
                    Setup
                </a>
            @endif

            <a href="{{ route('profile.edit') }}"
               class="px-4 py-2 rounded-2xl text-sm font-semibold transition
                      {{ request()->routeIs('profile.*') ? 'bg-[#2e221b] text-[#fdeee1]' : 'text-[#5a4537] hover:bg-white/70' }}">
                Settings
            </a>

            <div class="mt-2 pt-3 border-t border-[#e7cfbe] text-sm text-[#6a5649]">
                <div class="font-semibold text-[#2c241e]">{{ $user->name }}</div>
                <div class="text-xs">{{ $user->email }}</div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-4 py-2 rounded-2xl text-sm font-semibold text-[#5a4537] hover:bg-white/70">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>