@extends('layouts.app')
@section('title', 'My Favourites')
@section('content')
<div class="container">
    <h2 class="section-title">My Favourites</h2>

    @if ($recipes->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-heart display-4 text-muted"></i>
            <h5 class="mt-3">No favourites yet</h5>
            <p class="text-muted">Tap the heart on any recipe to save it here.</p>
            <a href="{{ route('recipes.index') }}" class="btn btn-brand">Browse recipes</a>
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
