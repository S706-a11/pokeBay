{{-- pokemons/partials/pokemon-grid.blade.php --}}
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
        <div class="group" data-pokemon-id="{{ $pokemon->id }}">
            <div
                class="relative bg-gradient-to-br from-gray-800 to-gray-700 rounded-2xl p-5 shadow-xl hover:shadow-2xl hover:shadow-yellow-400/10 transition-all duration-300 transform hover:-translate-y-2 overflow-hidden">
                <!-- Pokémon Card Background Texture -->
                <div
                    class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1IiBoZWlnaHQ9IjUiPgo8cmVjdCB3aWR0aD0iNSIgaGVpZ2h0PSI1IiBmaWxsPSIjMjIyIj48L3JlY3Q+CjxwYXRoIGQ9Ik0wIDVMNSAwWk02IDRMNCA2Wk0tMSAxTDEgLTFaIiBzdHJva2U9IiMzMzMiIHN0cm9rZS13aWR0aD0iMSI+PC9wYXRoPgo8L3N2Zz4=')] opacity-10">
                </div>

                <!-- Pokémon Number Badge -->
                <div
                    class="absolute top-3 right-3 bg-gray-900/80 text-yellow-400 text-xs font-bold py-1 px-2 rounded-full backdrop-blur-sm">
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
                    <!-- Pokémon Image -->
                    <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{{ $pokemon->id }}.gif"
                        alt="{{ $pokemon->name }}"
                        class="h-24 w-24 z-10 transform group-hover:scale-110 transition-transform duration-500 animate-floating"
                        onerror="this.onerror=null; this.src='{{ $pokemon->image }}';" loading="lazy">
                </div>

                <!-- Pokémon Name -->
                <h3 class="text-xl font-bold text-center text-white group-hover:text-yellow-300 transition-colors mb-3">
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
                            <div class="bg-gray-700/60 text-gray-300 text-xs px-2 py-1 rounded-md pokemon-ability">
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
                        <a href="{{ route('pokemon.show', ['id' => $pokemon->id, 'q' => request('q')]) }}"
                            class="relative w-full inline-flex items-center justify-center overflow-hidden text-sm font-medium text-white rounded-lg group bg-gradient-to-br from-red-600 to-red-500 group-hover:from-red-500 group-hover:to-red-600 hover:text-white focus:ring-4 focus:outline-none focus:ring-red-300/50 shadow-lg py-3 transition-all">
                            <span
                                class="relative px-5 py-1 transition-all ease-in duration-200 bg-gray-900/30 rounded-md group-hover:bg-opacity-0">
                                <i class="fas fa-shopping-cart mr-2"></i> Buy Now
                            </span>
                        </a>
                    @else
                        <button disabled class="w-full bg-gray-700 text-gray-400 px-5 py-3 rounded-lg cursor-not-allowed">
                            Out of Stock
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@endif