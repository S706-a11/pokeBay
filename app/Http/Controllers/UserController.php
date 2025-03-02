<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\UserPokemon;

class UserController extends Controller
{
    public function myPokemon()
    {
        // Get the logged-in user
        $user = Auth::user();

        // Fetch all Pokémon owned by the user with their abilities
        $pokemons = $user->pokemons()->with(['pokemon', 'ability'])->get();

        return view('user.pokemon', compact('pokemons'));
    }

    public function deletePokemon($id)
    {
        // Find the Pokémon in the user's inventory
        $userPokemon = UserPokemon::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($userPokemon) {
            // Delete the Pokémon from the user's inventory
            $userPokemon->delete();

            return redirect()->route('user.pokemon')->with('success', 'Pokémon deleted successfully!');
        }

        // If the Pokémon is not found, return an error
        return redirect()->route('user.pokemon')->with('error', 'Pokémon not found in your inventory.');
    }
}