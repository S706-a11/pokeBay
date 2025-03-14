<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Pokemon;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a newly created review directly from the Pokémon page.
     */
    public function storeFromPokemonPage(Request $request, $pokemonId)
    {
        $request->validate([
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:10',
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),
            'pokemon_id' => $pokemonId,
            'content' => $request->content,
            'rating' => $request->rating,
        ]);

        return redirect()->route('pokemon.show', $pokemonId)
            ->with('success', 'Your review has been added!');
    }

    /**
     * Update a review directly from the Pokémon page.
     */
    public function updateFromPokemonPage(Request $request, $pokemonId, $reviewId)
    {
        $review = Review::findOrFail($reviewId);

        // Ensure only the owner can edit
        if ($review->user_id !== Auth::id()) {
            return redirect()->route('pokemon.show', $pokemonId)
                ->with('error', 'You are not authorized to edit this review.');
        }

        $request->validate([
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:10',
        ]);

        $review->update([
            'content' => $request->content,
            'rating' => $request->rating,
        ]);

        return redirect()->route('pokemon.show', $pokemonId)
            ->with('success', 'Your review has been updated!');
    }

    /**
     * Delete a review directly from the Pokémon page.
     */
    public function destroyFromPokemonPage($pokemonId, $reviewId)
    {
        $review = Review::findOrFail($reviewId);

        // Ensure only the owner can delete
        if ($review->user_id !== Auth::id()) {
            return redirect()->route('pokemon.show', $pokemonId)
                ->with('error', 'You are not authorized to delete this review.');
        }

        $review->delete();

        return redirect()->route('pokemon.show', $pokemonId)
            ->with('success', 'Your review has been deleted.');
    }
}
