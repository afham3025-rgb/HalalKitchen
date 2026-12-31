<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;

class HomeController extends Controller
{
    public function index()
    {
        $latest = Recipe::approved()
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(8)
            ->get();

        $topRated = Recipe::approved()
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->has('reviews')
            ->orderByDesc('reviews_avg_rating')
            ->take(4)
            ->get();

        $categories = Category::withCount(['recipes' => fn ($q) => $q->where('status', 'approved')])
            ->orderBy('name')
            ->get();

        return view('pages.home', compact('latest', 'topRated', 'categories'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function guidelines()
    {
        return view('pages.guidelines');
    }
}
