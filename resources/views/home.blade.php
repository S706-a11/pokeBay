@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <head>
        @vite('resources/css/homeAnimation.css')
        @vite('resources/js/scrollPoke.js')
    </head>
    
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-gray-900 to-gray-800 py-32 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 w-full h-full opacity-10 animate-move-background bg-repeat bg-[length:400px_400px]"
            style="background-image: url('{{ asset('images/pokeball-pattern1.svg') }}');">
        </div>
        <div class="container mx-auto text-center relative z-10">
            <h1 class="text-6xl font-bold mb-6 text-white animate-fade-in-down">
                Welcome to <span class="text-yellow-400">PokeBay</span>
            </h1>
            <p class="text-xl text-gray-300 mb-8 animate-fade-in-down animate-delay-200">
                The ultimate Pokémon marketplace.
            </p>
            <a href="{{ route('pokemons.index') }}"
                class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold py-3 px-8 rounded-lg shadow-lg hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105 animate-fade-in-up animate-delay-400">
                Explore Pokemons
            </a>
        </div>
    </section>

    <!-- Pokémon Scroll Section -->
    <section class="bg-gray-900 py-16">
        <div class="container mx-auto">
            <h2 class="text-4xl font-bold text-center mb-12 text-white animate-fade-in-down">
                Featured Pokémon
            </h2>
            <div class="relative">
                <!-- Pokémon Cards Scroll Container -->
                <div id="pokemonScroll"
                    class="flex overflow-x-auto scroll-smooth space-x-6 p-6 scrollbar-hide snap-x snap-mandatory cursor-grab transition-all duration-300 ease-in-out">
                    <!-- Cards will be loaded here -->
                    <div id="scrollEndObserver"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="bg-gray-800 py-20">
        <div class="container mx-auto">
            <h2 class="text-4xl font-bold text-center mb-16 text-white animate-fade-in-down">
                Features
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="text-center bg-gray-700 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow transform hover:-translate-y-2 animate-fade-in-up animate-delay-200">
                    <div class="inline-block bg-yellow-400 p-4 rounded-full mb-6">
                        <i class="fas fa-shopping-cart text-3xl text-gray-900"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-white">Buy Pokémon</h3>
                    <p class="text-gray-300">Find and purchase your favorite Pokémon.</p>
                </div>
                <!-- Feature 2 -->
                <div
                    class="text-center bg-gray-700 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow transform hover:-translate-y-2 animate-fade-in-up animate-delay-400">
                    <div class="inline-block bg-yellow-400 p-4 rounded-full mb-6">
                        <i class="fas fa-coins text-3xl text-gray-900"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-white">Sell Pokémon</h3>
                    <p class="text-gray-300">List your Pokémon for sale and earn rewards.</p>
                </div>
                <!-- Feature 3 -->
                <div
                    class="text-center bg-gray-700 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow transform hover:-translate-y-2 animate-fade-in-up animate-delay-600">
                    <div class="inline-block bg-yellow-400 p-4 rounded-full mb-6">
                        <i class="fas fa-exchange-alt text-3xl text-gray-900"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-white">Trade Pokémon</h3>
                    <p class="text-gray-300">Trade Pokémon with other trainers.</p>
                </div>
            </div>
        </div>
    </section>


@endsection