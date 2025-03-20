@extends('layouts.app')

@section('title', 'Show - PokéBay')

@section('content')

    <head>
        @vite('resources/css/showAnimation.css')
        @vite('resources/js/typeColors.js')
        @vite('resources/js/chart.js')
        @vite('resources/js/review.js')
        <script>
            window.pokemonId = {{ $pokemon->id ?? 'null' }};
        </script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    </head>

    <!-- Notification Section -->
    @if (session('success'))
        <div id="notification"
            class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-green-400 to-green-600 text-white px-8 py-4 rounded-xl shadow-2xl flex items-center space-x-3 animate-slide-down z-50">
            <!-- Checkmark Icon -->
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <!-- Notification Message -->
            <span class="text-lg font-semibold">{{ session('success') }}</span>
        </div>
        <script>
            // Automatically dismiss the notification after 3 seconds
            setTimeout(() => {
                const notification = document.getElementById('notification');
                if (notification) {
                    // Add fade-out animation
                    notification.classList.add('fade-out');
                    // Remove the element after the animation ends
                    setTimeout(() => {
                        notification.remove();
                    }, 600);
                }
            }, 3000); 
        </script>
    @endif

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8 min-h-screen">
        <div
            class="bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-lg rounded-2xl p-8 shadow-2xl border border-gray-700/50">
            <!-- Pokemon Name Header -->
            <h1
                class="text-4xl md:text-5xl font-bold text-center mb-6 text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-yellow-500 drop-shadow-lg animate-fade-in">
                {{ ucfirst($pokemon->name) }}
                <span class="text-lg md:text-xl text-gray-400">#{{ str_pad($pokemon->id, 3, '0', STR_PAD_LEFT) }}</span>
            </h1>

            <!-- Navigation Buttons -->
            <div class="flex justify-between mb-10 animate-fade-in" style="animation-delay: 0.2s">
                @if ($previousPokemon)
                    <a href="{{ route('pokemon.show', ['id' => $previousPokemon->id, 'q' => $search]) }}"
                        class="group bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white px-5 py-3 text-lg font-bold rounded-xl shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center space-x-2 border border-blue-500/50">
                        <span class="transform transition-transform group-hover:-translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </span>
                        <span>{{ ucfirst($previousPokemon->name) }}</span>
                    </a>
                @else
                    <span
                        class="bg-gray-700 text-gray-400 px-5 py-3 text-lg font-bold rounded-xl shadow-md cursor-not-allowed flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Previous</span>
                    </span>
                @endif

                @if ($nextPokemon)
                    <a href="{{ route('pokemon.show', ['id' => $nextPokemon->id, 'q' => $search]) }}"
                        class="group bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white px-5 py-3 text-lg font-bold rounded-xl shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center space-x-2 border border-blue-500/50">
                        <span>{{ ucfirst($nextPokemon->name) }}</span>
                        <span class="transform transition-transform group-hover:translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </a>
                @else
                    <span
                        class="bg-gray-700 text-gray-400 px-5 py-3 text-lg font-bold rounded-xl shadow-md cursor-not-allowed flex items-center space-x-2">
                        <span>Next</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                @endif
            </div>

            <!-- Pokémon Details Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <!-- Pokémon Image and Details -->
                <div class="flex flex-col items-center space-y-8 animate-bounce-in">
                    <!-- Pokémon Image -->
                    <div
                        class="w-64 h-64 p-2 bg-gradient-to-br from-gray-800 to-gray-700 rounded-full shadow-2xl flex justify-center items-center transform transition-transform duration-500 hover:scale-110 group">
                        <div
                            class="w-full h-full rounded-full overflow-hidden bg-gradient-to-br from-gray-700/50 to-gray-600/50 p-4 backdrop-blur-sm group-hover:from-gray-600/50 group-hover:to-gray-500/50 transition-all duration-500">
                            @php
                                $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$pokemon->id}.gif";
                                $imageUrl = $pokemon->image;
                            @endphp

                            @if (@getimagesize($threeDModelUrl))
                                <img class="w-full h-full object-contain filter drop-shadow-lg" src="{{ $threeDModelUrl }}"
                                    alt="{{ $pokemon->name }}">
                            @else
                                <img class="w-full h-full object-contain filter drop-shadow-lg" src="{{ $imageUrl }}"
                                    alt="{{ $pokemon->name }}">
                            @endif
                        </div>
                    </div>

                    <!-- Types -->
                    <div class="text-center animate-fade-in" style="animation-delay: 0.4s">
                        <p class="text-xl font-bold text-gray-300 mb-2">Types</p>
                        <ul class="flex flex-wrap justify-center gap-3">
                            @if ($pokemon->pokeType->firstType)
                                <li class="pokemon-type text-white px-5 py-2 rounded-xl text-lg font-medium transform transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                    data-type="{{ strtolower($pokemon->pokeType->firstType->name) }}">
                                    {{ ucfirst($pokemon->pokeType->firstType->name) }}
                                </li>
                            @endif
                            @if ($pokemon->pokeType->secondType)
                                <li class="pokemon-type text-white px-5 py-2 rounded-xl text-lg font-medium transform transition-all duration-300 hover:scale-110 hover:shadow-lg"
                                    data-type="{{ strtolower($pokemon->pokeType->secondType->name) }}">
                                    {{ ucfirst($pokemon->pokeType->secondType->name) }}
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Physical Attributes -->
                    <div class="grid grid-cols-2 gap-6 w-full max-w-xs animate-fade-in" style="animation-delay: 0.6s">
                        <div class="bg-gray-800/60 rounded-xl p-4 text-center border border-gray-700/50 shadow-lg">
                            <p class="text-gray-400 text-sm mb-1">Height</p>
                            <p class="text-2xl font-bold text-yellow-400">{{ $pokemon->height }} m</p>
                        </div>
                        <div class="bg-gray-800/60 rounded-xl p-4 text-center border border-gray-700/50 shadow-lg">
                            <p class="text-gray-400 text-sm mb-1">Weight</p>
                            <p class="text-2xl font-bold text-yellow-400">{{ $pokemon->weight }} kg</p>
                        </div>
                    </div>

                    <!-- Abilities -->
                    <div class="text-center w-full animate-fade-in" style="animation-delay: 0.8s">
                        <p class="text-xl font-bold text-gray-300 mb-2">Abilities</p>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach ($pokemon->abilities as $ability)
                                <div
                                    class="bg-gray-800/60 rounded-lg px-3 py-2 text-lg text-gray-200 hover:bg-gray-700/60 transition-colors border border-gray-700/50">
                                    {{ ucfirst($ability->name) }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Stats Chart -->
                <div class="bg-gray-800/40 rounded-2xl p-6 border border-gray-700/50 shadow-xl fade-in-scale"
                    id="statsChartContainer">
                    <div class="w-full h-80">
                        <canvas id="statsChart"></canvas>
                    </div>
                    <p id="totalStats" class="text-center text-lg font-bold mt-4 text-blue-400"></p>

                    <!-- Mini Stat Bars will be added here by JS -->
                </div>
            </div>

            <!-- Price, Stock, and Add to Cart Section -->
            <div class="mt-12 flex flex-col items-center">
                <!-- Price and Stock Label -->
                <div class="flex items-center justify-center gap-8 mb-6 animate-fade-in" style="animation-delay: 1s">
                    <div class="bg-gradient-to-r from-yellow-500 to-yellow-700 py-3 px-8 rounded-xl shadow-lg">
                        <p class="text-2xl font-bold text-white">$ {{ number_format($pokemon->price, 2) }}</p>
                    </div>

                    <div
                        class="py-3 px-6 rounded-xl shadow-lg {{ $pokemon->quantity_available > 0 ? 'bg-gradient-to-r from-green-500 to-green-700' : 'bg-gradient-to-r from-red-500 to-red-700' }}">
                        <p class="text-lg font-bold text-white">
                            {{ $pokemon->quantity_available > 0 ? $pokemon->quantity_available . ' in Stock' : 'Out of Stock' }}
                        </p>
                    </div>
                </div>

                <!-- Add to Cart Section -->
                <div class="w-full max-w-md bg-gray-800/50 rounded-2xl p-6 border border-gray-700/50 shadow-xl animate-fade-in"
                    style="animation-delay: 1.2s">
                    @auth
                        <form action="{{ route('cart.add', $pokemon->id) }}" method="POST" class="flex flex-col items-center">
                            @csrf
                            <!-- Ability Selection Dropdown -->
                            <div class="w-full mb-6">
                                <label for="ability" class="block text-lg font-semibold text-gray-300 mb-2">Select
                                    Ability:</label>
                                <select name="ability_id" id="ability"
                                    class="w-full bg-gray-700 text-white border-2 border-gray-600 rounded-lg px-4 py-3 text-lg font-medium shadow-md focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-300">
                                    @foreach ($pokemon->abilities as $ability)
                                        <option value="{{ $ability->id }}">{{ ucfirst($ability->name) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Add to Cart Button -->
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-yellow-400 to-yellow-600 hover:from-yellow-500 hover:to-yellow-700 text-gray-900 px-8 py-4 text-xl font-bold rounded-xl shadow-xl 
                                                                                                                         transition-all duration-300 transform hover:scale-105 border border-yellow-300/50 group overflow-hidden relative">
                                <span class="relative z-10 flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6 transform transition-transform group-hover:rotate-12" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Add to Cart
                                </span>
                                <span
                                    class="absolute inset-0 bg-gradient-to-r from-yellow-300 to-yellow-500 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-8 py-4 text-xl font-bold rounded-xl shadow-xl 
                                                                                                                    transition-all duration-300 transform hover:scale-105 border border-blue-400/50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Login to Add to Cart
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mt-12 w-full bg-gray-800/50 rounded-2xl p-6 border border-gray-700/50 shadow-xl animate-fade-in"
                id="reviews-container" style="animation-delay: 1.4s">
                <h2
                    class="text-2xl font-bold text-center mb-6 text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-blue-500">
                    Trainer Reviews
                </h2>


                <!-- Review Form for logged-in users -->
                <!-- show this section if user isOwned -->
                @if($isOwned)
                    @auth
                        <div class="mb-8 bg-gray-800/60 rounded-xl p-6 border border-gray-700/50 review-form-container">
                            <h3 class="text-xl font-semibold text-gray-300 mb-4 review-form-header">Share Your Experience</h3>
                            <form action="{{ route('pokemon.review.store', $pokemon->id) }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="pokemon_id" value="{{ $pokemon->id }}">

                                <!-- Rating Selection -->
                                <div>
                                    <label for="rating" class="block text-lg font-medium text-gray-300 mb-2">Rating (1-10)</label>
                                    <div class="flex items-center space-x-1">
                                        @for ($i = 1; $i <= 10; $i++)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="rating" value="{{ $i }}" class="sr-only peer" required>
                                                <span
                                                    class="inline-flex items-center justify-center w-8 h-8 text-xs font-semibold rounded-full 
                                                                                                                                        peer-checked:bg-yellow-500 peer-checked:text-gray-900 
                                                                                                                                        bg-gray-700 text-gray-400 hover:bg-gray-600 transition-colors rating-option">
                                                    {{ $i }}
                                                </span>
                                            </label>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Review Content -->
                                <div class="relative">
                                    <label for="content" class="block text-lg font-medium text-gray-300 mb-2">Your Review</label>
                                    <textarea id="content" name="content" rows="4" required
                                        class="w-full bg-gray-700 text-white border-2 border-gray-600 rounded-lg px-4 py-3 
                                                                                            text-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 
                                                                                            focus:border-transparent transition-all duration-300 review-textarea"></textarea>
                                </div>

                                <!-- Submit Button -->
                                <div class="flex gap-4">
                                    <button type="button" id="preview-button"
                                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 text-lg font-semibold rounded-xl shadow-xl transition-all duration-300 mr-4">
                                        Preview
                                    </button>
                                    <button type="submit"
                                        class="bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 
                                                                                            text-white px-6 py-3 text-lg font-semibold rounded-xl shadow-xl 
                                                                                            transition-all duration-300 transform hover:scale-105 border border-blue-400/50 review-submit-btn">
                                        Submit Review
                                    </button>
                                </div>

                                <!-- Preview container -->
                                <div
                                    class="review-preview bg-gray-800/60 rounded-xl p-5 border border-gray-700/50 shadow-lg mt-4 hidden">
                                    <h4 class="text-lg font-semibold text-gray-300 mb-2">Preview:</h4>
                                    <div class="preview-content text-gray-200"></div>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="mb-8 bg-gray-800/60 rounded-xl p-6 border border-gray-700/50 text-center">
                            <p class="text-gray-300 text-lg mb-4">Want to share your experience with {{ ucfirst($pokemon->name) }}?
                            </p>
                            <a href="{{ route('login') }}"
                                class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 
                                                                                    text-white px-6 py-3 text-lg font-semibold rounded-xl shadow-xl 
                                                                                    transition-all duration-300 transform hover:scale-105 border border-blue-400/50">
                                Login to Write a Review
                            </a>
                        </div>
                    @endauth
                @endif

                <!-- Reviews Header -->
                <h3 class="text-xl font-semibold text-gray-300 mb-4">{{ $pokemon->reviews->count() }} Reviews</h3>

                <!-- Existing Reviews -->
                <div class="space-y-6">
                    @forelse($pokemon->reviews->sortByDesc('created_at') as $review)
                        <div class="bg-gray-800/60 rounded-xl p-5 border border-gray-700/50 shadow-lg review-item">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="bg-yellow-500 text-gray-900 font-bold px-3 py-1 rounded-lg">{{ $review->rating }}/10</span>
                                        <span class="text-gray-300 font-medium">{{ $review->user->name }}</span>
                                    </div>
                                    <p class="text-gray-400 text-sm">{{ $review->created_at->diffForHumans() }}</p>
                                </div>

                                @if(Auth::check() && Auth::id() == $review->user_id)
                                    <div class="flex gap-2">
                                        <button
                                            onclick="showEditForm('{{ $review->id }}', '{{ addslashes($review->content) }}', {{ $review->rating }})"
                                            class="text-blue-400 hover:text-blue-300 transition-all duration-300 review-action-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form
                                            action="{{ route('pokemon.review.destroy', ['pokemon' => $pokemon->id, 'review' => $review->id]) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this review?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-400 hover:text-red-300 transition-all duration-300 review-action-btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            <p class="text-gray-200 text-lg review-content" id="review-content-{{ $review->id }}">
                                {{ $review->content }}
                            </p>

                            <!-- Hidden Edit Form (will be shown via JS) -->
                            <div id="edit-form-{{ $review->id }}" class="hidden mt-4 pt-4 border-t border-gray-700">
                                <form
                                    action="{{ route('pokemon.review.update', ['pokemon' => $pokemon->id, 'review' => $review->id]) }}"
                                    method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <!-- Rating Selection -->
                                    <div>
                                        <label class="block text-lg font-medium text-gray-300 mb-2">Rating (1-10)</label>
                                        <div class="flex items-center space-x-1">
                                            @for ($i = 1; $i <= 10; $i++)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="rating" value="{{ $i }}"
                                                        class="sr-only peer rating-input-{{ $review->id }}">
                                                    <span
                                                        class="inline-flex items-center justify-center w-8 h-8 text-xs font-semibold rounded-full 
                                                                                                                                peer-checked:bg-yellow-500 peer-checked:text-gray-900 
                                                                                                                                bg-gray-700 text-gray-400 hover:bg-gray-600 transition-colors rating-option">
                                                        {{ $i }}
                                                    </span>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>

                                    <!-- Edit Content -->
                                    <div>
                                        <label class="block text-lg font-medium text-gray-300 mb-2">Your Review</label>
                                        <textarea name="content" rows="4" required
                                            class="w-full bg-gray-700 text-white border-2 border-gray-600 rounded-lg px-4 py-3 
                                                                                    text-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 
                                                                                    focus:border-transparent transition-all duration-300 edit-content-{{ $review->id }}"></textarea>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="flex justify-end space-x-3">
                                        <button type="button" onclick="hideEditForm('{{ $review->id }}')"
                                            class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                            Cancel
                                        </button>
                                        <button type="submit"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                            Update Review
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-gray-800/60 rounded-xl p-5 border border-gray-700/50 text-center">
                            <p class="text-gray-400 text-lg">No reviews yet for {{ ucfirst($pokemon->name) }}. Be the first to
                                share your experience!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

@endsection