@php
    $user = auth()->user();
    $avatar = $user?->photo_url ?? asset('assets/images/placeholder/default-avatar.png');
@endphp

<header class="sticky top-4 md:top-6 lg:top-8 z-40 mx-4 md:mx-6 lg:mx-8 bg-[var(--color-accent)] rounded-2xl shadow-sm transition-all duration-300" x-data>
    <div class="flex h-16 items-center justify-between px-6">
        {{-- brand --}}
        <div class="flex items-center gap-x-3">
            <button type="button" @click="$dispatch('toggle-sidebar')" class="lg:hidden -m-2.5 inline-flex h-10 w-10 items-center justify-center rounded-full text-white hover:bg-white/10 transition-colors duration-200">
                <span class="sr-only">Open sidebar</span>
                <i class="fas fa-bars text-xl"></i>
            </button>
            <a href="{{ route('dashboard.index') }}" class="flex items-center gap-x-2">
                <span class="text-lg font-bold text-white">NesabaLearn</span>
            </a>
        </div>

        {{-- right menu --}}
        <div class="flex items-center gap-x-4">
            @if ($user)
                {{-- profile dropdown --}}
                <div class="relative" x-data="{ open: false }" @click.away="open = false" @keydown.escape.window="open = false">
                    <button type="button" @click="open = !open" class="-m-1.5 flex items-center p-1.5 rounded-full hover:bg-white/5 transition-colors duration-200" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                        <span class="sr-only">Open user menu</span>
                        <img class="h-8 w-8 rounded-full bg-[var(--color-primary-light)] object-cover" src="{{ $avatar }}" alt="{{ $user->name }}">
                        <span class="hidden lg:flex lg:items-center">
                            <span class="ml-4 text-sm font-semibold text-white" aria-hidden="true">{{ $user->name }}</span>
                            <i class="ml-2 text-white/50 fas fa-chevron-down transition-transform duration-200" :class="{ 'rotate-180': open }" aria-hidden="true"></i>
                        </span>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-xl bg-white py-1.5 shadow-sm ring-1 ring-[var(--color-primary-dark)]/5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" style="display: none;">
                        <a href="{{ route('profile') }}" class="block mx-1.5 px-3 py-1.5 text-sm leading-6 text-[var(--color-primary-dark)] hover:bg-[var(--color-primary-light)]/10 hover:text-[var(--color-accent)] transition-colors duration-200 rounded-lg" role="menuitem" tabindex="-1" id="user-menu-item-0">
                            <div class="flex items-center gap-x-2">
                                <i class="fas fa-user-circle"></i>
                                <span>Profile</span>
                            </div>
                        </a>
                        <a href="{{ route('profile.password.edit') }}" class="block mx-1.5 px-3 py-1.5 text-sm leading-6 text-[var(--color-primary-dark)] hover:bg-[var(--color-primary-light)]/10 hover:text-[var(--color-accent)] transition-colors duration-200 rounded-lg" role="menuitem" tabindex="-1" id="user-menu-item-1">
                            <div class="flex items-center gap-x-2">
                                <i class="fas fa-key"></i>
                                <span>Ganti Password</span>
                            </div>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="block mx-1.5">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-1.5 mt-1 text-sm leading-6 text-red-500 hover:bg-red-500/10 hover:text-red-500 transition-colors duration-200 rounded-lg" role="menuitem" tabindex="-1" id="user-menu-item-2">
                                <div class="flex items-center gap-x-2">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Keluar</span>
                                </div>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-x-2 rounded-xl bg-white bg-opacity-10 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-opacity-20 transition-colors duration-200">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk</span>
                </a>
            @endif
        </div>
    </div>
</header>
