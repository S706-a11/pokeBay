<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index()
    {
        // Load Pokémon with types (both first & second) and abilities
        $pokemons = Pokemon::with(['pokeType.firstType', 'pokeType.secondType', 'abilities'])->paginate(20);

        return view('pokemons.index', compact('pokemons'));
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



}
