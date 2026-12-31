<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeApprovalController extends Controller
{
    // GET /admin/recipes?status=all|pending|approved|rejected
    public function index(Request $request)
    {
        return $this->listing($request->query('status', 'all'));
    }

    // GET /admin/recipes/pending
    public function pending()
    {
        return $this->listing('pending');
    }

    // PATCH /admin/recipes/{recipe}/approve
    public function approve(Recipe $recipe)
    {
        $recipe->update(['status' => 'approved']);

        return back()->with('success', "\"{$recipe->title}\" has been approved and is now public.");
    }

    // PATCH /admin/recipes/{recipe}/reject
    public function reject(Recipe $recipe)
    {
        $recipe->update(['status' => 'rejected']);

        return back()->with('success', "\"{$recipe->title}\" has been rejected.");
    }

    private function listing(string $status)
    {
        if (! in_array($status, ['all', 'pending', 'approved', 'rejected'], true)) {
            $status = 'all';
        }

        $recipes = Recipe::with(['user', 'category'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all'      => Recipe::count(),
            'pending'  => Recipe::where('status', 'pending')->count(),
            'approved' => Recipe::where('status', 'approved')->count(),
            'rejected' => Recipe::where('status', 'rejected')->count(),
        ];

        return view('admin.recipes.index', compact('recipes', 'status', 'counts'));
    }
}
