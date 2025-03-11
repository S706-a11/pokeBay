<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokéBay</title>
    @vite('resources/css/app.css')
    @vite('resources/css/indexAnimation.css')
    @vite('resources/js/search.js')
    @vite('resources/js/typeColors.js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="bg-gray-900 text-white font-sans">

    <!-- Header -->
    <nav class="bg-gray-800 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Title -->
            <a href="{{ route('pokemons.index') }}">
                <div class="text-4xl font-bold text-yellow-400 hover:text-yellow-300 transition-colors ">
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
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <!-- Button -->
                                    <button @click="open = !open"
                                        class=" px-5 py-2 text-lg font-bold hover:text-yellow-400 transition-transform transform hover:scale-105">
                                        <i class="fas fa-user"></i>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div x-show="open" @click.away="open = false"
                                        class="absolute right-0 mt-2 w-44 bg-white divide-y divide-gray-100 rounded-lg shadow-lg dark:bg-gray-700">
                                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200">
                                            <li>
                                                @auth
                                                    <a href="{{ route('profile.index') }}"
                                                        class=" block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                        Profile
                                                    </a>
                                                @endauth
                                            </li>
                                            <li>
                                                @auth
                                                    <a href="{{ route('user.pokemon') }}"
                                                        class=" block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                        Pokémon
                                                    </a>
                                                @endauth
                                            </li>
                                            <a href="{{ route('reviews.index') }}"
                                                class=" block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">Reviews
                                            </a>
                                            <form method="POST" action="{{ route('logout') }}"
                                                class="block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                @csrf
                                                <button type="submit">Logout</button>
                                            </form>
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


    <!-- Pokémon Grid -->
    <section class="bg-gray-900  p-2">
        <div class="container mx-auto">
            <!-- Search Bar -->
            <div class="container mx-auto p-6">
                <input type="text" id="searchInput" placeholder="Search Pokémon..."
                    class="w-full p-3 border-2 border-gray-700 rounded-lg bg-gray-800 text-white focus:outline-none focus:border-yellow-400 transition-colors"
                    oninput="filterPokemon()">
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                @foreach ($pokemons as $pokemon)
                    <div class="bg-gray-800 rounded-lg p-4 shadow-lg hover:shadow-xl transition-shadow ">
                        <div class="text-center">
                            <h3 class="text-xl font-bold text-yellow-400 mb-2">{{ ucfirst($pokemon->name) }}</h3>

                            <!-- Pokémon Types -->
                            <ul class="flex flex-wrap justify-center gap-2 mt-2 mb-4">
                                @if ($pokemon->pokeType && $pokemon->pokeType->firstType)
                                    <li class="pokemon-type text-white px-3 py-1 rounded-lg"
                                        data-type="{{ strtolower($pokemon->pokeType->firstType->name) }}">
                                        {{ ucfirst($pokemon->pokeType->firstType->name) }}
                                    </li>
                                @endif
                                @if ($pokemon->pokeType && $pokemon->pokeType->secondType)
                                    <li class="pokemon-type text-white px-3 py-1 rounded-lg"
                                        data-type="{{ strtolower($pokemon->pokeType->secondType->name) }}">
                                        {{ ucfirst($pokemon->pokeType->secondType->name) }}
                                    </li>
                                @endif
                            </ul>

                            <!-- Pokémon Image -->
                            <div
                                class="flex border-2 border-gray-700 rounded-lg p-2 mx-auto h-40 justify-center items-center">
                                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{{ $pokemon->id }}.gif"
                                    alt="{{ $pokemon->name }}" class="mx-auto h-24 w-24 animate-floating"
                                    onerror="this.onerror=null; this.src='{{ $pokemon->image }}';" loading="lazy">
                            </div>

                            <!-- Pokémon Details -->
                            <p class="text-md mt-2"><strong>Height:</strong> {{ $pokemon->height }} m</p>
                            <p class="text-md"><strong>Weight:</strong> {{ $pokemon->weight }} kg</p>

                            <!-- Pokémon Abilities -->
                            <p class="text-md font-bold mt-2">Abilities:</p>
                            <div class="flex space-x-2 overflow-x-auto max-w-xs p-2 scrollbar-hide items-center">
                                @foreach ($pokemon->abilities as $ability)
                                    <div class="bg-gray-700 text-white px-2 py-1 rounded-lg text-sm whitespace-nowrap">
                                        {{ ucfirst($ability->name) }}
                                    </div>
                                @endforeach
                            </div>

                            <!-- Price and Buy Button -->
                            <p class="text-xl font-bold text-yellow-400 mt-3">$ {{ number_format($pokemon->price, 2) }}</p>
                            @if ($pokemon->quantity_available > 0)

                                <a href="{{ route('pokemon.show', ['id' => $pokemon->id, 'q' => $search]) }}"
                                    class=" bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 
                                                                transition-transform transform hover:scale-105 active:scale-95 duration-200 mt-2 block">
                                    Buy Now
                                </a>
                            @else
                                <p class="text-lg font-bold text-red-400 mt-2">Out of Stock</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pagination -->
    <div class="container mx-auto py-8">
        <div class="flex justify-center">
            {{ $pokemons->onEachSide(1)->links('vendor.pagination.tailwind') }}
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 py-8">
        <div class="container mx-auto text-center">
            <p class="text-lg">Gotta Buy 'Em All! | <a href="https://pokeapi.co/" target="_blank"
                    class="text-yellow-400 hover:underline">PokéAPI</a></p>
        </div>
    </footer>

</body>

</html>