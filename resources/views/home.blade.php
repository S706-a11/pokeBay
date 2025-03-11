<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gray-900 py-20">
        <div class="container mx-auto text-center">
            <h1 class="text-5xl font-bold mb-4">Welcome to PokeBay</h1>
            <p class="text-xl mb-8">The ultimate Pokémon marketplace.</p>
            <a href="{{ route('pokemons.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg">
                Explore Pokemons
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="bg-gray-800 py-16">
        <div class="container mx-auto">
            <h2 class="text-3xl font-bold text-center mb-12">Features</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4">Buy Pokémon</h3>
                    <p>Find and purchase your favorite Pokémon.</p>
                </div>
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4">Sell Pokémon</h3>
                    <p>List your Pokémon for sale and earn rewards.</p>
                </div>
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4">Trade Pokémon</h3>
                    <p>Trade Pokémon with other trainers.</p>
                </div>
            </div>
        </div>
    </section>
@endsection