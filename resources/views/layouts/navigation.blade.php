<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-sage-soft sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="p-2 bg-sage-main rounded-xl shadow-sm hover:scale-105 transition-transform">
                        <x-application-logo class="block h-7 w-auto fill-current text-white" />
                    </a>
                </div>

                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="text-sage-dark font-semibold hover:text-sage-main transition-colors">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('produk.index')" :active="request()->routeIs('produk.*')"
                        class="text-sage-dark font-semibold hover:text-sage-main transition-colors">
                        {{ __('Katalog Produk') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-sage-soft text-sm leading-4 font-medium rounded-full text-sage-dark bg-sage-light/50 hover:bg-sage-light focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center">
                                <i class="bi bi-person-circle me-2 text-sage-main"></i>
                                {{ Auth::user()->name }}
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-sage-main" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-sage-soft bg-sage-light/20">
                            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Akun Saya</p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-sage-light">
                            <i class="bi bi-person me-2"></i> {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    class="text-red-400 hover:bg-red-50"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                <i class="bi bi-power me-2"></i> {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-sage-main hover:bg-sage-light focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-lg">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                class="rounded-xl">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('produk.index')" :active="request()->routeIs('produk.*')" 
                class="rounded-xl">
                {{ __('Produk') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-sage-soft">
            <div class="px-4 flex items-center">
                <div class="p-2 bg-sage-light rounded-full me-3">
                    <i class="bi bi-person text-sage-main"></i>
                </div>
                <div>
                    <div class="font-bold text-base text-sage-dark">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1 px-4 pb-4">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl">
                    <i class="bi bi-gear me-2"></i> {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            class="rounded-xl text-red-500 bg-red-50 hover:bg-red-100"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        <i class="bi bi-power me-2"></i> {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    /* Tambahkan variabel warna jika belum ada di tailwind.config.js */
    :root {
        --sage-main: #9daf91;
        --sage-dark: #7d8d73;
        --sage-light: #f0f4ec;
        --sage-soft: #e4ebe0;
    }
    
    .bg-sage-main { background-color: var(--sage-main); }
    .bg-sage-light { background-color: var(--sage-light); }
    .text-sage-dark { color: var(--sage-dark); }
    .text-sage-main { color: var(--sage-main); }
    .border-sage-soft { border-color: var(--sage-soft); }
</style>