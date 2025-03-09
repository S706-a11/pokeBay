<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Pokemon;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of reviews.
     */
    public function index()
    {
        $reviews = Review::with('user', 'pokemon')->get();
        return response()->json($reviews);
    }

    /**
     * Store a newly created review.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pokemon_id' => 'required|exists:pokemons,id',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:10',
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),  // Get logged-in user
            'pokemon_id' => $request->pokemon_id,
            'content' => $request->content,
            'rating' => $request->rating,
        ]);

        return response()->json($review, 201);
    }

    /**
     * Display the specified review.
     */
    public function show($id)
    {
        $review = Review::with('user', 'pokemon')->findOrFail($id);
        return response()->json($review);
    }

    /**
     * Update the specified review.
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        // Ensure only the owner can edit
        if ($review->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content' => 'sometimes|string',
            'rating' => 'sometimes|integer|min:1|max:10',
        ]);

        $review->update($request->only(['content', 'rating']));

        return response()->json($review);
    }

    /**
     * Remove the specified review.
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // Ensure only the owner can delete
        if ($review->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Review deleted successfully']);
    }
}
