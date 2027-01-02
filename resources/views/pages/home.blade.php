@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero mb-0" style="margin-top:-1.5rem;">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-slide s1"><div class="container d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Discover Halal Recipes<br>Shared by the Community</h1>
                        <p>Browse home-cooked favourites from Malaysian kitchens, all checked for halal ingredients.</p>
                        <a href="{{ route('recipes.index') }}" class="btn btn-brand btn-lg">Browse recipes</a>
                    </div>
                    <i class="bi bi-egg-fried hero-icon"></i>
                </div></div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide s2"><div class="container d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Share Your Family Recipes</h1>
                        <p>Upload a photo, add a video and let others rate your cooking.</p>
                        <a href="{{ route('recipes.create') }}" class="btn btn-light btn-lg">Share a recipe</a>
                    </div>
                    <i class="bi bi-journal-richtext hero-icon"></i>
                </div></div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide s3"><div class="container d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Every Recipe Is Checked</h1>
                        <p>Authors declare their recipes are halal and our admins review each one before it is published.</p>
                        <a href="{{ route('guidelines') }}" class="btn btn-outline-light btn-lg">Halal guidelines</a>
                    </div>
                    <i class="bi bi-patch-check hero-icon"></i>
                </div></div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
    </div>
</div>

<div class="container">
    <div class="card search-card mb-5">
        <div class="card-body p-3">
            <form action="{{ route('recipes.index') }}" method="GET" class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control form-control-lg" placeholder="Search recipes or ingredients...">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select form-select-lg">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-dark btn-lg" type="submit"><i class="bi bi-search"></i> Search</button>
                </div>
            </form>
        </div>
    </div>

    <h3 class="section-title">Browse by Category</h3>
    <div class="d-flex flex-wrap gap-2 mb-5">
        @foreach ($categories as $category)
            <a href="{{ route('recipes.index', ['category' => $category->id]) }}" class="chip">{{ $category->name }} <small>({{ $category->recipes_count }})</small></a>
        @endforeach
    </div>

    <h3 class="section-title">Latest Recipes</h3>
    @if ($latest->isEmpty())
        <p class="text-muted">No recipes yet. Be the first to <a href="{{ route('recipes.create') }}">share one</a>!</p>
    @else
        <div class="row g-4 mb-5">
            @foreach ($latest as $recipe)
                <div class="col-sm-6 col-lg-3">@include('partials.recipe-card', ['recipe' => $recipe])</div>
            @endforeach
        </div>
        <div class="text-center mb-5"><a href="{{ route('recipes.index') }}" class="btn btn-outline-brand">View all recipes</a></div>
    @endif

    @if ($topRated->isNotEmpty())
        <h3 class="section-title">Top Rated</h3>
        <div class="row g-4 mb-5">
            @foreach ($topRated as $recipe)
                <div class="col-sm-6 col-lg-3">@include('partials.recipe-card', ['recipe' => $recipe])</div>
            @endforeach
        </div>
    @endif

    <h3 class="section-title">How It Works</h3>
    <div class="row g-4 mb-4">
        <div class="col-md-4"><div class="step-card"><div class="step-icon"><i class="bi bi-person-plus"></i></div><h5>1. Create an account</h5><p class="mb-0">Register for free to share recipes, write reviews and save favourites.</p></div></div>
        <div class="col-md-4"><div class="step-card"><div class="step-icon"><i class="bi bi-camera"></i></div><h5>2. Share your recipe</h5><p class="mb-0">Add ingredients, steps, a photo and a video, then declare it is halal.</p></div></div>
        <div class="col-md-4"><div class="step-card"><div class="step-icon"><i class="bi bi-patch-check"></i></div><h5>3. Admin approval</h5><p class="mb-0">An admin checks the recipe is halal and publishes it for everyone.</p></div></div>
    </div>
</div>
@endsection
