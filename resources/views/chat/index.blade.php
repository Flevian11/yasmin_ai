<x-app-layout>
    @section('title', 'Chat · Yasmin AI')
    @section('meta_description', 'Chat with Yasmin AI — private, preference-aware assistant with offline-ready experience.')

    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-[#251d17]">Chat</h2>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" id="yasminMobileChatsBtn"
                        class="sm:hidden inline-flex items-center justify-center rounded-full border border-[#e7cfbe] bg-white/70 px-4 py-2
                               text-sm font-bold text-[#5a4537] hover:bg-white transition">
                    Chats
                </button>

                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center justify-center rounded-full border border-[#e7cfbe] bg-white/70 px-4 py-2
                          text-sm font-bold text-[#5a4537] hover:bg-white transition">
                    Settings
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $now = \Illuminate\Support\Carbon::now();
        $conversations = $conversations ?? collect();
        $activeConversation = $activeConversation ?? null;
        $messages = $messages ?? collect();

        $today = $conversations->filter(fn($c) => optional($c->last_message_at)->isSameDay($now) || (!$c->last_message_at && $c->created_at->isSameDay($now)));
        $yesterday = $conversations->filter(fn($c) => optional($c->last_message_at)->isSameDay($now->copy()->subDay()));
        $last7 = $conversations->filter(fn($c) => optional($c->last_message_at) && $c->last_message_at->lt($now->copy()->subDay()) && $c->last_message_at->gte($now->copy()->subDays(7)));
        $lastMonth = $conversations->filter(fn($c) => optional($c->last_message_at) && $c->last_message_at->lt($now->copy()->subDays(7)) && $c->last_message_at->gte($now->copy()->subMonth()));

        $archive = $conversations->filter(fn($c) => optional($c->last_message_at) && $c->last_message_at->lt($now->copy()->subMonth()))
                                 ->groupBy(fn($c) => $c->last_message_at->format('F Y'));
    @endphp

    <div class="grid lg:grid-cols-[340px_1fr] gap-6">

        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:flex flex-col rounded-[28px] border border-[#e7cfbe] bg-white/55 backdrop-blur-md shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#e7cfbe]">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="font-extrabold text-[#2c241e]">Saved chats</div>
                        <div class="text-xs text-[#6a5649]">Organized automatically</div>
                    </div>

                    <button type="button" id="yasminNewChatDesktop"
                            class="rounded-full bg-[#2e221b] text-[#fdeee1] px-4 py-2 text-xs font-extrabold hover:opacity-95 transition">
                        New
                    </button>
                </div>

                <div class="mt-4">
                    <input id="yasminChatSearchDesktop" type="text" placeholder="Search chats…"
                           class="w-full rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-sm
                                  text-[#2c241e] placeholder:text-[#9b8373]
                                  focus:outline-none focus:ring-0 focus:border-[#e7cfbe] transition">
                </div>
            </div>

            <div id="yasminChatListDesktop" class="p-3 overflow-y-auto" style="max-height: calc(80vh - 120px);">
                @php
                    $renderGroup = function($label, $items) use ($activeConversation, $now) {
                        if (!$items || $items->count() === 0) return '';
                        $html = '<div class="mb-4">';
                        $html .= '<div class="px-2 pb-2 text-[11px] font-extrabold tracking-wide uppercase text-[#6a5649]">'.e($label).'</div>';
                        $html .= '<div class="space-y-2">';
                        foreach ($items as $c) {
                            $isActive = $activeConversation && $activeConversation->id === $c->id;
                            $title = $c->title ?: 'New chat';
                            $subtitle = $c->subtitle ?: 'Start a conversation with Yasmin';
                            $time = $c->last_message_at
                                ? ($c->last_message_at->isSameDay($now) ? $c->last_message_at->format('H:i') : $c->last_message_at->format('d M'))
                                : ($c->created_at->isSameDay($now) ? $c->created_at->format('H:i') : $c->created_at->format('d M'));

                            $html .= '<div class="yasmin-chat-row group flex items-start gap-2 rounded-2xl transition p-3 '
                                .($isActive ? 'border border-[#e7cfbe] bg-white/75' : 'border border-transparent hover:border-[#e7cfbe] hover:bg-white/70')
                                .'" data-chat-id="'.e($c->id).'"
                                   data-chat-hay="'.e(strtolower($title.' '.$subtitle)).'">';

                            $html .= '<a href="'.e(route('chat')).'?c='.e($c->id).'" class="flex-1 text-left">';
                            $html .= '<div class="flex items-center justify-between gap-2">';
                            $html .= '<div class="text-sm font-extrabold text-[#2c241e] truncate">'.e($title).'</div>';
                            $html .= '<div class="text-[11px] font-bold text-[#6a5649] whitespace-nowrap">'.e($time).'</div>';
                            $html .= '</div>';
                            $html .= '<div class="mt-1 text-xs text-[#6a5649] truncate">'.e($subtitle).'</div>';
                            $html .= '</a>';

                            $html .= '<button type="button"
                                        class="hidden group-hover:flex items-center justify-center h-9 w-9 rounded-xl
                                               border border-[#e7cfbe] bg-white/80 text-[#6a5649]
                                               hover:text-[#2c241e] hover:bg-white transition"
                                        data-delete-chat="'.e($c->id).'"
                                        title="Delete this conversation">';
                            $html .= '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6V4h8v2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l1 16h10l1-16"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v6"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 11v6"/>
                                      </svg>';
                            $html .= '</button>';

                            $html .= '</div>';
                        }
                        $html .= '</div></div>';
                        return $html;
                    };
                @endphp

                {!! $renderGroup('Today', $today) !!}
                {!! $renderGroup('Yesterday', $yesterday) !!}
                {!! $renderGroup('Last 7 days', $last7) !!}
                {!! $renderGroup('Last month', $lastMonth) !!}

                @if($archive->count())
                    <div class="mt-6">
                        <div class="px-2 pb-2 text-[11px] font-extrabold tracking-wide uppercase text-[#6a5649]">
                            Archive
                        </div>
                        <div class="space-y-4">
                            @foreach($archive as $month => $items)
                                <div>
                                    <div class="px-2 pb-2 text-[11px] font-extrabold tracking-wide uppercase text-[#8a7364]">
                                        {{ $month }}
                                    </div>
                                    <div class="space-y-2">
                                        @foreach($items as $c)
                                            @php
                                                $isActive = $activeConversation && $activeConversation->id === $c->id;
                                                $title = $c->title ?: 'New chat';
                                                $subtitle = $c->subtitle ?: 'Start a conversation with Yasmin';
                                                $time = $c->last_message_at ? $c->last_message_at->format('d M') : $c->created_at->format('d M');
                                            @endphp
                                            <div class="yasmin-chat-row group flex items-start gap-2 rounded-2xl transition p-3
                                                {{ $isActive ? 'border border-[#e7cfbe] bg-white/75' : 'border border-transparent hover:border-[#e7cfbe] hover:bg-white/70' }}"
                                                data-chat-id="{{ $c->id }}"
                                                data-chat-hay="{{ strtolower($title.' '.$subtitle) }}">
                                                <a href="{{ route('chat') }}?c={{ $c->id }}" class="flex-1 text-left">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <div class="text-sm font-extrabold text-[#2c241e] truncate">{{ $title }}</div>
                                                        <div class="text-[11px] font-bold text-[#6a5649] whitespace-nowrap">{{ $time }}</div>
                                                    </div>
                                                    <div class="mt-1 text-xs text-[#6a5649] truncate">{{ $subtitle }}</div>
                                                </a>
                                                <button type="button"
                                                        class="hidden group-hover:flex items-center justify-center h-9 w-9 rounded-xl
                                                               border border-[#e7cfbe] bg-white/80 text-[#6a5649]
                                                               hover:text-[#2c241e] hover:bg-white transition"
                                                        data-delete-chat="{{ $c->id }}"
                                                        title="Delete this conversation">
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6V4h8v2"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l1 16h10l1-16"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v6"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 11v6"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($conversations->count() === 0)
                    <div class="p-6 text-sm text-[#6a5649]">
                        No chats yet. Send a message and Yasmin will save it automatically.
                    </div>
                @endif
            </div>
        </aside>

        {{-- Main chat --}}
        <section class="rounded-[28px] border border-[#e7cfbe] bg-white/55 backdrop-blur-md shadow-sm overflow-hidden flex flex-col
                        h-[calc(100vh-180px)] min-h-[72vh]">

            {{-- Header --}}
            <div class="p-5 border-b border-[#e7cfbe] flex items-center gap-3">
                <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI"
                     class="h-10 w-10 rounded-2xl border border-white/70 shadow-sm object-cover">
                <div class="leading-tight">
                    <div class="font-extrabold text-[#2c241e]">
                        {{ $activeConversation ? ($activeConversation->title ?: 'New chat') : 'Yasmin AI' }}
                    </div>
                    <div class="text-xs text-[#6a5649]" id="yasminSubtitle">
                        {{ $activeConversation ? ($activeConversation->subtitle ?: 'Conversation with Yasmin') : 'Ask anything. Your chats are saved automatically.' }}
                    </div>
                </div>
            </div>

            {{-- Body --}}
            <div id="yasminChatBody" class="flex-1 min-h-0 p-5 overflow-y-auto overscroll-contain space-y-4">
                @if(!$activeConversation)
                    <div class="h-full flex flex-col items-center justify-center text-center px-6">
                        <img src="{{ asset('brand/yasmin-icon.png') }}" class="h-14 w-14 rounded-3xl border border-white/70 shadow-sm object-cover" alt="Yasmin">
                        <h3 class="mt-4 text-2xl sm:text-3xl font-black tracking-tight text-[#2c241e]">
                            Welcome, {{ Auth::user()->name }}
                        </h3>
                        <p class="mt-2 text-sm text-[#6a5649] max-w-xl">
                            Ask anything. Yasmin remembers your preferences and keeps your chats organized automatically.
                        </p>
                        <div class="mt-6 text-xs text-[#8a7364]">
                            Tip: Use <span class="font-extrabold text-[#2c241e]">DeepThink</span> for deeper reasoning, or <span class="font-extrabold text-[#2c241e]">Search</span> for web-backed answers.
                        </div>
                    </div>
                @else
                    @foreach($messages as $m)
                        @if($m->role === 'user')
                            <div class="flex items-start justify-end gap-3">
                                <div class="max-w-[85%] rounded-2xl bg-[#2e221b] text-[#fdeee1] px-3 py-2 shadow-sm">
                                    <div class="text-xs font-medium opacity-80">You</div>
                                    @if($m->content)
                                        <div class="mt-0.5 text-sm leading-relaxed whitespace-pre-wrap">{{ $m->content }}</div>
                                    @endif
                                    @if(!empty($m->attachments))
                                        <div class="mt-2 text-[11px] opacity-90 space-y-1">
                                            @foreach($m->attachments as $a)
                                                <div class="truncate">📎 {{ $a['name'] ?? 'file' }}</div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="flex items-start gap-3">
                                <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin"
                                     class="h-9 w-9 rounded-2xl border border-white/70 shadow-sm object-cover mt-1">
                                <div class="max-w-[85%] rounded-2xl border border-[#e7cfbe] bg-white/75 px-4 py-3">
                                    <div class="text-xs font-extrabold text-[#2c241e]">Yasmin</div>
                                    <div class="mt-1 text-sm text-[#5a4537] leading-relaxed whitespace-pre-wrap">{{ $m->content }}</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            {{-- Composer --}}
            <div class="p-4 border-t border-[#e7cfbe] bg-white/40 sticky bottom-0">
                <form id="yasminComposerForm" class="space-y-3">
                    @csrf

                    <div id="yasminFilePreview"
                         class="hidden rounded-2xl border border-[#e7cfbe] bg-white/70 p-3 text-xs text-[#5a4537]"></div>

                    <div class="rounded-[26px] border border-[#e7cfbe] bg-white/80 shadow-sm overflow-hidden">
                        <div class="p-3 sm:p-4">
                            <textarea id="yasminMessage" rows="1"
                                      placeholder="Message Yasmin…"
                                      class="w-full resize-none bg-transparent text-sm sm:text-base text-[#2c241e] placeholder:text-[#b09b8d]
                                             outline-none ring-0 focus:outline-none focus:ring-0 focus:border-transparent"
                                      style="min-height:44px;"></textarea>
                        </div>

                        <div class="px-3 sm:px-4 pb-3 sm:pb-4 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button type="button" id="yasminChipThink"
                                        title="DeepThink: Yasmin will reason more deeply and carefully before answering."
                                        class="inline-flex items-center gap-2 rounded-full border border-[#e7cfbe] bg-white/75 px-3 py-2
                                               text-xs font-semibold text-[#5a4537] hover:bg-white transition">
                                    <img src="{{ asset('brand/yasmin-icon.png') }}" alt=""
                                         class="h-5 w-5 rounded-full border border-white/70 shadow-sm object-cover">
                                    DeepThink
                                </button>

                                <button type="button" id="yasminChipSearch"
                                        title="Web Search: Yasmin will use web search to improve accuracy (when enabled)."
                                        class="inline-flex items-center gap-2 rounded-full border border-[#e7cfbe] bg-white/75 px-3 py-2
                                               text-xs font-semibold text-[#5a4537] hover:bg-white transition">
                                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#2e221b] text-[#fdeee1] text-[11px]">🌐</span>
                                    Search
                                </button>
                            </div>

                            <div class="flex items-center gap-2">
                                <label title="Attach files"
                                       class="cursor-pointer inline-flex items-center justify-center h-10 w-10 rounded-full
                                              border border-[#e7cfbe] bg-white/70 text-[#6a5649] hover:text-[#2c241e] hover:bg-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 106.656 6.656l6.586-6.586"/>
                                    </svg>
                                    <input id="yasminFileInput" type="file" class="hidden" multiple
                                           accept=".png,.jpg,.jpeg,.pdf,.txt,.doc,.docx,.csv" />
                                </label>

                                <button type="button" id="yasminSendBtn"
                                        class="inline-flex items-center justify-center h-10 w-10 rounded-full
                                               bg-[#2e221b] text-[#fdeee1] shadow-sm hover:opacity-95 transition"
                                        aria-label="Send">
                                    <svg id="yasminSendIcon" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <svg id="yasminStopIcon" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none">
                                        <rect x="7" y="7" width="10" height="10" rx="2" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="yasminSendHelp" class="text-[11px] text-[#6a5649] flex items-center justify-between">
                        <span>Press Enter to send · Shift+Enter for new line</span>
                        <span class="hidden sm:inline">AI-generated, for reference only</span>
                    </div>
                </form>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const $ = (id) => document.getElementById(id);

                const chatBody = $('yasminChatBody');
                const form = $('yasminComposerForm');
                const textarea = $('yasminMessage');
                const sendBtn = $('yasminSendBtn');
                const sendIcon = $('yasminSendIcon');
                const stopIcon = $('yasminStopIcon');
                const chipThink = $('yasminChipThink');
                const chipSearch = $('yasminChipSearch');
                const fileInput = $('yasminFileInput');
                const filePrev = $('yasminFilePreview');
                const subtitleEl = $('yasminSubtitle');

                const newDesktop = $('yasminNewChatDesktop');

                const state = { sending:false, aborter:null, deepThink:false, webSearch:false };

                const yasminIconUrl = @json(asset('brand/yasmin-icon.png'));
                const csrf = @json(csrf_token());
                const sendUrl = @json(route('chat.send'));
                const newUrl = @json(route('chat.new'));
                const deleteBase = @json(route('chat.delete', ['conversation' => 0])); // we’ll replace 0
                const activeConversationId = @json($activeConversation?->id);

                function escapeHtml(str) {
                    return String(str).replace(/[&<>"']/g, m => ({
                        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
                    }[m]));
                }

                function autosize() {
                    textarea.style.height = 'auto';
                    textarea.style.height = Math.min(textarea.scrollHeight, 160) + 'px';
                }
                autosize();
                textarea.addEventListener('input', autosize);

                function scrollBottom() {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }

                function setSending(on) {
                    state.sending = on;
                    sendIcon.classList.toggle('hidden', on);
                    stopIcon.classList.toggle('hidden', !on);
                }

                function chipActive(btn, active) {
                    btn.classList.toggle('ring-4', active);
                    btn.classList.toggle('ring-[#e7cfbe]', active);
                }

                chipThink?.addEventListener('click', () => {
                    state.deepThink = !state.deepThink;
                    chipActive(chipThink, state.deepThink);
                });

                chipSearch?.addEventListener('click', () => {
                    state.webSearch = !state.webSearch;
                    chipActive(chipSearch, state.webSearch);
                });

                fileInput?.addEventListener('change', () => {
                    const files = Array.from(fileInput.files || []);
                    if (!files.length) {
                        filePrev.classList.add('hidden');
                        filePrev.innerHTML = '';
                        return;
                    }
                    filePrev.classList.remove('hidden');
                    filePrev.innerHTML = `
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-[#2c241e]">Attachments</div>
                            <button type="button" id="yasminRemoveFiles" class="text-[#2e221b] text-xs font-extrabold hover:underline">Remove</button>
                        </div>
                        <ul class="mt-2 space-y-1">
                            ${files.map(f => `<li class="flex items-center gap-2">
                                <span>📎</span>
                                <span class="truncate">${escapeHtml(f.name)}</span>
                                <span class="text-[#6a5649]">(${Math.round(f.size/1024)} KB)</span>
                            </li>`).join('')}
                        </ul>
                    `;
                    $('yasminRemoveFiles')?.addEventListener('click', () => {
                        fileInput.value = '';
                        filePrev.innerHTML = '';
                        filePrev.classList.add('hidden');
                    });
                });

                function appendUser(text, hasFiles) {
                    const wrap = document.createElement('div');
                    wrap.className = 'flex items-start justify-end gap-3';
                    wrap.innerHTML = `
                        <div class="max-w-[85%] rounded-2xl bg-[#2e221b] text-[#fdeee1] px-3 py-2 shadow-sm">
                            <div class="text-xs font-medium opacity-80">You</div>
                            <div class="mt-0.5 text-sm leading-relaxed whitespace-pre-wrap">${escapeHtml(text)}</div>
                            ${hasFiles ? `<div class="mt-2 text-[11px] opacity-80">📎 Files attached</div>` : ``}
                        </div>
                    `;
                    chatBody.appendChild(wrap);
                    scrollBottom();
                }

                function appendThinking() {
                    const id = 'think_' + Date.now();
                    const wrap = document.createElement('div');
                    wrap.className = 'flex items-start gap-3';
                    wrap.dataset.think = id;
                    wrap.innerHTML = `
                        <img src="${yasminIconUrl}" alt="Yasmin"
                             class="h-9 w-9 rounded-2xl border border-white/70 shadow-sm object-cover mt-1">
                        <div class="max-w-[85%] rounded-2xl border border-[#e7cfbe] bg-white/75 px-4 py-3">
                            <div class="text-xs font-extrabold text-[#2c241e]">Yasmin</div>
                            <div class="mt-1 text-sm text-[#5a4537] flex items-center gap-2">
                                <span class="inline-flex gap-1">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#6a5649] animate-bounce [animation-delay:-0.2s]"></span>
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#6a5649] animate-bounce [animation-delay:-0.1s]"></span>
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#6a5649] animate-bounce"></span>
                                </span>
                                <span>Thinking…</span>
                            </div>
                        </div>
                    `;
                    chatBody.appendChild(wrap);
                    scrollBottom();
                    return id;
                }

                function replaceThinking(id, html) {
                    const el = chatBody.querySelector(`[data-think="${id}"]`);
                    if (!el) return;
                    const box = el.querySelector('.mt-1');
                    if (!box) return;
                    box.innerHTML = html;
                }

                function appendAssistant(text) {
                    const wrap = document.createElement('div');
                    wrap.className = 'flex items-start gap-3';
                    wrap.innerHTML = `
                        <img src="${yasminIconUrl}" alt="Yasmin"
                             class="h-9 w-9 rounded-2xl border border-white/70 shadow-sm object-cover mt-1">
                        <div class="max-w-[85%] rounded-2xl border border-[#e7cfbe] bg-white/75 px-4 py-3">
                            <div class="text-xs font-extrabold text-[#2c241e]">Yasmin</div>
                            <div class="mt-1 text-sm text-[#5a4537] leading-relaxed whitespace-pre-wrap">${escapeHtml(text)}</div>
                        </div>
                    `;
                    chatBody.appendChild(wrap);
                    scrollBottom();
                }

                async function newChat() {
                    const res = await fetch(newUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Failed to create a new chat.');
                    const data = await res.json();
                    const id = data?.conversation?.id;
                    if (!id) throw new Error('Invalid response from server.');
                    window.location.href = @json(route('chat')) + '?c=' + id;
                }

                newDesktop?.addEventListener('click', async () => {
                    try { await newChat(); } catch (e) { alert(e.message || 'Failed'); }
                });

                // Delete chat (delegated)
                document.addEventListener('click', async (e) => {
                    const del = e.target.closest('[data-delete-chat]');
                    if (!del) return;

                    const id = del.getAttribute('data-delete-chat');
                    if (!id) return;

                    if (!confirm('Delete this conversation?')) return;

                    const url = deleteBase.replace(/\/0$/, '/' + id);
                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                    });

                    if (!res.ok) {
                        alert('Failed to delete conversation.');
                        return;
                    }

                    // If deleting active conversation, go back to /chat
                    if (String(activeConversationId) === String(id)) {
                        window.location.href = @json(route('chat'));
                    } else {
                        document.querySelectorAll(`[data-chat-id="${id}"]`).forEach(el => el.remove());
                    }
                });

                // Search sidebar
                $('yasminChatSearchDesktop')?.addEventListener('input', (ev) => {
                    const q = ev.target.value.trim().toLowerCase();
                    document.querySelectorAll(`#yasminChatListDesktop .yasmin-chat-row`).forEach(row => {
                        const hay = (row.dataset.chatHay || '').toLowerCase();
                        row.style.display = (!q || hay.includes(q)) ? '' : 'none';
                    });
                });

                async function sendToBackend({ message, files, signal }) {
                    const fd = new FormData();
                    if (activeConversationId) fd.append('conversation_id', activeConversationId);
                    fd.append('message', message || '');
                    fd.append('deepthink', state.deepThink ? '1' : '0');
                    fd.append('websearch', state.webSearch ? '1' : '0');
                    (files || []).forEach(f => fd.append('files[]', f));

                    const res = await fetch(sendUrl, {
                        method: 'POST',
                        body: fd,
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                        signal
                    });

                    // Always read JSON safely
                    let data = null;
                    try { data = await res.json(); } catch (_) {}

                    if (!res.ok) {
                        const msg = data?.message || 'Failed to send message.';
                        throw new Error(msg);
                    }

                    return data;
                }

                async function doSend() {
                    if (state.sending && state.aborter) {
                        state.aborter.abort();
                        return;
                    }

                    const text = (textarea.value || '').trim();
                    const files = Array.from(fileInput?.files || []);
                    const hasFiles = files.length > 0;

                    if (!text && !hasFiles) return;

                    // show user immediately
                    appendUser(text || 'Sent files', hasFiles);

                    // reset input
                    textarea.value = '';
                    autosize();

                    if (fileInput) fileInput.value = '';
                    if (filePrev) { filePrev.innerHTML = ''; filePrev.classList.add('hidden'); }

                    state.aborter = new AbortController();
                    setSending(true);

                    const thinkingId = appendThinking();

                    // Add timeout safety so it never keeps thinking forever
                    const timeoutMs = 20000;
                    const timeout = setTimeout(() => state.aborter?.abort(), timeoutMs);

                    try {
                        const data = await sendToBackend({ message: text, files, signal: state.aborter.signal });

                        // if backend created a new conversation because none existed, redirect to it
                        const newConvId = data?.conversation?.id;
                        if (!activeConversationId && newConvId) {
                            window.location.href = @json(route('chat')) + '?c=' + newConvId;
                            return;
                        }

                        const reply = data?.assistant_message?.content || data?.reply || 'Done.';
                        replaceThinking(thinkingId, escapeHtml(reply));

                        // Update subtitle if backend returned one
                        if (subtitleEl && data?.conversation?.subtitle) {
                            subtitleEl.textContent = data.conversation.subtitle;
                        }
                    } catch (err) {
                        if (err?.name === 'AbortError') {
                            replaceThinking(thinkingId, `<span class="text-[#6a5649]">Stopped.</span>`);
                        } else {
                            replaceThinking(thinkingId, `<span class="text-red-700">${escapeHtml(err.message || 'Failed')}</span>`);
                        }
                    } finally {
                        clearTimeout(timeout);
                        setSending(false);
                        state.aborter = null;
                    }
                }

                textarea.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        doSend();
                    }
                });

                sendBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    doSend();
                });

                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    doSend();
                });

                // Scroll to bottom on load when a chat is open
                if (@json((bool)$activeConversation)) {
                    setTimeout(scrollBottom, 100);
                }
            });
        </script>
    @endpush
</x-app-layout>