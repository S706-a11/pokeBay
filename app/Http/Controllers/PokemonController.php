<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index(Request $request)
    {
        // Get the search query from the request
        $search = $request->query('q');

        // Load Pokémon with types (both first & second) and abilities
        $pokemons = Pokemon::with(['pokeType.firstType', 'pokeType.secondType', 'abilities'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhereHas('abilities', function ($query) use ($search) {
                        $query->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('pokeType.firstType', function ($query) use ($search) {
                        $query->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('pokeType.secondType', function ($query) use ($search) {
                        $query->where('name', 'LIKE', "%{$search}%");
                    });
            })
            ->paginate(20);

        return view('pokemons.index', compact('pokemons', 'search'));
    }

    public function search(Request $request)
    {
        $search = $request->query('q');

        $pokemons = Pokemon::with(['pokeType.firstType', 'pokeType.secondType', 'abilities'])
            ->where('name', 'LIKE', "%{$search}%")
            ->orWhereHas('abilities', function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->orWhereHas('pokeType.firstType', function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->orWhereHas('pokeType.secondType', function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->paginate(20);

        return response()->json($pokemons);
    }

    public function show($id, Request $request)
    {
        // Fetch the current Pokémon with stats, types, and abilities
        $pokemon = Pokemon::with(['pokeType.firstType', 'pokeType.secondType', 'abilities', 'stats'])
            ->findOrFail($id);

        // Get the search query from the request
        $search = $request->query('q');

        // Base query for next and previous Pokémon
        $query = Pokemon::query();

        // If a search query exists, filter Pokémon based on the search
        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhereHas('abilities', function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('pokeType.firstType', function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('pokeType.secondType', function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%");
                });
        }

        // Fetch the next Pokémon (if it exists)
        $nextPokemon = (clone $query)->where('id', '>', $id)->orderBy('id')->first();

        // Fetch the previous Pokémon (if it exists)
        $previousPokemon = (clone $query)->where('id', '<', $id)->orderBy('id', 'desc')->first();

        // Pass the data to the view
        return view('pokemons.show', compact('pokemon', 'nextPokemon', 'previousPokemon', 'search'));
    }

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






}
