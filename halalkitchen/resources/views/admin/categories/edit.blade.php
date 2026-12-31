@extends('layouts.app')
@section('title', 'Edit Category')
@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-3">@include('admin._sidebar')</div>
        <div class="col-lg-9">
            <h2 class="section-title">Edit Category</h2>
            <div class="card form-card"><div class="card-body p-4">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="text" id="description" name="description" value="{{ old('description', $category->description) }}" class="form-control @error('description') is-invalid @enderror">
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-brand">Save changes</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark">Cancel</a>
                </form>
            </div></div>
        </div>
    </div>
</div>
@endsection
