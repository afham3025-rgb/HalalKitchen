@extends('layouts.app')

@section('title', 'Recipes')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h2 class="section-title mb-0">All Recipes</h2>
        @auth
            <a href="{{ route('recipes.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Share a recipe</a>
        @endauth
    </div>

    <form action="{{ route('recipes.index') }}" method="GET" class="card form-card mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="q" class="form-label mb-1">Search</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Title, description or ingredient">
                </div>
                <div class="col-md-3">
                    <label for="category" class="form-label mb-1">Category</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="sort" class="form-label mb-1">Sort by</label>
                    <select id="sort" name="sort" class="form-select">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest</option>
                        <option value="rating" @selected(request('sort') === 'rating')>Top rated</option>
                        <option value="quick" @selected(request('sort') === 'quick')>Quickest</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i> Filter</button>
                </div>
            </div>
        </div>
    </form>

    <p class="meta">{{ $recipes->total() }} recipe{{ $recipes->total() === 1 ? '' : 's' }} found
        @if (request('q') || request('category'))
            &middot; <a href="{{ route('recipes.index') }}">Clear filters</a>
        @endif
    </p>

    @if ($recipes->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-search display-4 text-muted"></i>
            <h5 class="mt-3">No recipes found</h5>
            <p class="text-muted">Try a different search or category.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach ($recipes as $recipe)
                <div class="col-sm-6 col-lg-4">@include('partials.recipe-card', ['recipe' => $recipe])</div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $recipes->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
