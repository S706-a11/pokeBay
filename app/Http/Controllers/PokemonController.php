<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index()
    {
        // Load Pokémon with types (both first & second) and abilities
        $pokemons = Pokemon::with(['firstType', 'secondType', 'abilities'])->paginate(20);

        return view('pokemons.index', compact('pokemons'));
    }
}
