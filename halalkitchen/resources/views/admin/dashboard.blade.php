@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-3">@include('admin._sidebar')</div>

        <div class="col-lg-9">
            <h2 class="section-title">Admin Dashboard</h2>

            <div class="row g-3 mb-4">
                @foreach ([
                    ['Total recipes', $stats['recipes'], 'bi-journal-text'],
                    ['Pending approval', $stats['pending'], 'bi-hourglass-split'],
                    ['Members', $stats['members'], 'bi-people'],
                    ['Reviews', $stats['reviews'], 'bi-chat-square-text'],
                ] as [$label, $value, $icon])
                    <div class="col-6 col-md-3">
                        <div class="card stat-card h-100"><div class="card-body text-center">
                            <i class="bi {{ $icon }} fs-3 text-success"></i>
                            <div class="stat-number mt-1">{{ $value }}</div>
                            <div class="meta">{{ $label }}</div>
                        </div></div>
                    </div>
                @endforeach
            </div>

            <div class="card form-card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Recipes waiting for approval</h5>
                        <a href="{{ route('admin.recipes.pending') }}" class="btn btn-sm btn-outline-brand">See all</a>
                    </div>
                    @forelse ($pendingRecipes as $recipe)
                        <div class="d-flex justify-content-between align-items-center border-top py-2">
                            <div>
                                <a href="{{ route('recipes.show', $recipe) }}" class="fw-semibold text-decoration-none">{{ $recipe->title }}</a>
                                <div class="meta">{{ $recipe->user->name }} &middot; {{ $recipe->category->name }}</div>
                            </div>
                            <form method="POST" action="{{ route('admin.recipes.approve', $recipe) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-brand" type="submit">Approve</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0 border-top pt-2">Nothing pending. All caught up!</p>
                    @endforelse
                </div>
            </div>

            <div class="card form-card">
                <div class="card-body">
                    <h5>Recipes per category</h5>
                    @php $max = max(1, $categories->max('recipes_count')); @endphp
                    @foreach ($categories as $category)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small"><span>{{ $category->name }}</span><span>{{ $category->recipes_count }}</span></div>
                            <div class="bar-track"><div class="bar-fill" style="width: {{ round($category->recipes_count / $max * 100) }}%"></div></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
