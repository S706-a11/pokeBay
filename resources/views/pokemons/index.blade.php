@extends('layouts.app')

@section('title', 'Pokémons - PokéBay')

@section('content')

    <head>
        @vite('resources/css/indexAnimation.css')
        @vite('resources/js/search.js')
        @vite('resources/js/typeColors.js')
        @vite('resources/js/pokemon_index_promotion.js')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>


    <!-- Hero Banner -->
    <div class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="grid-pattern" width="10" height="10" patternUnits="userSpaceOnUse">
                        <path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,215,0,0.2)" stroke-width="0.5"></path>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-pattern)"></rect>
            </svg>
        </div>

        <div class="container mx-auto px-4 py-12 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <h1
                    class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 mb-4">
                    Pokémon Collection
                </h1>
                <p class="text-gray-300 text-lg mb-8">
                    Discover and collect your favorite Pokémon from across the regions
                </p>

                <form id="pokemonSearchForm" action="{{ route('pokemons.index') }}" method="GET"
                    class="relative max-w-2xl mx-auto mb-2">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <i class="fas fa-search text-yellow-400"></i>
                    </div>
                    <input type="text" id="searchInput" name="q" placeholder="Search by name, type, or ability..."
                        class="w-full p-4 pl-12 pr-12 border-2 border-gray-700 rounded-full bg-gray-800/70 backdrop-blur-sm text-white focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30 transition-all shadow-xl"
                        value="{{ $search ?? '' }}">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                        <button type="submit" class="text-yellow-400 hover:text-yellow-300 transition-colors mr-2">
                            <i class="fas fa-search"></i>
                        </button>
                        <button type="button" class="text-gray-400 hover:text-yellow-400 transition-colors filter-button">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </form>

                <!-- Search Tags (optional feature) -->
                <div class="flex flex-wrap justify-center gap-2 text-sm mb-2">
                    <span
                        class="bg-gray-700/70 text-gray-300 hover:bg-yellow-400 hover:text-gray-900 px-3 py-1 rounded-full cursor-pointer transition-colors search-tag"
                        data-search="Popular">Popular</span>
                    <span
                        class="bg-gray-700/70 text-gray-300 hover:bg-yellow-400 hover:text-gray-900 px-3 py-1 rounded-full cursor-pointer transition-colors search-tag"
                        data-search="Fire">Fire</span>
                    <span
                        class="bg-gray-700/70 text-gray-300 hover:bg-yellow-400 hover:text-gray-900 px-3 py-1 rounded-full cursor-pointer transition-colors search-tag"
                        data-search="Water">Water</span>
                    <span
                        class="bg-gray-700/70 text-gray-300 hover:bg-yellow-400 hover:text-gray-900 px-3 py-1 rounded-full cursor-pointer transition-colors search-tag"
                        data-search="Starters">Starters</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pokémon Grid -->
    <section class="bg-gradient-to-b from-gray-900 to-gray-800 py-12 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @if($pokemons->isEmpty())
                    <div class="col-span-full py-16 text-center">
                        <div class="text-6xl mb-4">😕</div>
                        <h3 class="text-2xl font-bold text-yellow-400 mb-2">No Pokémon Found</h3>
                        <p class="text-gray-400">Try a different search term or filter</p>
                        <a href="{{ route('pokemons.index') }}"
                            class="mt-4 inline-block bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                            Clear Search
                        </a>
                    </div>
                @else
                    @foreach ($pokemons as $pokemon)
                        <div class="group">
                            <div
                                class="relative bg-gradient-to-br from-gray-800 to-gray-700 rounded-2xl p-5 shadow-xl hover:shadow-2xl hover:shadow-yellow-400/10 transition-all duration-300 transform hover:-translate-y-2 overflow-hidden code-float-{{ ($loop->index % 3) + 1 }}">
                                <!-- Pokémon Card Background Texture -->
                                <div
                                    class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1IiBoZWlnaHQ9IjUiPgo8cmVjdCB3aWR0aD0iNSIgaGVpZ2h0PSI1IiBmaWxsPSIjMjIyIj48L3JlY3Q+CjxwYXRoIGQ9Ik0wIDVMNSAwWk02IDRMNCA2Wk0tMSAxTDEgLTFaIiBzdHJva2U9IiMzMzMiIHN0cm9rZS13aWR0aD0iMSI+PC9wYXRoPgo8L3N2Zz4=')] opacity-10">
                                </div>

                                <!-- Pokémon Number Badge -->
                                <div
                                    class="absolute top-3 right-3 bg-gray-900/80 text-yellow-400 text-xs font-bold py-1 px-2 rounded-full backdrop-blur-sm z-50">
                                    #{{ str_pad($pokemon->id, 3, '0', STR_PAD_LEFT) }}
                                </div>

                                <!-- Pokémon Image Container -->
                                <div
                                    class="relative mx-auto mb-3 w-full aspect-square flex items-center justify-center bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl overflow-hidden group-hover:from-gray-700/80 group-hover:to-gray-700/30 transition-all duration-300">
                                    <!-- Subtle Pokeball Background -->
                                    <div class="absolute inset-0 opacity-10 flex items-center justify-center">
                                        <div class="w-3/4 h-3/4 border-[8px] border-gray-500/30 rounded-full flex items-center">
                                            <div class="w-full h-1/2 border-b-[8px] border-gray-500/30"></div>
                                        </div>
                                    </div>
                                    <!-- Pokémon Image - Notice we keep the original animate-floating class here -->
                                    <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{{ $pokemon->id }}.gif"
                                        alt="{{ $pokemon->name }}"
                                        class="h-24 w-24 z-10 transform group-hover:scale-110 transition-transform duration-500 animate-floating"
                                        onerror="this.onerror=null; this.src='{{ $pokemon->image }}';" loading="lazy">
                                </div>

                                <!-- Pokémon Name -->
                                <h3
                                    class="text-xl font-bold text-center text-white group-hover:text-yellow-300 transition-colors mb-3">
                                    {{ ucfirst($pokemon->name) }}
                                </h3>

                                <!-- Pokémon Types -->
                                <div class="flex justify-center gap-2 mb-4">
                                    @if ($pokemon->pokeType && $pokemon->pokeType->firstType)
                                        <span class="pokemon-type text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm"
                                            data-type="{{ strtolower($pokemon->pokeType->firstType->name) }}">
                                            {{ ucfirst($pokemon->pokeType->firstType->name) }}
                                        </span>
                                    @endif
                                    @if ($pokemon->pokeType && $pokemon->pokeType->secondType)
                                        <span class="pokemon-type text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm"
                                            data-type="{{ strtolower($pokemon->pokeType->secondType->name) }}">
                                            {{ ucfirst($pokemon->pokeType->secondType->name) }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Pokémon Stats (compact design) -->
                                <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-gray-300 mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-ruler-vertical text-yellow-400 mr-2 w-4"></i>
                                        <span>{{ $pokemon->height }} m</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-weight text-yellow-400 mr-2 w-4"></i>
                                        <span>{{ $pokemon->weight }} kg</span>
                                    </div>
                                </div>

                                <!-- Pokémon Abilities -->
                                <div class="mb-5">
                                    <p class="text-xs uppercase tracking-wide font-semibold text-gray-400 mb-2">Abilities</p>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($pokemon->abilities as $ability)
                                            <div class="bg-gray-700/60 text-gray-300 text-xs px-2 py-1 rounded-md">
                                                {{ ucfirst($ability->name) }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Price and Buy Button -->
                                <div class="mt-auto">
                                    <div class="flex items-center justify-between mb-3">
                                        <p class="text-xl font-bold text-yellow-400">$ {{ number_format($pokemon->price, 2) }}</p>
                                        @if ($pokemon->quantity_available > 0)
                                            <span class="text-xs bg-green-500/20 text-green-400 px-2 py-1 rounded-full">
                                                In Stock
                                            </span>
                                        @else
                                            <span class="text-xs bg-red-500/20 text-red-400 px-2 py-1 rounded-full">
                                                Sold Out
                                            </span>
                                        @endif
                                    </div>

                                    @if ($pokemon->quantity_available > 0)
                                        <a href="{{ route('pokemon.show', ['id' => $pokemon->id, 'q' => $search]) }}"
                                            class="relative w-full inline-flex items-center justify-center overflow-hidden text-sm font-medium text-white rounded-lg group bg-gradient-to-br from-red-600 to-red-500 group-hover:from-red-500 group-hover:to-red-600 hover:text-white focus:ring-4 focus:outline-none focus:ring-red-300/50 shadow-lg py-3 transition-all">
                                            <span
                                                class="relative px-5 py-1 transition-all ease-in duration-200 bg-gray-900/30 rounded-md group-hover:bg-opacity-0">
                                                <i class="fas fa-shopping-cart mr-2"></i> Buy Now
                                            </span>
                                        </a>
                                    @else
                                        <button disabled
                                            class="w-full bg-gray-700 text-gray-400 px-5 py-3 rounded-lg cursor-not-allowed">
                                            Out of Stock
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>


    <!-- Promotion Codes Section -->
    <section class="bg-gradient-to-b from-gray-900 to-gray-800 py-12 px-4">
        <div class="container mx-auto">
            <h2 class="text-3xl font-bold text-yellow-400 mb-6 text-center">Collect Promotion Codes</h2>
            <p class="text-gray-300 text-lg mb-6 text-center">Collect these codes to get discounts on your purchases!</p>

            <!-- Promotion Control Panel -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <!-- Search Bar -->
                <div class="w-full md:w-1/3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-search text-yellow-400"></i>
                        </div>
                        <input type="text" id="promotionSearchInput" placeholder="Search promotion codes..."
                            class="w-full p-3 pl-12 border-2 border-gray-700 rounded-full bg-gray-800/70 backdrop-blur-sm text-white focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30 transition-all shadow-xl">
                    </div>
                </div>

                <!-- Filter Buttons -->
                <div class="flex flex-wrap justify-center gap-2">
                    <button class="promotion-category-btn bg-yellow-400 text-gray-900 px-4 py-2 rounded-lg font-medium"
                        data-category="all">All</button>
                    <button
                        class="promotion-category-btn bg-gray-700 text-gray-300 px-4 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors"
                        data-category="new">New</button>
                    <button
                        class="promotion-category-btn bg-gray-700 text-gray-300 px-4 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors"
                        data-category="ending-soon">Ending Soon</button>
                </div>

                <!-- View Toggle -->
                <div class="flex border border-gray-700 rounded-lg overflow-hidden">
                    <button class="promotion-view-btn px-3 py-2 bg-yellow-400 text-gray-900" data-view="grid">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button
                        class="promotion-view-btn px-3 py-2 bg-gray-700 text-gray-400 hover:bg-gray-600 transition-colors"
                        data-view="compact">
                        <i class="fas fa-th"></i>
                    </button>
                </div>
            </div>

            <!-- Regular Grid View (Default) -->
            <div id="promotions-grid-view" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($promotions as $index => $promotion)
                    <div class="promotion-card group {{ $index >= 8 ? 'hidden initial-hidden' : '' }}"
                        data-category="{{ $promotion->is_new ? 'new' : '' }} {{ \Carbon\Carbon::parse($promotion->expires_at)->diffInDays(now()) <= 7 ? 'ending-soon' : '' }}"
                        data-code="{{ $promotion->code }}" data-description="{{ $promotion->description }}">
                        <div
                            class="relative bg-gradient-to-br from-gray-800 to-gray-700 rounded-2xl p-5 shadow-xl hover:shadow-2xl hover:shadow-yellow-400/10 transition-all duration-300 transform hover:-translate-y-2 overflow-hidden code-float-{{ ($index % 3) + 1 }}">
                            <!-- Promotion Code Background Texture -->
                            <div class="absolute inset-0 bg-[url('{{ asset('path-to-texture.svg') }}')] opacity-10"></div>

                            <!-- Promotion Code Details -->
                            <div class="relative z-10">
                                <h3
                                    class="text-xl font-bold text-center text-white group-hover:text-yellow-300 transition-colors mb-3">
                                    {{ $promotion->code }}
                                </h3>
                                <p class="text-gray-300 text-center mb-4 promotion-description">
                                    {{ $promotion->description }}
                                </p>
                                <div class="text-sm text-gray-400 text-center mb-4">
                                    Valid until: {{ \Carbon\Carbon::parse($promotion->expires_at)->format('M d, Y') }}
                                </div>

                                <!-- Badge for new or ending soon -->
                                @if($promotion->is_new)
                                    <div
                                        class="absolute top-3 left-3 bg-green-500/20 text-green-400 text-xs px-2 py-1 rounded-full">
                                        New</div>
                                @endif
                                @if(\Carbon\Carbon::parse($promotion->expires_at)->diffInDays(now()) <= 7)
                                    <div class="absolute top-3 right-3 bg-red-500/20 text-red-400 text-xs px-2 py-1 rounded-full">
                                        Ending Soon</div>
                                @endif

                                    
                                <!-- Collect Button -->
                                @php
    $hasCollected = auth()->check() && optional(auth()->user()->promotions)->contains($promotion->id);
    $hasUsed = auth()->check() && optional(auth()->user()->promotionUsages)->contains('promotion_id', $promotion->id);
    $hasRunOut = $promotion->usage_limit > 0 && $promotion->times_used >= $promotion->usage_limit;
@endphp

@if ($hasUsed)
    <!-- Button for already used promotions -->
    <button
        type="button"
        disabled
        class="w-full bg-red-500 text-white px-5 py-3 rounded-lg cursor-not-allowed collect-promotion-button used"
        data-promotion-code="{{ $promotion->code }}"
    >
        Used
    </button>
@elseif ($hasCollected)
    <!-- Button for already collected promotions -->
    <button
        type="button"
        disabled
        class="w-full bg-gray-700 text-gray-400 px-5 py-3 rounded-lg cursor-not-allowed collect-promotion-button processing"
        data-promotion-code="{{ $promotion->code }}"
        data-processing="true"
    >
        Collected
    </button>
@elseif ($hasRunOut)
    <!-- Button for promotions that have run out -->
    <button
        type="button"
        disabled
        class="w-full bg-gray-700 text-gray-400 px-5 py-3 rounded-lg cursor-not-allowed collect-promotion-button run-out"
        data-promotion-code="{{ $promotion->code }}"
    >
        Run Out
    </button>
@else
    <!-- Button for collectable promotions -->
    <form id="collect-promotion-form-{{ $promotion->code }}"
          action="{{ route('promotions.collect', ['code' => $promotion->code]) }}"
          method="POST">
        @csrf
        <button
            type="submit"
            class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold px-5 py-3 rounded-lg transition-colors collect-promotion-button"
            data-promotion-code="{{ $promotion->code }}"
        >
            Collect Code
        </button>
    </form>
@endif

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-400 py-12">
                        No active promotions available.
                    </div>
                @endforelse
            </div>

            <!-- Compact Grid View (Hidden by default) -->
            <div id="promotions-compact-view"
                class="hidden grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @forelse ($promotions as $index => $promotion)
                    <div class="promotion-compact-card group"
                        data-category="{{ $promotion->is_new ? 'new' : '' }} {{ \Carbon\Carbon::parse($promotion->expires_at)->diffInDays(now()) <= 7 ? 'ending-soon' : '' }}"
                        data-code="{{ $promotion->code }}" data-description="{{ $promotion->description }}">
                        <div
                            class="relative bg-gradient-to-br from-gray-800 to-gray-700 rounded-xl p-3 shadow-lg hover:shadow-xl hover:shadow-yellow-400/10 transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                            <!-- Simple background -->
                            <div class="absolute inset-0 bg-[url('{{ asset('path-to-texture.svg') }}')] opacity-10"></div>

                            <!-- Compact Content -->
                            <div class="relative z-10">
                                <h3
                                    class="text-base font-bold text-center text-white group-hover:text-yellow-300 transition-colors mb-1">
                                    {{ $promotion->code }}
                                </h3>
                                <div class="text-xs text-gray-400 text-center mb-2">
                                    Expires: {{ \Carbon\Carbon::parse($promotion->expires_at)->format('M d') }}
                                </div>

                                <!-- Compact Button -->
                                @if (auth()->check() && optional(auth()->user()->promotions)->contains($promotion->id))
                                    <button disabled
                                        class="w-full bg-gray-700 text-gray-400 px-2 py-1 text-xs rounded cursor-not-allowed">
                                        Collected
                                    </button>
                                @else
                                    <form id="collect-promotion-compact-form-{{ $promotion->code }}"
                                        action="{{ route('promotions.collect', ['code' => $promotion->code]) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold px-2 py-1 text-xs rounded transition-colors collect-promotion-button"
                                            data-promotion-code="{{ $promotion->code }}">
                                            Collect
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-400 py-12">
                        No active promotions available.
                    </div>
                @endforelse
            </div>

            <!-- Show More Button (only visible when needed) -->
            <div class="text-center mt-8" id="show-more-container">
                <button id="show-more-promotions"
                    class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition">
                    <span class="show-text">Show More Codes</span>
                    <span class="hide-text hidden">Show Less</span>
                    <i class="fas fa-chevron-down ml-2 show-icon"></i>
                    <i class="fas fa-chevron-up ml-2 hide-icon hidden"></i>
                </button>
            </div>
        </div>
    </section>



    <!-- Enhanced Pagination -->
    <div class="bg-gray-800 py-10">
        <div class="container mx-auto">
            <div class="flex justify-center">
                {{ $pokemons->onEachSide(1)->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Add event listeners to all "Collect Code" buttons
            document.querySelectorAll('.collect-promotion-button').forEach(button => {
                button.addEventListener('click', async function (event) {
                    event.preventDefault(); // Prevent the default form submission

                    const form = document.getElementById(`collect-promotion-form-${this.dataset.promotionCode}`);
                    const url = form.action;
                    const formData = new FormData(form);

                    try {
                        // Send the AJAX request
                        const response = await fetch(url, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}', // Include CSRF token
                                'Accept': 'application/json', // Expect JSON response
                            },
                        });

                        // Parse the JSON response
                        const data = await response.json();

                        if (data.success) {
                            // Update the button to show "Collected"
                            button.disabled = true;
                            button.textContent = 'Collected';
                            button.classList.remove('bg-yellow-400', 'hover:bg-yellow-500');
                            button.classList.add('bg-gray-700', 'text-gray-400', 'cursor-not-allowed');

                            // Show a success message using SweetAlert2
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: data.message || 'Promotion code collected successfully!',
                                timer: 3000, // Auto-close after 3 seconds
                                showConfirmButton: false,
                            });
                        } else {
                            // Show an error message using SweetAlert2
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Failed to collect promotion code.',
                                timer: 3000, // Auto-close after 3 seconds
                                showConfirmButton: false,
                            });
                        }
                    } catch (error) {
                        console.error('Error:', error);

                        // Show a generic error message using SweetAlert2
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred. Please try again.',
                            timer: 3000, // Auto-close after 3 seconds
                            showConfirmButton: false,
                        });
                    }
                });
            });
        });
    </script>
@endsection