@extends('layouts.app')

@section('title', 'My-pokemons - PokéBay')

@section('content')

    <!-- Pokémon List -->
    <div class="container mx-auto p-6">
        @if ($pokemons->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($pokemons as $pokemon)
                    <div
                        class="bg-gray-800 p-6 rounded-lg shadow-xl border-4 border-black transform transition-transform hover:scale-105">
                        <!-- Pokémon Image -->
                        <div class="flex justify-center">
                            @php
                                $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$pokemon->pokemon->id}.gif";
                                $imageUrl = $pokemon->pokemon->image;
                            @endphp
                            <img class="w-32 h-32 object-contain"
                                src="{{ @getimagesize($threeDModelUrl) ? $threeDModelUrl : $imageUrl }}"
                                alt="{{ $pokemon->pokemon->name }}">
                        </div>

                        <!-- Pokémon Details -->
                        <h3 class="text-2xl font-bold text-yellow-400 text-center mt-4">{{ ucfirst($pokemon->pokemon->name) }}</h3>
                        <div class="flex justify-center gap-2 mt-2">
                            @if ($pokemon->pokemon->pokeType->firstType)
                                <span class="pokemon-type px-4 py-1 rounded-full text-white font-bold text-sm"
                                    data-type="{{ strtolower($pokemon->pokemon->pokeType->firstType->name) }}">
                                    {{ ucfirst($pokemon->pokemon->pokeType->firstType->name) }}
                                </span>
                            @endif
                            @if ($pokemon->pokemon->pokeType->secondType)
                                <span class="pokemon-type px-4 py-1 rounded-full text-white font-bold text-sm"
                                    data-type="{{ strtolower($pokemon->pokemon->pokeType->secondType->name) }}">
                                    {{ ucfirst($pokemon->pokemon->pokeType->secondType->name) }}
                                </span>
                            @endif
                        </div>
                        <p class="text-center text-lg text-green-400 mt-2">Ability: <span
                                class="font-semibold">{{ $pokemon->ability->name ?? 'Unknown' }}</span></p>
                        <p class="text-center text-lg text-green-500 font-bold mt-1">Quantity: {{ $pokemon->quantity }}</p>

                        <!-- Delete Button -->
                        <form action="{{ route('user.pokemon.delete', $pokemon->id) }}" method="POST"
                            class="mt-4 flex justify-center">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center">
                <p class="text-2xl font-bold text-yellow-400">You don't own any Pokémon yet.</p>
                <a href="{{ route('pokemons.index') }}"
                    class="bg-blue-600 text-white px-6 py-3 text-lg font-bold rounded-lg shadow-md hover:bg-blue-700 transition-transform transform hover:scale-105 mt-6 inline-block">
                    <i class="fas fa-shopping-cart"></i> Return to Shop
                </a>
            </div>
        @endif
    </div>

@endsection