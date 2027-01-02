<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    // GET /recipes  (public) - browse, search, filter, sort
    public function index(Request $request)
    {
        $query = Recipe::approved()
            ->with(['category', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('ingredients', 'like', "%{$q}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->where('category_id', $category);
        }

        switch ($request->query('sort', 'latest')) {
            case 'rating':
                $query->orderByDesc('reviews_avg_rating');
                break;
            case 'quick':
                $query->orderBy('prep_time_minutes');
                break;
            default:
                $query->latest();
        }

        $recipes = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('recipes.index', compact('recipes', 'categories'));
    }

    // GET /recipes/{recipe}  (public for approved recipes)
    public function show(Recipe $recipe)
    {
        if ($recipe->status !== 'approved') {
            $user = auth()->user();
            abort_unless($user && ($user->id === $recipe->user_id || $user->isAdmin()), 404);
        }

        $recipe->load(['user', 'category', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        $myReview = auth()->check()
            ? $recipe->reviews->firstWhere('user_id', auth()->id())
            : null;

        return view('recipes.show', compact('recipe', 'myReview'));
    }

    // GET /recipes/create
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('recipes.create', compact('categories'));
    }

    // POST /recipes
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['user_id'] = $request->user()->id;
        $data['halal_declared'] = true;
        // Admin recipes are published straight away, member recipes wait for approval
        $data['status'] = $request->user()->isAdmin() ? 'approved' : 'pending';

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('recipes', 'public');
        }
        unset($data['image']);

        $recipe = Recipe::create($data);

        $message = $recipe->status === 'approved'
            ? 'Recipe published!'
            : 'Recipe submitted! It will appear publicly once an admin confirms it is halal.';

        return redirect()->route('recipes.mine')->with('success', $message);
    }

    // GET /recipes/{recipe}/edit
    public function edit(Recipe $recipe)
    {
        $this->authorizeOwnerOrAdmin($recipe);
        $categories = Category::orderBy('name')->get();

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    // PUT /recipes/{recipe}
    public function update(Request $request, Recipe $recipe)
    {
        $this->authorizeOwnerOrAdmin($recipe);

        $data = $this->validated($request);
        $data['halal_declared'] = true;

        if ($request->hasFile('image')) {
            $recipe->deleteImageFile();
            $data['image_path'] = $request->file('image')->store('recipes', 'public');
        }
        unset($data['image']);

        // A member's edit must be re-checked by the admin
        if (! $request->user()->isAdmin()) {
            $data['status'] = 'pending';
        }

        $recipe->update($data);

        return redirect()->route('recipes.mine')->with('success', 'Recipe updated.');
    }

    // DELETE /recipes/{recipe}
    public function destroy(Recipe $recipe)
    {
        $this->authorizeOwnerOrAdmin($recipe);

        $recipe->deleteImageFile();
        $recipe->delete();

        return back()->with('success', 'Recipe deleted.');
    }

    // GET /my-recipes
    public function mine(Request $request)
    {
        $recipes = $request->user()->recipes()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('recipes.mine', compact('recipes'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'             => ['required', 'string', 'max:150'],
            'category_id'       => ['required', 'exists:categories,id'],
            'description'       => ['required', 'string', 'max:1000'],
            'ingredients'       => ['required', 'string'],
            'steps'             => ['required', 'string'],
            'prep_time_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'servings'          => ['required', 'integer', 'min:1', 'max:100'],
            'image'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video_url'         => ['nullable', 'url', 'regex:~(youtube\.com|youtu\.be)~i'],
            'halal_declared'    => ['accepted'],
        ], [
            'halal_declared.accepted' => 'You must declare that all ingredients and methods are halal.',
            'video_url.regex'         => 'Please enter a YouTube link.',
        ]);
    }

    private function authorizeOwnerOrAdmin(Recipe $recipe): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->id === $recipe->user_id || $user->isAdmin()), 403);
    }
}
