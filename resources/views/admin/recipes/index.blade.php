@extends('layouts.app')
@section('title', 'Manage Recipes')
@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-3">@include('admin._sidebar')</div>

        <div class="col-lg-9">
            <h2 class="section-title">{{ $status === 'pending' ? 'Pending Recipes' : 'All Recipes' }}</h2>

            <ul class="nav nav-pills mb-3 gap-1">
                @foreach (['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                    <li class="nav-item">
                        <a class="nav-link {{ $status === $key ? 'active bg-dark' : 'text-dark' }}" href="{{ route('admin.recipes.index', ['status' => $key]) }}">
                            {{ $label }} <span class="badge text-bg-light">{{ $counts[$key] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="card form-card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Halal declared</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        @forelse ($recipes as $recipe)
                            <tr>
                                <td><a href="{{ route('recipes.show', $recipe) }}" class="fw-semibold text-decoration-none">{{ $recipe->title }}</a></td>
                                <td>{{ $recipe->user->name }}</td>
                                <td>{{ $recipe->category->name }}</td>
                                <td>{!! $recipe->halal_declared ? '<i class="bi bi-check-circle-fill text-success"></i> Yes' : 'No' !!}</td>
                                <td><span class="badge status-{{ $recipe->status }}">{{ ucfirst($recipe->status) }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-sm btn-outline-dark">View</a>
                                    @if ($recipe->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.recipes.approve', $recipe) }}" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-brand">Approve</button>
                                        </form>
                                    @endif
                                    @if ($recipe->status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.recipes.reject', $recipe) }}" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" class="d-inline" onsubmit="return confirm('Delete this recipe permanently?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No recipes here.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3 d-flex justify-content-center">{{ $recipes->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
