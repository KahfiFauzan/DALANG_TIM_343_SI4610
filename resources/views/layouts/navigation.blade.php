<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ Auth::check() && Auth::user()->usertype == 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">
                        <img src="{{ asset('image/logodalang.png') }}" alt="Logo" class="block h-9 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                    <x-nav-link 
                        :href="Auth::user()->usertype == 'admin' ? route('admin.dashboard') : route('user.dashboard')" 
                        :active="Auth::user()->usertype == 'admin' ? request()->routeIs('admin.dashboard') : request()->routeIs('user.dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    {{-- Admin Links --}}
                    @if (Auth::user()->usertype == 'admin')
                        <x-nav-link :href="route('admin.inputcatalog')" :active="request()->routeIs('admin.inputcatalog')">
                            {{ __('Input Catalog') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.inputarticles')" :active="request()->routeIs('admin.inputarticles')">
                            {{ __('Input Articles') }}
                        </x-nav-link>
                        <!-- <x-nav-link :href="route('admin.inputexchange')" :active="request()->routeIs('admin.inputexchange')">
                            {{ __('Input Exchange') }}
                        </x-nav-link> -->
                        <x-nav-link :href="route('admin.inputfaq')" :active="request()->routeIs('admin.inputfaq')">
                            {{ __('Input FAQ') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.orders.recap')" :active="request()->routeIs('admin.orders.recap')">
                            {{ __('Recap Order') }}
                        </x-nav-link>
                    @endif

                    {{-- User Links --}}
                    @if (Auth::user()->usertype == 'user')
                        <x-nav-link :href="route('user.catalog')" :active="request()->routeIs('user.catalog')">
                            {{ __('Catalog') }}
                        </x-nav-link>
                        <x-nav-link :href="route('user.exchange')" :active="request()->routeIs('user.exchange')">
                            {{ __('Exchange') }}
                        </x-nav-link>
                        <x-nav-link :href="route('user.articles')" :active="request()->routeIs('user.articles')">
                            {{ __('Articles') }}
                        </x-nav-link>
                        <x-nav-link :href="route('user.faq')" :active="request()->routeIs('user.faq')">
                            {{ __('FAQ') }}
                        </x-nav-link>

                        <x-nav-link :href="route('order.index')" :active="request()->routeIs('order.index')">
                            {{ __('Orders') }}
                        </x-nav-link>
                    @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50">
                        Keluar
                    </button>
                </form>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">

                            <div class="flex items-center">
                                @if (Auth::user()->image != null)
                                    <img src="{{ asset('storage/profile-images/' . Auth::user()->image) }}" alt="{{ Auth::user()->name }}" class="h-6 w-6 rounded-full border-2 border-gray-300 shadow-sm mr-3">
                                @else
                                    <img src="{{ asset('storage/profile-images/default.jpg') }}" alt="{{ Auth::user()->name }}" class="h-6 w-6 rounded-full border-2 border-gray-300 shadow-sm mr-3">
                                @endif
                            </div>

                            <div class="text-left">
                                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                            </div>
                            <div class="ms-2">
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
                        <x-dropdown-link :href="url('/')">
                            {{ __('Home') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('cart')">
                            {{ __('Keranjang') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('fav')">
                            {{ __('Favorite') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @endauth

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    @auth
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="Auth::user()->usertype == 'admin' ? route('admin.dashboard') : route('user.dashboard')" 
                :active="Auth::user()->usertype == 'admin' ? request()->routeIs('admin.dashboard') : request()->routeIs('user.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- Admin Links --}}
            @if (Auth::user()->usertype == 'admin')
                <x-responsive-nav-link :href="route('admin.inputcatalog')" :active="request()->routeIs('admin.inputcatalog')">
                    {{ __('Catalog') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.inputarticles')" :active="request()->routeIs('admin.inputarticles')">
                    {{ __('Articles') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.inputfaq')" :active="request()->routeIs('admin.inputfaq')">
                    {{ __('FAQ') }}
                </x-responsive-nav-link>
            @endif

            {{-- User Links --}}
            @if (Auth::user()->usertype == 'user')
                <x-responsive-nav-link :href="route('user.catalog')" :active="request()->routeIs('user.catalog')">
                    {{ __('Catalog') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.exchange')" :active="request()->routeIs('user.exchange')">
                    {{ __('Exchange') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.articles')" :active="request()->routeIs('user.articles')">
                    {{ __('Articles') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.faq')" :active="request()->routeIs('user.faq')">
                    {{ __('FAQ') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="url('/')">
                    {{ __('Home') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
    @endauth
</nav>
