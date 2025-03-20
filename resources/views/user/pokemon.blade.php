@extends('layouts.app')

@section('title', 'My Collection - PokéBay')

@section('content')
    <!-- Pokémon Collection -->
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-yellow-400 via-red-500 to-purple-600 inline-block text-transparent bg-clip-text mb-2">My Pokémon Collection</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-600 mx-auto rounded-full"></div>
        </div>
        
        @if ($pokemons->count() > 0)
            <!-- Collection Stats -->
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-4 mb-8 shadow-lg">
                <div class="flex flex-wrap justify-center gap-4 md:gap-10">
                    <div class="text-center p-2">
                        <p class="text-gray-400 text-sm font-medium">Collection Size</p>
                        <p class="text-2xl font-bold text-white">{{ $pokemons->count() }}</p>
                    </div>
                    <div class="text-center p-2">
                        <p class="text-gray-400 text-sm font-medium">Total Pokémon</p>
                        <p class="text-2xl font-bold text-white">{{ $pokemons->sum('quantity') }}</p>
                    </div>
                    <div class="text-center p-2">
                        <p class="text-gray-400 text-sm font-medium">Types</p>
                        <p class="text-2xl font-bold text-white">{{ $pokemons->unique('pokemon.pokeType.firstType.name')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Pokémon Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 ">
                @foreach ($pokemons as $pokemon)
                    <div class="bg-gradient-to-b from-gray-800 to-gray-900 rounded-2xl overflow-hidden shadow-lg border border-gray-700 group hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <!-- Card Header with Types -->
                        <div class="bg-gradient-to-r from-indigo-900 to-purple-900 px-4 py-2 flex justify-between items-center">
                            <div class="flex gap-1">
                                @if ($pokemon->pokemon->pokeType->firstType)
                                    <span class="pokemon-type px-2 py-1 rounded-full text-white text-xs font-medium"
                                        data-type="{{ strtolower($pokemon->pokemon->pokeType->firstType->name) }}">
                                        {{ ucfirst($pokemon->pokemon->pokeType->firstType->name) }}
                                    </span>
                                @endif
                                @if ($pokemon->pokemon->pokeType->secondType)
                                    <span class="pokemon-type px-2 py-1 rounded-full text-white text-xs font-medium"
                                        data-type="{{ strtolower($pokemon->pokemon->pokeType->secondType->name) }}">
                                        {{ ucfirst($pokemon->pokemon->pokeType->secondType->name) }}
                                    </span>
                                @endif
                            </div>
                            <div class="bg-gray-900 rounded-full h-6 w-6 flex items-center justify-center">
                                <div class="h-3 w-3 rounded-full bg-red-500 border border-white"></div>
                            </div>
                        </div>

                        <!-- Pokémon Image with Background -->
                        <a class="relative p-6 flex justify-center items-center" href="{{ route('pokemons.index', $pokemon->pokemon->id) }}">
                            <div class="absolute inset-0 opacity-10 bg-center bg-no-repeat bg-contain" 
                                style="background-image: url('{{ asset('images/pokeball-bg.png') }}')"></div>
                            @php
                                $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$pokemon->pokemon->id}.gif";
                                $imageUrl = $pokemon->pokemon->image;
                            @endphp
                            <img class="w-40 h-40 object-contain transform transition-transform group-hover:scale-110 z-10"
                                src="{{ @getimagesize($threeDModelUrl) ? $threeDModelUrl : $imageUrl }}"
                                alt="{{ $pokemon->pokemon->name }}">    
                        </a>
                        
                        <!-- Pokémon Details -->
                        <div class="p-4 bg-gray-900 border-t border-gray-800">
                            <h3 class="text-xl font-bold text-center bg-gradient-to-r from-yellow-400 to-yellow-300 text-transparent bg-clip-text">
                                {{ ucfirst($pokemon->pokemon->name) }}
                            </h3>
                            
                            <div class="mt-3 flex flex-col gap-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400 text-sm">Ability</span>
                                    <span class="text-white font-medium bg-gray-800 px-3 py-1 rounded-lg text-sm">
                                        {{ $pokemon->ability->name ?? 'Unknown' }}
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400 text-sm">Quantity</span>
                                    <span class="text-green-400 font-bold bg-gray-800 px-3 py-1 rounded-lg text-sm">
                                        {{ $pokemon->quantity }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="mt-4 flex gap-2">
                                <form action="{{ route('user.pokemon.delete', $pokemon->id) }}" method="POST" class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-4 py-2 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Release
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-8 text-center max-w-2xl mx-auto shadow-xl border border-gray-700">
                <div class="mb-6">
                    <svg class="w-20 h-20 mx-auto text-gray-600" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm0-6a2 2 0 100-4 2 2 0 000 4z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-yellow-400 mb-3">Your collection is empty!</h2>
                <p class="text-gray-300 mb-6">You don't own any Pokémon yet. Visit our shop to catch your first Pokémon!</p>
                <a href="{{ route('pokemons.index') }}"
                    class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-200 transform hover:scale-105 font-medium">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Browse PokéShop
                    </div>
                </a>
            </div>
        @endif
    </div>

    <style>
        /* Pokémon Type Colors */
        .pokemon-type[data-type="normal"] { background-color: #A8A878; }
        .pokemon-type[data-type="fire"] { background-color: #F08030; }
        .pokemon-type[data-type="water"] { background-color: #6890F0; }
        .pokemon-type[data-type="grass"] { background-color: #78C850; }
        .pokemon-type[data-type="electric"] { background-color: #F8D030; }
        .pokemon-type[data-type="ice"] { background-color: #98D8D8; }
        .pokemon-type[data-type="fighting"] { background-color: #C03028; }
        .pokemon-type[data-type="poison"] { background-color: #A040A0; }
        .pokemon-type[data-type="ground"] { background-color: #E0C068; }
        .pokemon-type[data-type="flying"] { background-color: #A890F0; }
        .pokemon-type[data-type="psychic"] { background-color: #F85888; }
        .pokemon-type[data-type="bug"] { background-color: #A8B820; }
        .pokemon-type[data-type="rock"] { background-color: #B8A038; }
        .pokemon-type[data-type="ghost"] { background-color: #705898; }
        .pokemon-type[data-type="dark"] { background-color: #705848; }
        .pokemon-type[data-type="dragon"] { background-color: #7038F8; }
        .pokemon-type[data-type="steel"] { background-color: #B8B8D0; }
        .pokemon-type[data-type="fairy"] { background-color: #F0B6BC; }
    </style>
@endsection