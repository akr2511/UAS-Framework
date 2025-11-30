<nav x-data="{ open: false }" class="bg-[#E8FBF6] border-b border-emerald-200 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between h-[65px]"> 
            <div class="flex">
                <div class="shrink-0 flex items-center py-1"> <a href="{{ route('dashboard') }}" class="h-full">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo App" class="block h-full w-auto transition hover:scale-105 duration-300 mix-blend-multiply">
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="text-[15px] font-bold h-full flex items-center {{ request()->routeIs('dashboard') ? '!border-emerald-500 text-emerald-800 border-b-4' : 'border-transparent text-gray-600 hover:text-emerald-700 hover:border-emerald-300 border-b-4' }}">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')"
                        class="text-[15px] font-bold h-full flex items-center {{ request()->routeIs('products.*') ? '!border-emerald-500 text-emerald-800 border-b-4' : 'border-transparent text-gray-600 hover:text-emerald-700 hover:border-emerald-300 border-b-4' }}">
                        {{ __('Stok Barang') }}
                    </x-nav-link>

                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')"
                            class="text-[15px] font-bold h-full flex items-center {{ request()->routeIs('users.*') ? '!border-emerald-500 text-emerald-800 border-b-4' : 'border-transparent text-gray-600 hover:text-emerald-700 hover:border-emerald-300 border-b-4' }}">
                            {{ __('Manajemen User') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-5 py-2 border border-transparent text-[15px] font-bold rounded-full text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition ease-in-out duration-150 shadow-md">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-red-600 font-medium hover:bg-red-50">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-emerald-800 hover:text-emerald-900 hover:bg-emerald-200 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-emerald-200 bg-[#E8FBF6]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                class="font-bold {{ request()->routeIs('dashboard') ? 'bg-emerald-100 text-emerald-800 border-l-4 border-emerald-600' : 'text-gray-600 hover:bg-emerald-100 hover:text-emerald-700' }}">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')"
                class="font-bold {{ request()->routeIs('products.*') ? 'bg-emerald-100 text-emerald-800 border-l-4 border-emerald-600' : 'text-gray-600 hover:bg-emerald-100 hover:text-emerald-700' }}">
                {{ __('Stok Barang') }}
            </x-responsive-nav-link>

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')"
                    class="font-bold {{ request()->routeIs('users.*') ? 'bg-emerald-100 text-emerald-800 border-l-4 border-emerald-600' : 'text-gray-600 hover:bg-emerald-100 hover:text-emerald-700' }}">
                    {{ __('Manajemen User') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-emerald-200 bg-[#D1FAE5]">
            <div class="px-4">
                <div class="font-bold text-base text-emerald-900">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-emerald-700">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="hover:bg-emerald-100">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="text-red-600 hover:bg-red-50">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>