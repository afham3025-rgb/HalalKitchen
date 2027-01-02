@extends('layouts.app')
@section('title', 'Manage Categories')
@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-3">@include('admin._sidebar')</div>

        <div class="col-lg-9">
            <h2 class="section-title">Categories</h2>

            <div class="card form-card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold">Add a category</h6>
                    <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-2">
                        @csrf
                        <div class="col-md-4">
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Name" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="description" value="{{ old('description') }}" class="form-control @error('description') is-invalid @enderror" placeholder="Short description (optional)">
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-2 d-grid"><button type="submit" class="btn btn-brand">Add</button></div>
                    </form>
                </div>
            </div>

            <div class="card form-card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Name</th><th>Description</th><th>Recipes</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td>{{ $category->description }}</td>
                                <td>{{ $category->recipes_count }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-brand">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No categories yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
