<nav x-data="{ open: false }" class="bg-white shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <div class="flex items-center flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    @if(file_exists(public_path('images/nav_logo.jpg')))
                        <img src="{{ asset('images/nav_logo.jpg') }}" alt="STEEL GYM" class="object-cover w-12 h-12 rounded-full border-2 border-gray-200">
                    @else
                        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full border-2 border-gray-200">
                            <span class="text-lg font-bold text-gray-500">SG</span>
                        </div>
                    @endif
                    <span class="text-2xl font-extrabold text-gray-800 font-heading">STEEL GYM</span>
                </a>
            </div>

            
            <!-- Navigation Links -->
            <div class="hidden sm:flex sm:items-center sm:space-x-1 sm:ml-10">
                <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-lg hover:bg-gray-100">
                    {{ __('Home') }}
                </x-nav-link>
                <x-nav-link :href="route('products')" :active="request()->routeIs('products')" class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-lg hover:bg-gray-100">
                    {{ __('Products') }}
                </x-nav-link>
                <x-nav-link :href="route('about')" :active="request()->routeIs('about')" class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-lg hover:bg-gray-100">
                    {{ __('About Us') }}
                </x-nav-link>
                <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')" class="px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-lg hover:bg-gray-100">
                    {{ __('Contact') }}
                </x-nav-link>
            </div>

            <!-- Right Side Of Navbar -->
            <div class="flex items-center ml-4 space-x-2">
                @auth
                    <!-- Authenticated User Menu -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 bg-white rounded-md border border-transparent transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('dashboard')">
                                {{ __('Dashboard') }}
                            </x-dropdown-link>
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
                @else
                    <!-- Authentication Links -->
                    @guest
                        <div class="items-center hidden space-x-3 sm:flex sm:space-x-4">
                            <x-nav-link :href="route('login')" :active="request()->routeIs('login')" class="px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 rounded-lg hover:bg-gray-100">
                                {{ __('Login') }}
                            </x-nav-link>
                            @if (Route::has('register'))
                                <x-nav-link :href="route('register')" class="px-4 py-2 text-sm font-medium text-white transition-colors duration-200 bg-blue-600 rounded-lg hover:bg-blue-700">
                                    {{ __('Register') }}
                                </x-nav-link>
                            @endif
                            <x-nav-link :href="route('admin.login')" class="px-4 py-2 text-sm font-medium text-white transition-colors duration-200 bg-gray-800 rounded-lg hover:bg-gray-700">
                                {{ __('Admin') }}
                            </x-nav-link>
                        </div>
                    @endguest
                @endauth
            </div>

                <!-- Mobile menu button -->
                <div class="flex items-center -mr-2 sm:hidden sm:mr-4">
                    <button @click="open = !open" class="inline-flex items-center justify-center p-2 text-gray-400 transition duration-150 ease-in-out rounded-md hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                        <span class="sr-only">Open main menu</span>
                        <svg :class="{'hidden': open, 'block': !open }" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg :class="{'hidden': !open, 'block': open }" class="hidden w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('products')" :active="request()->routeIs('products')">
                {{ __('Products') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                {{ __('About Us') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                {{ __('Contact') }}
            </x-responsive-nav-link>
        </div>

        @auth
            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <!-- Guest Links -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4 space-y-1">
                    <x-responsive-nav-link :href="route('login')" class="text-gray-600 hover:text-gray-800">
                        {{ __('Login') }}
                    </x-responsive-nav-link>
                    @if (Route::has('register'))
                        <x-responsive-nav-link :href="route('register')" class="text-blue-600 hover:text-blue-800">
                            {{ __('Register') }}
                        </x-responsive-nav-link>
                    @endif
                    <x-responsive-nav-link :href="route('admin.login')" class="text-gray-600 hover:text-gray-800">
                        {{ __('Admin Login') }}
                    </x-responsive-nav-link>
                </div>
            </div>
        @endauth
    </div>
</nav>
