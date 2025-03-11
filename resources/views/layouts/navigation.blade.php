<nav class="bg-gray-800 text-white p-4 shadow-lg">
    <div class="container mx-auto flex justify-between items-center">
        <!-- Title -->
        <a href="{{ route('pokemons.index') }}">
            <div class="text-4xl font-bold text-yellow-400 hover:text-yellow-300 transition-colors">
                PokéBay
            </div>
        </a>

        <!-- Right Side Buttons -->
        <div class="flex items-center space-x-6">
            @auth
                        <!-- Cart Button with Badge -->
                        <div class="relative">
                            <a href="{{ route('cart.index') }}" class="text-lg hover:text-yellow-400 transition-colors relative">
                                <i class="fas fa-shopping-cart"></i>
                                @php
                                    $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                                    $cartCount = $cart ? $cart->cartItems()->sum('quantity') : 0;
                                @endphp
                                @if ($cartCount > 0)
                                    <span
                                        class="absolute top-0 right-0 -mt-2 -mr-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </div>

                        <!-- User Dropdown -->
                        <div x-data="{ open: false }" class="relative inline-block text-left">
                            <!-- Dropdown Toggle Button -->
                            <button @click="open = !open" @keydown.escape.window="open = false"
                                class="flex items-center text-lg hover:text-yellow-400 transition-colors focus:outline-none">
                                <i class="fas fa-user"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" x-cloak @click.away="open = false" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white divide-y divide-gray-100 rounded-lg shadow-lg dark:bg-gray-700 z-50">
                                <ul class="py-2 text-sm text-gray-700 dark:text-gray-200">
                                    <li>
                                        <a href="{{ route('profile.index') }}"
                                            class="block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                            Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('user.pokemon') }}"
                                            class="block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                            Pokémon
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('reviews.index') }}"
                                            class="block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                            Reviews
                                        </a>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="block w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
            @else
                <!-- Login and Register Links -->
                <a href="{{ route('login') }}" class="text-lg hover:text-yellow-400 transition-colors">Login</a>
                <a href="{{ route('register') }}" class="text-lg hover:text-yellow-400 transition-colors">Register</a>
            @endauth
        </div>
    </div>
</nav>