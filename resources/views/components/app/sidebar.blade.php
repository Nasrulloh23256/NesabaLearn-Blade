<aside class="hidden lg:flex lg:flex-col lg:w-72 lg:fixed lg:left-8 lg:top-28 lg:bottom-8 bg-[var(--color-accent)] rounded-2xl shadow-sm" x-data="{ open: true }" x-show="open" @toggle-sidebar.window="open = !open">
    <div class="flex flex-col flex-1 gap-y-5 overflow-y-auto px-6 py-4">
        {{-- navigation --}}
        <nav class="flex flex-1 flex-col">
            <ul role="list" class="flex flex-1 flex-col gap-y-7">
                {{-- primary navigation --}}
                <li>
                    <ul role="list" class="-mx-2 space-y-2">
                        <li>
                            <a href="{{ route('dashboard.index') }}"
                                class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('dashboard.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile') }}"
                                class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('profile') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                Profil
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('meetings.index') }}"
                                class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('meetings.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                                Meetings
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('chatbot.index') }}"
                                class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('chatbot.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M15 6.5c1.5.7 2.5 2.1 2.5 3.9 0 2.4-2 4.4-4.5 4.4H8.5c-.9 0-1.8-.2-2.5-.6V12c0-1 .4-1.9 1-2.6m0 0c0-2.7 2.2-4.9 5-4.9 1.2 0 2.3.4 3.2 1.1M7 9.4l1.5.8M7 9.4c-.6.7-1 1.6-1 2.6v2.3c0 .8.4 1.6 1.1 2 .8.5 1.7.7 2.7.7h4.3c2.5 0 4.6-2 4.6-4.4 0-1.8-1.1-3.3-2.7-3.9M15.5 6c.2-.3.3-.6.5-.8.2-.3.5-.5.8-.6" />
                                    <path d="M12 15.5v2.25m-2 0h4" />
                                </svg>
                                Chatbot AI
                            </a>
                        </li>
                        @can('viewAny', \App\Models\User::class)
                            <li>
                                <a href="{{ route('users.index') }}"
                                    class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('users.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                    <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                    Pengguna
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>

                {{-- secondary navigation --}}
                <li class="mt-auto">
                    <ul role="list" class="-mx-2 space-y-1">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold text-red-500 hover:text-red-600 hover:bg-red-500/5">
                                    <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>

{{-- mobile menu --}}
<div class="lg:hidden relative" x-data="{ open: false }" @toggle-sidebar.window="open = !open" @keydown.window.escape="open = false">
    <div class="fixed inset-0 bg-black/20 backdrop-blur-sm dark:bg-slate-900/80" x-show="open"
        x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0"
        x-transition:enter-end="transform opacity-100" x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="transform opacity-100" x-transition:leave-end="transform opacity-0"
        x-description="Background backdrop, show/hide based on slide-over state." style="display: none;"
        @click="open = false"></div>

    <div class="fixed inset-4 md:inset-6 lg:inset-8 z-50 flex" x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform -translate-x-full" x-transition:enter-end="transform translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-x-0"
        x-transition:leave-end="transform -translate-x-full" x-description="Slide-over menu, show/hide based on slide-over state."
        style="display: none;">
        <div class="relative flex w-full max-w-xs flex-1 flex-col bg-[var(--color-accent)] pb-4 rounded-2xl shadow-sm overflow-hidden">
            <div class="absolute right-0 top-0 p-4">
                <button type="button" @click="open = false"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                    <span class="sr-only">Close sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex flex-shrink-0 items-center px-6 py-4">
                <a href="{{ route('dashboard.index') }}" class="flex items-center gap-x-2">
                    <span class="text-lg font-bold text-white">NesabaLearn</span>
                </a>
            </div>

            <div class="mt-5 flex flex-1 flex-col px-6">
                <nav class="flex-1">
                    <ul role="list" class="flex flex-1 flex-col gap-y-7">
                        {{-- primary navigation --}}
                        <li>
                            <ul role="list" class="-mx-2 space-y-1">
                                <li>
                                    <a href="{{ route('dashboard.index') }}"
                                        class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('dashboard.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                        </svg>
                                        Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('profile') }}"
                                        class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('profile') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                        </svg>
                                        Profil
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('meetings.index') }}"
                                        class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('meetings.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                        </svg>
                                        Meetings
                                    </a>
                                </li>
                                @can('viewAny', \App\Models\User::class)
                                    <li>
                                        <a href="{{ route('users.index') }}"
                                            class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('users.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:text-white hover:bg-white/5' }}">
                                            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                            </svg>
                                            Pengguna
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
            
            {{-- sticky logout button --}}
            <div class="absolute bottom-0 left-0 right-0 p-4 bg-white/5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold text-white/80 hover:text-white hover:bg-white/5">
                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>





