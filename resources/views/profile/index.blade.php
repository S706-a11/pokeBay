<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    @vite('resources/css/app.css')
    @vite('resources/js/typeColors.js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body>
    <!-- Header -->
    <nav class="bg-gray-800 p-4 shadow-lg">
            <div class="container mx-auto flex justify-between items-center">
                <!-- Title -->
                <a href="{{ route('pokemons.index') }}">
                    <div class="text-4xl font-bold text-yellow-400 hover:text-yellow-300 transition-colors">
                        PokéBay
                    </div>
                </a>

                <!-- User Section -->
                <div class="flex items-center space-x-4">
                    @auth
                                                <!-- Cart Button -->
                                                <div class="relative">
                                                    <a href="{{ route('cart.index') }}" class="text-lg hover:text-yellow-400 transition-colors">
                                                        <i class="fas fa-shopping-cart"></i>
                                                    </a>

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
                                </div>
                                    @if ($cartCount > 0)
                                        <span
                                            class="absolute top-0 right-0 -mt-2 -mr-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                                            {{ $cartCount }}
                                        </span>
                                    @endif
                                </div>

                                <!-- User Dropdown -->
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <!-- Button -->
                                    <button @click="open = !open"
                                        class="px-5 py-2 text-lg font-bold hover:text-yellow-400 transition-transform transform hover:scale-105">
                                        <i class="fas fa-user"></i>
                                    </button>
                                <!-- User Dropdown -->
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <!-- Button -->
                                    <button @click="open = !open"
                                        class="px-5 py-2 text-lg font-bold hover:text-yellow-400 transition-transform transform hover:scale-105">
                                        <i class="fas fa-user"></i>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div x-show="open" @click.away="open = false"
                                        class="absolute right-0 mt-2 w-44 bg-white divide-y divide-gray-100 rounded-lg shadow-lg dark:bg-gray-700">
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
                    <a href="{{ route('login') }}" class="text-lg hover:text-yellow-400 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="text-lg hover:text-yellow-400 transition-colors">Register</a>
                @endauth
            </div>
        </div>
                                    <!-- Dropdown Menu -->
                                    <div x-show="open" @click.away="open = false"
                                        class="absolute right-0 mt-2 w-44 bg-white divide-y divide-gray-100 rounded-lg shadow-lg dark:bg-gray-700">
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
                    <a href="{{ route('login') }}" class="text-lg hover:text-yellow-400 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="text-lg hover:text-yellow-400 transition-colors">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Profile Section -->
    <div class="container mx-auto p-6">
        <div class="bg-gray-800 p-8 rounded-lg shadow-lg border-4 border-black max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold text-yellow-400 mb-6 text-center">My Profile</h2>

            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="flex items
                -center gap-4">
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                        class="w-24 h-24 object-cover rounded-full p-1 border-4 border-yellow-400">
                    <div>
                        <h3 class="text-2xl font-bold text-yellow-400">{{ auth()->user()->name }}</h3>
                        <p class="text-lg text-green-400 font-semibold">{{ auth()->user()->email }}</p>
                        <p class="text-lg text-green-500 font-semibold">
                            {{ auth()->user()->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        </div>
                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                    class="w-48 h-48 object-cover rounded-full p-1 border-4 border-yellow-400">
                <div class="flex items-center gap-4">
                    <div class = "w-full flex flex-col">
                        <div class = "w-full">
                            <div class= "w-full">   
                                <label for="name"
                                    class="block mb-2 text-md font-medium text-gray-900 dark:text-white">Name</label>
                                <input type="text" id="name"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Name" required />
                            </div>
                        </div>
                        <div class = "w-full">
                            <div class = "w-full">
                                <label for="email"
                                    class="block mb-2 text-md font-medium text-gray-900 dark:text-white">Email</label>
                                <input type="email" id="email"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="{{ auth()->user()->email }}" required />
                            </div>
                        <!-- summit changes -->
                        <div class="mt-6">
                            <button
                                class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold py-3 px-8 rounded-lg shadow-lg hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105 animate-fade-in-up animate-delay-400">
                                Save Changes
                            </button>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>

</body>