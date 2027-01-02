<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'recipes'    => Recipe::count(),
            'pending'    => Recipe::where('status', 'pending')->count(),
            'members'    => User::where('role', 'member')->count(),
            'categories' => Category::count(),
            'reviews'    => Review::count(),
        ];

        $pendingRecipes = Recipe::where('status', 'pending')
            ->with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $categories = Category::withCount('recipes')->orderByDesc('recipes_count')->get();

        return view('admin.dashboard', compact('stats', 'pendingRecipes', 'categories'));
    }
}
