@php
    $isFav = auth()->check() && in_array($recipe->id, auth()->user()->favouriteIds());
@endphp
<div class="card recipe-card h-100 shadow-sm">
    <div class="position-relative">
        <a href="{{ route('recipes.show', $recipe) }}">
            <img src="{{ $recipe->image_url }}" class="card-img-top" alt="{{ $recipe->title }}" loading="lazy">
        </a>
        <span class="badge badge-cat position-absolute top-0 start-0 m-2">{{ $recipe->category->name }}</span>

        @auth
            <form class="fav-form position-absolute top-0 end-0 m-2" method="POST" action="{{ route('favourites.toggle', $recipe) }}">
                @csrf
                <button type="submit" class="fav-btn {{ $isFav ? 'is-fav' : '' }}" title="Add or remove favourite">
                    <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="fav-btn position-absolute top-0 end-0 m-2" title="Login to save favourites"><i class="bi bi-heart"></i></a>
        @endauth
    </div>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title mb-1">{{ $recipe->title }}</h5>
        <div class="mb-2">
            @include('partials.stars', ['rating' => $recipe->reviews_avg_rating])
            <span class="meta">({{ $recipe->reviews_count ?? 0 }})</span>
        </div>
        <p class="meta mb-3">
            <i class="bi bi-clock"></i> {{ $recipe->prep_time_minutes }} min
            &nbsp;&middot;&nbsp; <i class="bi bi-people"></i> {{ $recipe->servings }}
            @if ($recipe->relationLoaded('user') && $recipe->user)
                &nbsp;&middot;&nbsp; by {{ $recipe->user->name }}
            @endif
        </p>
        <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-sm btn-brand mt-auto">View recipe</a>
    </div>
</div>
