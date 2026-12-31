<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    // GET /favourites
    public function index(Request $request)
    {
        $recipes = $request->user()->favouriteRecipes()
            ->approved()
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('favourites.created_at')
            ->paginate(9);

        return view('favourites.index', compact('recipes'));
    }

    // POST /recipes/{recipe}/favourite  (toggle; returns JSON for the AJAX heart button)
    public function toggle(Request $request, Recipe $recipe)
    {
        abort_unless($recipe->status === 'approved', 404);

        $result = $request->user()->favouriteRecipes()->toggle($recipe->id);
        $favourited = count($result['attached']) > 0;

        if ($request->expectsJson()) {
            return response()->json(['favourited' => $favourited]);
        }

        return back()->with('success', $favourited ? 'Added to your favourites.' : 'Removed from your favourites.');
    }
}
