@extends('layouts.app')
@section('title', 'My Recipes')
@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h2 class="section-title mb-0">My Recipes</h2>
        <a href="{{ route('recipes.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Add recipe</a>
    </div>

    @if ($recipes->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-journal-plus display-4 text-muted"></i>
            <h5 class="mt-3">You haven't shared any recipes yet</h5>
            <a href="{{ route('recipes.create') }}" class="btn btn-brand mt-2">Share your first recipe</a>
        </div>
    @else
        <div class="table-responsive card form-card">
            <table class="table table-hover mb-0">
                <thead><tr><th>Recipe</th><th>Category</th><th>Status</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($recipes as $recipe)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $recipe->image_url }}" alt="" style="width:56px;height:42px;object-fit:cover;border-radius:6px;">
                                <a href="{{ route('recipes.show', $recipe) }}" class="fw-semibold text-decoration-none">{{ $recipe->title }}</a>
                            </div>
                        </td>
                        <td>{{ $recipe->category->name }}</td>
                        <td><span class="badge status-{{ $recipe->status }}">{{ ucfirst($recipe->status) }}</span></td>
                        <td>{{ $recipe->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-sm btn-outline-dark">View</a>
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-sm btn-outline-brand">Edit</a>
                            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" class="d-inline" onsubmit="return confirm('Delete this recipe permanently?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-center">{{ $recipes->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
