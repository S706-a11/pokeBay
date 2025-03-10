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

<body class="bg-yellow-400 font-comic text-black">

    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-yellow-400 p-5 text-center border-b-4 border-black">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Title (Centered) -->
            <div class="flex-1 text-center">
                <h1 class="text-4xl text-white font-bold drop-shadow-md">
                    PokéBay
                </h1>
            </div>

            @auth
                        @php
                            $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                            $cartCount = $cart ? $cart->cartItems()->sum('quantity') : 0;
                        @endphp

                        <!-- Cart Button -->
                        <div class="relative mr-2">
                            <a href="{{ route('cart.index') }}"
                                class="bg-gradient-to-r from-green-600 to-blue-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-green-700 hover:to-blue-600 transition-transform transform hover:scale-110">
                                <i class="fas fa-shopping-cart"></i>
                            </a>

                            @if ($cartCount > 0)
                                <span
                                    class="absolute top-0 right-0 -mt-2 -mr-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('user.pokemon') }}"
                            class=" bg-blue-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-blue-800 transition-transform transform hover:scale-105">
                            <i class="fas fa-box"></i> My Pokémon
                        </a>

            @endauth

            <!-- User Button -->
            <div>
                @auth
                <div x-data="{ open: false }" class="relative inline-block text-left">
    <!-- Button -->
    <button @click="open = !open" class="ml-4 bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
        USER
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-44 bg-white divide-y divide-gray-100 rounded-lg shadow-lg dark:bg-gray-700">
        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200 ">
            <l>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Dashboard</a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <a 
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white cursor-pointer">
                        Logout
                    </a>
                </form>
            </li>
        </ul>
    </div>
    

    </div>

                @else
                    <a href="{{ route('login') }}"
                        class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform transform hover:scale-110">
                        LOGIN
                    </a>
                @endauth
            </div>
        </div>
    </div>



    <!-- Search Bar -->
    <div class="container mx-auto p-6">
        <input type="text" id="searchInput" placeholder="Search Pokémon..."
            class="w-full p-3 border-4 border-black rounded-lg shadow-md focus:outline-none focus:border-red-600">
    </div>

    <!-- Pokémon Grid -->
    <div class="container mx-auto p-6 animate-fade-in">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6" >
            @foreach ($pokemons as $pokemon)
                        <div
                            class="pokemon-card bg-white border-4 border-black rounded-lg p-5 text-center shadow-lg shadow-black flex flex-col justify-between h-full 
                            transition-transform transform hover:scale-105 hover:shadow-xl duration-300 cursor-pointer">
                            <div>
                                <h2 class="text-2xl text-red-600 font-bold drop-shadow-md">{{ ucfirst(string: $pokemon->name) }}</h2>
                                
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
                        
                                <div class="border-4 border-black shadow-md h-40 w-40 mx-auto flex items-center justify-center">
                                    @php
                                        $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$pokemon->id}.gif";
                                        $imageUrl = $pokemon->image;
                                    @endphp
                                    <img src="{{ $threeDModelUrl }}" alt="{{ $pokemon->name }}"
                                        class="p-2 rounded-md animate-floating max-h-full max-w-full"
                                        onerror="this.onerror=null; this.src='{{ $imageUrl }}';" loading="lazy">
                                </div>
                                <p class="text-md mt-4"><strong>Height:</strong> {{ $pokemon->height }} m</p>
                                <p class="text-md"><strong>Weight:</strong> {{ $pokemon->weight }} kg</p>

                                <!-- <p class="text-md font-bold">Types:</p> -->
                                <p class="text-md font-bold">Abilities:</p>
                                <ul class="flex flex-wrap justify-center gap-2">
                                    @foreach ($pokemon->abilities as $ability)
                                        <li class="bg-black text-white px-3 py-1 rounded-lg">{{ ucfirst($ability->name) }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <p class="text-xl font-bold text-green-700 mt-3">$ {{ number_format($pokemon->price, 2) }}</p>
                            @if ($pokemon->quantity_available > 0)
                                <a href="{{ route('pokemon.show', ['id' => $pokemon->id, 'q' => $search]) }}"
                                class="bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 
                                transition-transform transform hover:scale-105 active:scale-95 duration-200">
                                Buy Now
                            </a>    
                            @else
                                <p class="text-lg font-bold text-red-600">Out of Stock</p>
                            
                            @endif
                            <!-- <p class="text-lg font-bold {{ $pokemon->quantity_available > 0 ? 'text-blue-600' : 'text-red-600' }}">
                                Stock:
                                {{ $pokemon->quantity_available > 0 ? $pokemon->quantity_available . ' left' : 'Out of Stock' }}
                            </p>

                            <a href="{{ route('pokemon.show', ['id' => $pokemon->id, 'q' => $search]) }}"
                                class="bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 
                                                                                                                                                transition-transform transform hover:scale-105 active:scale-95 duration-200">
                                Buy Now
                            </a> -->
                        </div>
            @endforeach
        </div>
    </div>

    <!-- Pagination -->
    <div
        class="fixed bottom-5 left-1/2 transform -translate-x-1/2 bg-white py-3 px-5 rounded-lg shadow-md border-4 border-black">
        <div class="flex justify-center space-x-3">
            {{ $pokemons->onEachSide(1)->links('vendor.pagination.tailwind') }}
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center p-5 bg-black text-white mt-10">
        <p>Gotta Buy 'Em All! | <a href="https://pokeapi.co/" target="_blank"
                class="text-yellow-400 hover:underline">PokéAPI</a></p>
    </div>




</body>

</html>