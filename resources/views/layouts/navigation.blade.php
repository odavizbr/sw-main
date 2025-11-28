<nav x-data="{ open: false }" class="bg-gray-900 text-gray-200 border-b border-gray-800 shadow-lg">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">

            {{-- LOGO --}}
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-400 flex items-center gap-3">
                    <i class="fa-solid fa-print text-2xl"></i>
                    <span>PrintShop</span>
                </a>
            </div>

            {{-- ======================== MENU DESKTOP ======================== --}}
            <div class="hidden sm:flex items-center space-x-8 text-[15px]">

                <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="flex items-center gap-3">
                    <i class="fa-solid fa-house text-indigo-400"></i>
                    <span>Home</span>
                </x-nav-link>

                @auth
                    <x-nav-link :href="route('impressoras.index')" :active="request()->routeIs('impressoras.*')"
                        class="flex items-center gap-3">
                        <i class="fa-solid fa-print text-indigo-400"></i>
                        <span>Impressoras</span>
                    </x-nav-link>

                    <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')"
                        class="flex items-center gap-3">
                        <i class="fa-solid fa-cart-shopping text-indigo-400"></i>
                        <span>Carrinho</span>
                    </x-nav-link>

                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index')"
                        class="flex items-center gap-3">
                        <i class="fa-solid fa-bag-shopping text-indigo-400"></i>
                        <span>Meus Pedidos</span>
                    </x-nav-link>

                    <x-nav-link :href="route('favorites.index')" :active="request()->routeIs('favorites.index')"
                        class="flex items-center gap-3">
                        <i class="fa-solid fa-star text-yellow-400"></i>
                        <span>Favoritos</span>
                    </x-nav-link>

                    @if(Auth::user()->is_admin)
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')"
                            class="flex items-center gap-3">
                            <i class="fa-solid fa-users text-indigo-400"></i>
                            <span>Usuários</span>
                        </x-nav-link>
                    @endif
                @endauth
            </div>

            {{-- ======================== USER MENU ======================== --}}
            <div class="hidden sm:flex items-center">

                @auth
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-3 px-4 py-2 rounded-lg 
                       bg-gray-800 hover:bg-gray-700 
                       transition-all duration-300 ease-out
                       hover:scale-105 hover:shadow-lg hover:shadow-indigo-500/20">
                                        <i class="fa-solid fa-user text-white text-2xl"></i>
                                        <span class="text-white font-semibold tracking-wide">
                                            {{ Auth::user()->name }}
                                        </span>
                                        <i class="fa-solid fa-chevron-down text-white text-sm"></i>
                                    </button>

                                </x-slot>

                                <x-slot name="content" class="bg-gray-800">

                                    <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-3">
                                        <i class="fa-solid fa-user"></i> Perfil
                                    </x-dropdown-link>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')" class="flex items-center gap-3 text-red-400"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            <i class="fa-solid fa-right-from-bracket"></i> Sair
                                        </x-dropdown-link>
                                    </form>

                                </x-slot>
                            </x-dropdown>
                @endauth

                @guest
                    <div class="flex gap-4">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-gray-300 hover:text-white transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            Registrar
                        </a>
                    </div>
                @endguest
            </div>

            {{-- ======================== MOBILE BUTTON ======================== --}}
            <div class="sm:hidden flex items-center">
                <button @click="open = !open" class="text-gray-200 hover:text-white p-2 rounded-md transition">
                    <i class="fa-solid fa-bars text-2xl" x-show="!open"></i>
                    <i class="fa-solid fa-xmark text-2xl" x-show="open"></i>
                </button>
            </div>

        </div>
    </div>

    {{-- ======================== MENU MOBILE ======================== --}}
    <div x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        class="sm:hidden bg-gray-900 border-t border-gray-800 px-4 py-4 space-y-3">

        <x-responsive-nav-link :href="route('home')" class="flex items-center gap-3">
            <i class="fa-solid fa-house"></i> Home
        </x-responsive-nav-link>

        @auth
            <x-responsive-nav-link :href="route('impressoras.index')" class="flex items-center gap-3">
                <i class="fa-solid fa-print"></i> Impressoras
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('cart.index')" class="flex items-center gap-3">
                <i class="fa-solid fa-cart-shopping"></i> Carrinho
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('orders.index')" class="flex items-center gap-3">
                <i class="fa-solid fa-bag-shopping"></i> Meus Pedidos
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('favorites.index')" class="flex items-center gap-3">
                <i class="fa-solid fa-star text-yellow-400"></i> Favoritos
            </x-responsive-nav-link>

            @if(Auth::user()->is_admin)
                <x-responsive-nav-link :href="route('users.index')" class="flex items-center gap-3">
                    <i class="fa-solid fa-users"></i> Usuários
                </x-responsive-nav-link>
            @endif

            <hr class="border-gray-700">

            <x-responsive-nav-link :href="route('profile.edit')" class="flex items-center gap-3">
                <i class="fa-solid fa-user"></i> Perfil
            </x-responsive-nav-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')" class="flex items-center gap-3 text-red-400"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i> Sair
                </x-responsive-nav-link>
            </form>
        @endauth

        @guest
            <x-responsive-nav-link :href="route('login')">Login</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('register')">Registrar</x-responsive-nav-link>
        @endguest
    </div>

</nav>