<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\Request;
use App\Models\Promotion;
use Illuminate\Support\Facades\Auth;


class PokemonController extends Controller
{
    /**
     * Display a paginated listing of Pokémon with search capability.
     */
    public function index(Request $request)
    {
        // Get the search query and filter parameters from the request
        $search = $request->query('q');
        $types = $request->has('types') ? explode(',', $request->query('types')) : [];
        $isLegendary = $request->boolean('legendary');
        $isMythical = $request->boolean('mythical');
        $isMega = $request->boolean('mega');
        $isGmax = $request->boolean('gmax');

        // Start building the query with eager loading
        $query = Pokemon::with(['pokeType.firstType', 'pokeType.secondType', 'abilities']);



        // Apply filters
        $query = $this->applyFilters($query, $search, $types, $isLegendary, $isMythical, $isMega, $isGmax);

        // Paginate the results
        $pokemons = $query->paginate(20)->withQueryString();

        // Fetch active promotions
        $promotions = Promotion::where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->orderBy('created_at', 'desc')
            ->get();

        // Check if this is an AJAX request
        if ($request->ajax()) {
            return response()->json([
                'html' => view('pokemons.partials.pokemon-grid', compact('pokemons', 'search'))->render(),
                'pagination' => view('vendor.pagination.tailwind', ['paginator' => $pokemons])->render(),
            ]);
        }

        // Pass all filter parameters and promotions to the view for maintaining state
        return view('pokemons.index', compact(
            'pokemons',
            'promotions',
            'search',
            'types',
            'isLegendary',
            'isMythical',
            'isMega',
            'isGmax'
        ));
    }

    private function applyFilters($query, $search, $types, $isLegendary, $isMythical, $isMega, $isGmax)
    {
        // Apply text search if provided
        if ($search) {
            $query = $this->applySearchFilters($query, $search);
        }

        // Apply type filters
        if (!empty($types)) {
            $query->where(function ($q) use ($types) {
                $q->whereHas('pokeType.firstType', function ($q) use ($types) {
                    $q->whereIn('name', $types);
                })->orWhereHas('pokeType.secondType', function ($q) use ($types) {
                    $q->whereIn('name', $types);
                });
            });
        }

        // Apply category filters
        if ($isLegendary) {
            $query->where('is_legendary', true);
        }

        if ($isMythical) {
            $query->where('is_mythical', true);
        }

        if ($isMega) {
            $query->where('name', 'LIKE', '%mega%');
        }

        if ($isGmax) {
            $query->where('name', 'LIKE', '%gmax%')->orWhere('name', 'LIKE', '%gigantamax%');
        }

        return $query;
    }

    /**
     * API endpoint for searching Pokémon.
     * Returns JSON response for client-side rendering.
     */
    public function search(Request $request)
    {
        $search = $request->query('q');

        $pokemons = Pokemon::with(['pokeType.firstType', 'pokeType.secondType', 'abilities'])
            ->when($search, function ($query) use ($search) {
                return $this->applySearchFilters($query, $search);
            })
            ->paginate(20)
            ->withQueryString();

        return response()->json([
            'data' => $pokemons->items(),
            'meta' => [
                'current_page' => $pokemons->currentPage(),
                'last_page' => $pokemons->lastPage(),
                'per_page' => $pokemons->perPage(),
                'total' => $pokemons->total(),
            ],
            'links' => [
                'next' => $pokemons->nextPageUrl(),
                'prev' => $pokemons->previousPageUrl(),
            ]
        ]);
    }

    /**
     * Display the specified Pokémon with navigation to next/previous.
     */
    public function show($id, Request $request)
    {
        // Fetch the current Pokémon with stats, types, and abilities
        $pokemon = Pokemon::with(['pokeType.firstType', 'pokeType.secondType', 'abilities', 'stats', 'reviews.user'])
            ->findOrFail($id);

        // Get the search query from the request
        $search = $request->query('q');

        // Base query for next and previous Pokémon
        $query = Pokemon::query();

        // If a search query exists, filter Pokémon based on the search
        if ($search) {
            $query = $this->applySearchFilters($query, $search);
        }

        // Get all matching Pokemon IDs for proper pagination through search results
        $matchingIds = (clone $query)->pluck('id')->toArray();

        // Find current position
        $currentPosition = array_search($id, $matchingIds);

        // Get next and previous IDs (if they exist)
        $nextId = $currentPosition !== false && isset($matchingIds[$currentPosition + 1])
            ? $matchingIds[$currentPosition + 1]
            : null;

        $previousId = $currentPosition !== false && isset($matchingIds[$currentPosition - 1])
            ? $matchingIds[$currentPosition - 1]
            : null;

        // Fetch the next and previous Pokémon
        $nextPokemon = $nextId ? Pokemon::find($nextId) : null;
        $previousPokemon = $previousId ? Pokemon::find($previousId) : null;

        //check user already own this pokemon
        $isOwned = false;
        if (auth()->check()) {
            $isOwned = Auth::user()->pokemons()->where('pokemon_id', $id)->exists();
        }

        // Pass the data to the view
        return view('pokemons.show', compact('pokemon', 'nextPokemon', 'previousPokemon', 'search', 'isOwned'));
    }



    /**
     * Get Pokémon stats as JSON.
     */
    public function stats($id)
    {
        $pokemon = Pokemon::with('stats')->find($id);

        if (!$pokemon) {
            return response()->json(['error' => 'Pokemon ID not found!'], 404);
        }

        if (!$pokemon->stats) {
            return response()->json(['error' => 'Stats not found for this Pokémon!'], 404);
        }

        return response()->json($pokemon->stats);
    }

    /**
     * Helper method to apply search filters consistently across queries.
     * This allows for more complex filtering and easier maintenance.
     */
    private function applySearchFilters($query, $search)
    {
        // Trim and normalize search term
        $search = trim($search);

        // Split search terms for more precise filtering
        $terms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);

        return $query->where(function ($query) use ($search, $terms) {
            // Search by name with LIKE instead of exact match
            // This is key for finding Pokémon like "Mewtwo" when searching for "mew"
            $query->where('name', 'LIKE', "%{$search}%");

            // Search by partial name matching any of the terms
            foreach ($terms as $term) {
                $query->orWhere('name', 'LIKE', "%{$term}%");
            }

            // Search by ability
            $query->orWhereHas('abilities', function ($q) use ($search, $terms) {
                $q->where('name', 'LIKE', "%{$search}%");

                // Also search by individual terms
                foreach ($terms as $term) {
                    $q->orWhere('name', 'LIKE', "%{$term}%");
                }
            });

            // Search by first type
            $query->orWhereHas('pokeType.firstType', function ($q) use ($search, $terms) {
                $q->where('name', 'LIKE', "%{$search}%");

                // Also search by individual terms
                foreach ($terms as $term) {
                    $q->orWhere('name', 'LIKE', "%{$term}%");
                }
            });

            // Search by second type
            $query->orWhereHas('pokeType.secondType', function ($q) use ($search, $terms) {
                $q->where('name', 'LIKE', "%{$search}%");

                // Also search by individual terms
                foreach ($terms as $term) {
                    $q->orWhere('name', 'LIKE', "%{$term}%");
                }
            });

            // Handle special keyword searches
            if (strtolower($search) === 'popular') {
                // Define your own logic for "popular" Pokemon
                $query->orWhereIn('id', [1, 4, 7, 25, 133, 150, 151]); // Example: starters, Pikachu, Eevee, and legendaries
            } elseif (strtolower($search) === 'starters') {
                // Define starters (first evolution of each starter line)
                $query->orWhereIn('id', [1, 4, 7, 152, 155, 158, 252, 255, 258, 387, 390, 393, 495, 498, 501]);
            }
        });
    }
}