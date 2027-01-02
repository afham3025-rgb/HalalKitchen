@extends('layouts.app')

@section('title', $recipe->title)

@section('content')
@php
    $user = auth()->user();
    $canManage = $user && ($user->id === $recipe->user_id || $user->isAdmin());
    $isFav = $user && in_array($recipe->id, $user->favouriteIds());
    $isApproved = $recipe->status === 'approved';
@endphp
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('recipes.index') }}">Recipes</a></li>
            <li class="breadcrumb-item"><a href="{{ route('recipes.index', ['category' => $recipe->category_id]) }}">{{ $recipe->category->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $recipe->title }}</li>
        </ol>
    </nav>

    @unless ($isApproved)
        <div class="alert alert-warning">
            <i class="bi bi-hourglass-split"></i>
            This recipe is <strong>{{ $recipe->status }}</strong> and is only visible to its author and admins.
        </div>
    @endunless

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <img src="{{ $recipe->image_url }}" class="detail-img" alt="{{ $recipe->title }}">
        </div>
        <div class="col-lg-6">
            <h1 class="h2 fw-bold">{{ $recipe->title }}</h1>
            <p class="meta mb-2">
                By <strong>{{ $recipe->user->name }}</strong> &middot;
                <a href="{{ route('recipes.index', ['category' => $recipe->category_id]) }}">{{ $recipe->category->name }}</a> &middot;
                {{ $recipe->created_at->format('d M Y') }}
            </p>
            <div class="mb-2">
                @include('partials.stars', ['rating' => $recipe->reviews_avg_rating])
                <strong>{{ number_format((float) $recipe->reviews_avg_rating, 1) }}</strong>
                <span class="meta">({{ $recipe->reviews_count }} review{{ $recipe->reviews_count == 1 ? '' : 's' }})</span>
            </div>
            <p class="mb-3">
                <span class="badge rounded-pill text-bg-light border"><i class="bi bi-clock"></i> {{ $recipe->prep_time_minutes }} min</span>
                <span class="badge rounded-pill text-bg-light border"><i class="bi bi-people"></i> Serves {{ $recipe->servings }}</span>
                @if ($recipe->halal_declared)
                    <span class="badge rounded-pill halal-badge"><i class="bi bi-patch-check-fill"></i> Halal declared by author</span>
                @endif
            </p>
            <p>{{ $recipe->description }}</p>

            <div class="d-flex flex-wrap gap-2 mt-3">
                @auth
                    @if ($isApproved)
                        <form class="fav-form" method="POST" action="{{ route('favourites.toggle', $recipe) }}">
                            @csrf
                            <button type="submit" class="btn btn-dark {{ $isFav ? 'is-fav' : '' }}">
                                <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                <span class="fav-label">{{ $isFav ? 'Remove from Favourites' : 'Add to Favourites' }}</span>
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-dark"><i class="bi bi-heart"></i> Login to save</a>
                @endauth

                @if ($canManage)
                    <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-outline-dark"><i class="bi bi-pencil"></i> Edit</a>
                    <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" onsubmit="return confirm('Delete this recipe permanently?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card info-card">
                <div class="card-header"><i class="bi bi-basket"></i> Ingredients</div>
                <div class="card-body">
                    <ul class="mb-0">
                        @foreach ($recipe->ingredientList() as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card info-card">
                <div class="card-header"><i class="bi bi-list-ol"></i> Steps</div>
                <div class="card-body">
                    <ol class="step-list mb-0">
                        @foreach ($recipe->stepList() as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @if ($recipe->youtube_embed_url)
        <h4 class="section-title">Video Tutorial</h4>
        <div class="ratio ratio-16x9 mb-5" style="max-width:800px;">
            <iframe src="{{ $recipe->youtube_embed_url }}" title="{{ $recipe->title }} video" allowfullscreen loading="lazy"></iframe>
        </div>
    @endif

    {{-- Reviews --}}
    <h4 class="section-title" id="reviews">Reviews ({{ $recipe->reviews_count }})</h4>
    <div class="row g-4 mb-5">
        <div class="col-lg-5">
            @if ($isApproved)
                @auth
                    @if ($user->id === $recipe->user_id)
                        <div class="alert alert-secondary mb-0">You can't review your own recipe.</div>
                    @else
                        <div class="card form-card">
                            <div class="card-body">
                                <h6 class="fw-bold">{{ $myReview ? 'Update your review' : 'Write a review' }}</h6>
                                <form method="POST" action="{{ route('reviews.store', $recipe) }}">
                                    @csrf
                                    <div class="mb-2">
                                        <div class="star-input">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" @checked((int) old('rating', $myReview->rating ?? 0) === $i)>
                                                <label for="star{{ $i }}" title="{{ $i }} star{{ $i > 1 ? 's' : '' }}"><i class="bi bi-star-fill"></i></label>
                                            @endfor
                                        </div>
                                        @error('rating') <div class="text-danger small">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="comment" rows="3" class="form-control @error('comment') is-invalid @enderror" placeholder="Share your experience (optional)">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                                        @error('comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <button type="submit" class="btn btn-brand">Post review</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="alert alert-secondary mb-0"><a href="{{ route('login') }}">Login</a> to write a review.</div>
                @endauth
            @endif
        </div>

        <div class="col-lg-7">
            @forelse ($recipe->reviews->sortByDesc('created_at') as $review)
                <div class="review d-flex gap-3">
                    <img src="{{ $review->user->avatar_url }}" class="review-avatar" alt="">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $review->user->name }}</strong>
                                <span class="meta">&middot; {{ $review->created_at->diffForHumans() }}</span>
                                <div>@include('partials.stars', ['rating' => $review->rating])</div>
                            </div>
                            @if ($user && ($user->id === $review->user_id || $user->isAdmin()))
                                <form method="POST" action="{{ route('reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete review"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </div>
                        @if ($review->comment)
                            <p class="mb-0 mt-1">{{ $review->comment }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted">No reviews yet. Be the first to review this recipe!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
