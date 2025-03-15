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

<body class="bg-gradient-to-b from-gray-900 to-gray-800 text-gray-200 min-h-screen">

    <!-- Header -->
    <nav class="bg-gradient-to-r from-gray-900 to-gray-800 text-white p-4 shadow-xl border-b border-yellow-500/30">
        <div class="container mx-auto flex justify-between items-center">

            <!-- Logo and Title -->
            <a href="{{ route('pokemons.index') }}" class="group flex items-center space-x-2">
                <div class="w-10 h-10 relative">
                    <div class="absolute inset-0 bg-white rounded-full border-4 border-gray-800 overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1/2 bg-red-600"></div>
                        <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-white"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-4 h-4 rounded-full bg-white border-2 border-gray-800 z-10"></div>
                        </div>
                        <div class="absolute top-1/2 left-0 right-0 h-0.5 bg-gray-800"></div>
                    </div>
                </div>
                <div
                    class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 group-hover:from-yellow-300 group-hover:to-yellow-100 transition-all duration-300">
                    PokéBay
                </div>
            </a>

            <!-- Right Section -->
            <div class="flex items-center space-x-5">

                <a href="{{ route('pokemons.index') }}" class="relative text-gray-300 hover:text-yellow-400 transition-all duration-300 focus:outline-none group">
                    <i class="fas fa-search text-xl"></i>
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-yellow-400 transition-all duration-300 group-hover:w-full"></span>
                </a>
                @auth
                <!-- Cart Button -->
                <div class="relative group">
                    <a href="{{ route('cart.index') }}"
                        class="relative text-gray-300 hover:text-yellow-400 transition-all duration-300 block">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-yellow-400 transition-all duration-300 group-hover:w-full"></span>

                        @php
                        $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                        $cartCount = $cart ? $cart->cartItems()->sum('quantity') : 0;
                        @endphp

                        @if ($cartCount > 0)
                        <span
                            class="absolute -top-2 -right-2 flex items-center justify-center w-5 h-5 bg-gradient-to-r from-red-600 to-red-500 text-white text-xs font-bold rounded-full transform transition-transform group-hover:scale-110 shadow-lg">
                            {{ $cartCount }}
                        </span>
                        @endif
                    </a>
                </div>
                
                <!-- User Dropdown -->
                <div x-data="{ open: false }" class="relative inline-block">
                    <button @click="open = !open" @keydown.escape.window="open = false"
                        class="flex items-center space-x-1 text-gray-300 hover:text-yellow-400 transition-all duration-300 focus:outline-none group">
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-yellow-500 to-yellow-400 rounded-full flex items-center justify-center overflow-hidden border-2 border-transparent group-hover:border-yellow-300 transition-all duration-300 shadow-md">
                            <i class="fas fa-user text-gray-900"></i>
                        </div>
                        <svg class="h-4 w-4 transition-transform duration-300" :class="{'rotate-180': open}"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open" x-cloak @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-3 w-56 bg-gray-800 divide-y divide-gray-700 rounded-xl shadow-2xl border border-gray-700 z-50 overflow-hidden">

                        <ul class="py-1">
                            <li>
                                <a href="{{ route('profile.index') }}"
                                    class="flex items-center px-4 py-3 hover:bg-gray-700 group transition-colors">
                                    <i
                                        class="fas fa-user-circle w-5 text-yellow-400 group-hover:text-yellow-300 mr-3"></i>
                                    <span class="text-gray-300 group-hover:text-white">Profile</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.pokemon') }}"
                                    class="flex items-center px-4 py-3 hover:bg-gray-700 group transition-colors">
                                    <i
                                        class="fas fa-dragon w-5 text-yellow-400 group-hover:text-yellow-300 mr-3"></i>
                                    <span class="text-gray-300 group-hover:text-white">My Pokémon</span>
                                </a>
                            </li>
                        </ul>
                        <div class="py-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center w-full px-4 py-3 hover:bg-gray-700 group transition-colors">
                                    <i
                                        class="fas fa-sign-out-alt w-5 text-yellow-400 group-hover:text-yellow-300 mr-3"></i>
                                    <span class="text-gray-300 group-hover:text-white">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <!-- Login & Register -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}"
                        class="relative px-5 py-2 overflow-hidden font-medium text-gray-300 bg-gray-700 border border-gray-700 rounded-lg shadow-inner group">
                        <span
                            class="absolute top-0 left-0 w-0 h-0 transition-all duration-300 border-t-2 border-yellow-400 group-hover:w-full"></span>
                        <span
                            class="absolute bottom-0 right-0 w-0 h-0 transition-all duration-300 border-b-2 border-yellow-400 group-hover:w-full"></span>
                        <span
                            class="absolute top-0 left-0 w-full h-0 transition-all duration-300 delay-100 bg-yellow-400 group-hover:h-full opacity-10"></span>
                        <span
                            class="absolute bottom-0 left-0 w-full h-0 transition-all duration-300 delay-100 bg-yellow-400 group-hover:h-full opacity-10"></span>
                        <span
                            class="relative transition-colors duration-300 group-hover:text-white">Login</span>
                    </a>
                    <a href="{{ route('register') }}"
                        class="relative px-5 py-2 overflow-hidden font-medium text-white bg-gradient-to-r from-yellow-500 to-yellow-400 rounded-lg shadow-md group hover:from-yellow-400 hover:to-yellow-300 transition-all duration-300">
                        <span
                            class="absolute top-0 left-0 w-full h-full bg-gradient-to-r from-yellow-400 to-yellow-300 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <span class="relative">Register</span>
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </nav>
    <form method="POST" action="{{ route('profile.update') }}"">
        @csrf
        @method('PUT')
        <!-- Profile Section -->
        <div class="container mx-auto p-6">
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-8 rounded-xl shadow-2xl border border-yellow-500/20 max-w-3xl mx-auto">
                <h2
                class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 text-center mb-8">
                My Profile
            </h2>
            
            <div class="flex flex-col md:flex-row  gap-8">
                <!-- Profile Image -->
                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                class="w-40 h-40 object-cover rounded-full border-4 border-yellow-400 shadow-lg">
                <!-- User Info -->
                <div class="flex flex-col w-4/6 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name"
                        class="block mb-2 text-sm font-semibold text-yellow-400">Name</label>
                        <input type="text" id="name" value="{{ auth()->user()->name }}"
                        class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 placeholder-gray-400"
                        placeholder="Name" required />
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email"
                        class="block mb-2 text-sm font-semibold text-yellow-400">Email</label>
                        <input type="email" id="email" value="{{ auth()->user()->email }}"
                        class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 placeholder-gray-400"
                        placeholder="Email" required />
                    </div>
                    
                    <!-- Member Since -->
                    <p class="text-green-400 text-sm font-semibold">
                        Member since: {{ auth()->user()->created_at->diffForHumans() }}
                    </p>
                    
                    <!-- Save Button -->
                    <div class="text-center mt-4">
                        <button class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold py-3 px-8 rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

</body>

</html>
