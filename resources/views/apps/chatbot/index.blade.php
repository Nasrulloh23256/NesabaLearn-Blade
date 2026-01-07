@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-6xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Chatbot AI']]" />

        <div class="mt-6 space-y-6 lg:space-y-0 lg:flex lg:gap-4 items-start">
            {{-- Sidebar history --}}
            <aside id="chat-sidebar"
                class="flex-shrink-0 rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col lg:h-[calc(100vh-180px)] lg:sticky lg:top-8"
                style="width: 18rem;">
                <div class="flex items-center justify-between px-4 py-4 border-b border-slate-100">
                    <div>
                        <p class="text-sm font-semibold text-[var(--color-primary-dark)]">Riwayat Chat</p>
                        <p class="text-xs text-slate-500">Simpan percakapan OJS & artikel</p>
                    </div>
                    <form method="POST" action="{{ route('chatbot.conversations.store') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center rounded-xl bg-[var(--color-accent)] px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90">
                            + Chat Baru
                        </button>
                    </form>
                </div>
                <div class="px-4 py-3 border-b border-slate-100">
                    <div id="conversation-search-container"
                        class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 focus-within:border-[var(--color-accent)] focus-within:ring-1 focus-within:ring-[var(--color-accent)]">
                        <svg class="h-4 w-4 text-slate-400 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        <input type="text" id="conversation-search" placeholder="Cari riwayat..."
                            class="w-full border-0 bg-transparent p-0 text-sm text-slate-700 placeholder:text-slate-400 focus:ring-0 focus:outline-none" />
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto px-2 py-2 space-y-1" id="conversation-list">
                    @forelse ($conversations as $conversation)
                        <div class="conversation-row group relative rounded-xl"
                            data-title="{{ Str::lower($conversation->title) }}">
                            <div class="flex items-start gap-2 rounded-xl px-3 py-2 transition {{ $activeConversation && $conversation->id === $activeConversation->id ? 'bg-[var(--color-accent)]/10 text-[var(--color-primary-dark)]' : 'text-slate-600 hover:bg-slate-50' }}">
                                <a href="{{ route('chatbot.index', ['conversation' => $conversation->id]) }}"
                                    class="conversation-item flex-1">
                                    <p class="text-sm font-semibold">{{ $conversation->title }}</p>
                                    <p class="text-xs text-slate-500">{{ $conversation->updated_at->diffForHumans() }}</p>
                                </a>
                                <button type="button"
                                    class="conversation-menu-trigger mt-1 inline-flex h-8 w-8 items-center justify-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)] opacity-0 transition-opacity duration-150 pointer-events-none focus-visible:opacity-100"
                                    aria-label="Menu percakapan"
                                    data-menu-target="conversation-menu-{{ $conversation->id }}">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 5.25v.01" />
                                        <path d="M12 12v.01" />
                                        <path d="M12 18.75v.01" />
                                    </svg>
                                </button>
                            </div>
                            <div id="conversation-menu-{{ $conversation->id }}"
                                class="conversation-menu hidden absolute right-2 top-9 z-10 w-44 rounded-2xl border border-slate-100 bg-white py-2 shadow-xl">
                                <button type="button"
                                    class="conversation-rename-btn flex w-full items-center gap-2 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50"
                                    data-update-url="{{ route('chatbot.conversations.update', $conversation) }}"
                                    data-conversation-title="{{ $conversation->title }}">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                    </svg>
                                    Ganti Nama
                                </button>
                                <div class="my-1 h-px bg-slate-100"></div>
                                <form method="POST" action="{{ route('chatbot.conversations.destroy', $conversation) }}"
                                    class="conversation-delete-form" data-title="{{ $conversation->title }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path
                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            <line x1="10" x2="10" y1="11" y2="17" />
                                            <line x1="14" x2="14" y1="11" y2="17" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 px-3 py-4 text-center">Belum ada percakapan. Mulai chat baru.</p>
                    @endforelse
                </div>
            </aside>
            <div id="chat-sidebar-resizer"
                class="hidden lg:block w-1 h-[calc(100vh-180px)] rounded-full bg-slate-200 hover:bg-slate-300 cursor-col-resize lg:sticky lg:top-8"
                aria-hidden="true"></div>

            {{-- Chat area --}}
            <section
                class="flex-1 rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col min-h-[600px] lg:h-[calc(100vh-180px)]">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M12 3C9.11 3 6 5.09 6 9c0 1.38.42 2.39 1.1 3.33a7.5 7.5 0 0 0-.35 3.69l.32 2.23a2 2 0 0 0 1.99 1.75h6.88a2 2 0 0 0 1.98-1.75l.32-2.23a7.5 7.5 0 0 0-.35-3.69C17.58 11.39 18 10.38 18 9c0-3.91-3.11-6-6-6Z" />
                            <path d="M9 9h.01M15 9h.01M10 14.5c.8.67 2.2.67 3 0" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-semibold text-[var(--color-primary-dark)]">Chatbot AI</h1>
                        <p class="text-xs text-slate-500">Diskusikan artikel dan alur OJS kapan pun.</p>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto px-6 py-6 space-y-6 bg-slate-50/60" id="chat-scroll-area">
                    @if ($messages->isEmpty())
                        <div class="h-full flex flex-col items-center justify-center text-center text-slate-500 gap-4">
                            <p class="text-sm">Belum ada pesan pada percakapan ini.<br>Mulai dengan klik "Chat Baru" atau
                                ketik pertanyaan Anda.</p>
                            <ul class="text-xs text-slate-400 list-disc list-inside">
                                <li>Contoh: "Bagaimana cara submit artikel ke OJS NesabaLearn?"</li>
                                <li>Contoh: "Apa struktur artikel ilmiah yang disarankan?"</li>
                            </ul>
                        </div>
                    @else
                        @foreach ($messages as $message)
                            @php
                                $isAssistant = $message->role === 'assistant';
                            @endphp
                            <div class="flex {{ $isAssistant ? 'justify-start' : 'justify-end' }}">
                                <div
                                    class="max-w-xl rounded-2xl px-4 py-3 shadow-sm {{ $isAssistant ? 'bg-white text-slate-700 rounded-bl-none border border-slate-200' : 'bg-[var(--color-accent)] text-white rounded-br-none' }}">
                                    @if ($isAssistant)
                                        @php
                                            $segments = collect(preg_split('/\n{2,}/', trim($message->message)))
                                                ->filter(fn ($segment) => filled(trim($segment)))
                                                ->values();
                                        @endphp
                                        <div class="flex gap-3">
                                            <span
                                                class="inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[var(--color-accent)]/10 text-[var(--color-accent)] shadow-inner">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 6v6l3 3" />
                                                    <circle cx="12" cy="12" r="9" />
                                                </svg>
                                            </span>
                                            <div class="space-y-4 text-sm leading-relaxed text-slate-700">
                                                @foreach ($segments as $segment)
                                                    <div class="prose prose-sm max-w-none text-slate-700 leading-relaxed">
                                                        {!! Str::markdown(trim($segment)) !!}
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-sm whitespace-pre-line leading-relaxed">{{ $message->message }}</p>
                                    @endif
                                    <p class="mt-2 text-xs {{ $isAssistant ? 'text-slate-400' : 'text-white/70' }}">
                                        {{ $message->created_at->format('H:i') }}
                                        · {{ $isAssistant ? 'Chatbot' : 'Anda' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div class="border-t border-slate-200 bg-white px-6 py-4 sticky z-10" style="bottom: 5.5rem;">
                    @error('api')
                        <p class="mb-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <form method="POST" action="{{ route('chatbot.ask') }}" class="space-y-3" id="chatbot-form">
                        @csrf
                        <input type="hidden" name="conversation_id" value="{{ optional($activeConversation)->id }}">
                        <textarea name="question" rows="3" placeholder="Tulis pertanyaan Anda di sini..."
                            class="w-full rounded-2xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] text-base text-slate-800 placeholder:text-slate-400 px-4 py-3 leading-relaxed">{{ old('question') }}</textarea>
                        @error('question')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                        <div class="flex justify-end">
                            <button type="submit" id="chatbot-submit"
                                class="relative inline-flex items-center rounded-2xl bg-[var(--color-accent)] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)] transition-opacity overflow-hidden">
                                <span class="flex items-center gap-2" data-state="default">
                                    <svg class="-ml-0.5 h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m3 11 18-5-5 18-4-8-8-5Z" />
                                    </svg>
                                    Kirim Pertanyaan
                                </span>
                                <span class="hidden items-center gap-2" data-state="loading">
                                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path opacity="0.3"
                                            d="M21 12a9 9 0 1 1-9-9" />
                                        <path d="M12 3a9 9 0 0 1 9 9" />
                                    </svg>
                                    Sedang diproses...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('chatbot-form');
            const textarea = form?.querySelector('textarea[name="question"]');
            const searchInput = document.getElementById('conversation-search');
            const sidebar = document.getElementById('chat-sidebar');
            const resizer = document.getElementById('chat-sidebar-resizer');
            const submitButton = document.getElementById('chatbot-submit');
            const menuTriggers = document.querySelectorAll('.conversation-menu-trigger');
            const menus = document.querySelectorAll('.conversation-menu');
            const deleteForms = document.querySelectorAll('.conversation-delete-form');
            const renameButtons = document.querySelectorAll('.conversation-rename-btn');
            const SIDEBAR_WIDTH_KEY = 'nesabaChatSidebarWidth';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const getConversationRows = () => Array.from(document.querySelectorAll('.conversation-row'));
            const escapeRegExp = (value) => value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            let conversationRows = getConversationRows();

            const refreshConversationRows = () => {
                conversationRows = getConversationRows();
            };

            const toggleButtonLoading = (isLoading) => {
                if (!submitButton) {
                    return;
                }
                const defaultState = submitButton.querySelector('[data-state="default"]');
                const loadingState = submitButton.querySelector('[data-state="loading"]');

                submitButton.disabled = isLoading;
                submitButton.classList.toggle('opacity-60', isLoading);
                submitButton.classList.toggle('cursor-not-allowed', isLoading);

                if (defaultState && loadingState) {
                    defaultState.classList.toggle('hidden', isLoading);
                    loadingState.classList.toggle('hidden', !isLoading);
                }
            };

            const triggerSubmit = () => {
                if (!form) {
                    return;
                }
                toggleButtonLoading(true);
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            };

            if (textarea) {
                textarea.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' && !event.shiftKey && !event.ctrlKey && !event.metaKey) {
                        event.preventDefault();
                        triggerSubmit();
                    }

                    if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                        event.preventDefault();
                        triggerSubmit();
                    }
                });
            }
            if (form && submitButton) {
                submitButton.addEventListener('click', () => {
                    toggleButtonLoading(true);
                });
                form.addEventListener('submit', () => {
                    toggleButtonLoading(true);
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', (event) => {
                    const term = event.target.value.trim().toLowerCase();
                    const tokens = term.split(/\s+/).filter(Boolean);

                    let hasResult = false;
                    conversationRows.forEach((row) => {
                        const title = (row.getAttribute('data-title') || '').split(/\s+/);
                        const match =
                            tokens.length === 0 ||
                            tokens.every((token) =>
                                title.some((word) => word.startsWith(token))
                            );
                        row.style.display = match ? '' : 'none';
                        if (match) {
                            hasResult = true;
                        }
                    });

                    const container = document.getElementById('conversation-search-container');
                    if (container) {
                        container.classList.toggle('ring-red-200', tokens.length && !hasResult);
                        container.classList.toggle('border-red-300', tokens.length && !hasResult);
                        container.classList.toggle('text-red-500', tokens.length && !hasResult);
                    }
                });
            }

            if (sidebar && resizer) {
                const storedWidth = localStorage.getItem(SIDEBAR_WIDTH_KEY);
                if (storedWidth) {
                    sidebar.style.width = `${storedWidth}px`;
                }

                let startX = 0;
                let startWidth = sidebar.offsetWidth;

                const stopResizing = () => {
                    document.body.classList.remove('select-none', 'cursor-col-resize');
                    window.removeEventListener('mousemove', resizeSidebar);
                    window.removeEventListener('mouseup', stopResizing);
                };

                const resizeSidebar = (event) => {
                    const delta = event.clientX - startX;
                    let newWidth = startWidth + delta;
                    newWidth = Math.max(220, Math.min(420, newWidth));
                    sidebar.style.width = `${newWidth}px`;
                    localStorage.setItem(SIDEBAR_WIDTH_KEY, newWidth);
                };

                resizer.addEventListener('mousedown', (event) => {
                    startX = event.clientX;
                    startWidth = sidebar.offsetWidth;
                    document.body.classList.add('select-none', 'cursor-col-resize');
                    window.addEventListener('mousemove', resizeSidebar);
                    window.addEventListener('mouseup', stopResizing);
                });
            }

            const setTriggerVisibility = (trigger, visible) => {
                if (!trigger) {
                    return;
                }
                if (visible) {
                    trigger.classList.remove('opacity-0', 'pointer-events-none');
                    trigger.classList.add('opacity-100');
                } else {
                    trigger.classList.add('opacity-0', 'pointer-events-none');
                    trigger.classList.remove('opacity-100');
                }
            };

            const resetTriggerVisibility = () => {
                conversationRows.forEach((row) => {
                    const trigger = row.querySelector('.conversation-menu-trigger');
                    if (!trigger) {
                        return;
                    }
                    const hovered = row.matches(':hover') || trigger === document.activeElement;
                    if (!hovered) {
                        setTriggerVisibility(trigger, false);
                    }
                });
            };

            const hideMenus = () => {
                menus.forEach((menu) => menu.classList.add('hidden'));
                resetTriggerVisibility();
            };

            menuTriggers.forEach((trigger) => {
                trigger.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    const targetId = trigger.getAttribute('data-menu-target');
                    const target = document.getElementById(targetId);
                    if (!target) {
                        return;
                    }

                    const willOpen = target.classList.contains('hidden');
                    hideMenus();
                    if (willOpen) {
                        target.classList.remove('hidden');
                        setTriggerVisibility(trigger, true);
                    }
                });
            });

            menus.forEach((menu) => {
                menu.addEventListener('click', (event) => event.stopPropagation());
            });

            document.addEventListener('click', hideMenus);

            conversationRows.forEach((row) => {
                const trigger = row.querySelector('.conversation-menu-trigger');
                if (!trigger) {
                    return;
                }
                row.addEventListener('mouseenter', () => {
                    setTriggerVisibility(trigger, true);
                });
                row.addEventListener('mouseleave', () => {
                    const targetId = trigger.getAttribute('data-menu-target');
                    const target = targetId ? document.getElementById(targetId) : null;
                    const isMenuOpen = target && !target.classList.contains('hidden');
                    if (!isMenuOpen && document.activeElement !== trigger) {
                        setTriggerVisibility(trigger, false);
                    }
                });
            });

            deleteForms.forEach((form) => {
                form.addEventListener('submit', (event) => {
                    const title = form.getAttribute('data-title') || 'percakapan ini';
                    if (!window.confirm(`Hapus "${title}"? Seluruh pesan akan ikut dihapus.`)) {
                        event.preventDefault();
                    }
                });
            });

            renameButtons.forEach((button) => {
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();

                    const currentTitle = button.getAttribute('data-conversation-title') || '';
                    const updateUrl = button.getAttribute('data-update-url');
                    if (!updateUrl || !csrfToken) {
                        hideMenus();
                        return;
                    }

                    const newTitle = window.prompt('Masukkan nama percakapan baru:', currentTitle);
                    if (!newTitle || !newTitle.trim() || newTitle.trim() === currentTitle.trim()) {
                        hideMenus();
                        return;
                    }

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = updateUrl;

                    const tokenInput = document.createElement('input');
                    tokenInput.type = 'hidden';
                    tokenInput.name = '_token';
                    tokenInput.value = csrfToken;
                    form.appendChild(tokenInput);

                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PATCH';
                    form.appendChild(methodInput);

                    const titleInput = document.createElement('input');
                    titleInput.type = 'hidden';
                    titleInput.name = 'title';
                    titleInput.value = newTitle.trim();
                    form.appendChild(titleInput);

                    document.body.appendChild(form);
                    form.submit();
                });
            });
        });
    </script>
@endpush
