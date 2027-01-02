@extends('layouts.app')
@section('title', 'Edit Recipe')
@section('content')
<div class="container">
    <h2 class="section-title">Edit Recipe</h2>
    @if (! auth()->user()->isAdmin())
        <p class="text-muted">After you save, the recipe goes back to <strong>pending</strong> so an admin can re-check it.</p>
    @endif
    <div class="card form-card"><div class="card-body p-4">
        @include('recipes._form', ['recipe' => $recipe])
    </div></div>
</div>
@endsection
