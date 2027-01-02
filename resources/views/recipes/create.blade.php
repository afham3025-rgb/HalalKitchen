@extends('layouts.app')
@section('title', 'Share a Recipe')
@section('content')
<div class="container">
    <h2 class="section-title">Share a New Recipe</h2>
    <p class="text-muted">Your recipe will be reviewed by an admin to confirm it is halal before it appears publicly.</p>
    <div class="card form-card"><div class="card-body p-4">
        @include('recipes._form', ['recipe' => null])
    </div></div>
</div>
@endsection
