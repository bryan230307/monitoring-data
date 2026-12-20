<nav x-data="{ open: false }" class="bg-[#0a0f1e] border-b border-white/10">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center w-full justify-center relative">

                {{-- Navbar Pil Tengah - Sama kayak halaman lain --}}
                <div class="flex items-center gap-1 bg-[#101a2e] border border-white/10 rounded-xl px-2 py-2 shadow-lg">
                    <a href="/" class="px-4 py-1.5 rounded-lg text-sm font-bold {{ request()->is('/') ? 'text-cyan-300 bg-cyan-400/10 border border-cyan-400/40' : 'text-gray-400 hover:text-white' }}">HOME</a>
                    <a href="{{ route('dashboard') }}" class="hidden sm:block px-4 py-1.5 rounded-lg text-sm font-bold {{ request()->routeIs('dashboard') ? 'text-cyan-300 bg-cyan-400/10 border border-cyan-400/40 shadow-[0_0_15px_rgba(34,211,238,0.25)]' : 'text-gray-400 hover:text-white' }}">DASHBOARD</a>
                    <a href="/about" class="hidden sm:block px-4 py-1.5 rounded-lg text-sm font-bold {{ request()->is('about') ? 'text-cyan-300 bg-cyan-400/10 border border-cyan-400/40' : 'text-gray-400 hover:text-white' }}">ABOUT</a>
                    <a href="/mahasiswa" class="hidden sm:block px-4 py-1.5 rounded-lg text-sm font-bold {{ request()->is('mahasiswa*') ? 'text-cyan-300 bg-cyan-400/10 border border-cyan-400/40' : 'text-gray-400 hover:text-white' }}">MAHASISWA</a>
                    <a href="{{ route('products.index') }}" class="hidden sm:block px-4 py-1.5 rounded-lg text-sm font-bold {{ request()->routeIs('products.*') ? 'text-cyan-300 bg-cyan-400/10 border border-cyan-400/40 shadow-[0_0_15px_rgba(34,211,238,0.25)]' : 'text-gray-400 hover:text-white' }}">PRODUCT</a>

                    {{-- Dropdown User - Tetap pakai Breeze --}}
                    <div class="hidden sm:flex sm:items-center sm:ms-2">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-bold text-white bg-white/10 border border-white/10 hover:bg-white/20 focus:outline-none transition">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    {{-- Logout Cepat - Sama kayak screenshot --}}
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                        @csrf
                        <button class="px-4 py-1.5 rounded-lg text-sm font-bold text-red-300 border border-red-500/60 hover:bg-red-500/10 ml-1">LOGOUT</button>
                    </form>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden absolute right-4">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-white/10 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#101a2e] border-t border-white/10">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="!text-white">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')" class="!text-white">
                {{ __('Products') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link href="/" :active="request()->is('/')" class="!text-white">
                HOME
            </x-responsive-nav-link>
            <x-responsive-nav-link href="/about" :active="request()->is('about')" class="!text-white">
                ABOUT
            </x-responsive-nav-link>
            <x-responsive-nav-link href="/mahasiswa" :active="request()->is('mahasiswa*')" class="!text-white">
                MAHASISWA
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="!text-white">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="!text-white">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>