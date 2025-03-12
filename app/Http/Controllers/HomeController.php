<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pokemon;

class HomeController extends Controller
{
    public function home()
    {
        $pokemons = Pokemon::paginate(10);

        return view('home', compact('pokemons'));
    }

    public function loadMore(Request $request)
    {
        $offset = $request->query('offset', 0);
        $limit = $request->query('limit', 10);

        $pokemons = Pokemon::skip($offset)->take($limit)->get();
        return response()->json($pokemons);
    }
}
