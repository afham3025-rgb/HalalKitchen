<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // POST /recipes/{recipe}/reviews  (create or update the user's own review)
    public function store(Request $request, Recipe $recipe)
    {
        abort_unless($recipe->status === 'approved', 404);

        if ($recipe->user_id === $request->user()->id) {
            return back()->with('error', "You can't review your own recipe.");
        }

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'recipe_id' => $recipe->id],
            $data
        );

        return redirect(route('recipes.show', $recipe) . '#reviews')
            ->with('success', 'Thanks! Your review has been saved.');
    }

    // DELETE /reviews/{review}
    public function destroy(Review $review)
    {
        $user = auth()->user();
        abort_unless($user->id === $review->user_id || $user->isAdmin(), 403);

        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
