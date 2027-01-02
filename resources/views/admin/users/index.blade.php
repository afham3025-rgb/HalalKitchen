@extends('layouts.app')
@section('title', 'Manage Users')
@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-3">@include('admin._sidebar')</div>

        <div class="col-lg-9">
            <h2 class="section-title">Users</h2>

            <div class="card form-card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Recipes</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="fw-semibold"><img src="{{ $user->avatar_url }}" class="hk-avatar" style="margin-right:.5rem" alt="">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->id === auth()->id())
                                        <span class="badge text-bg-dark">{{ ucfirst($user->role) }} (you)</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                            @csrf @method('PATCH')
                                            <select name="role" class="form-select form-select-sm" style="width:110px" onchange="this.form.submit()">
                                                <option value="member" @selected($user->role === 'member')>Member</option>
                                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                            </select>
                                        </form>
                                    @endif
                                </td>
                                <td>{{ $user->recipes_count }}</td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Delete this user and all of their recipes?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3 d-flex justify-content-center">{{ $users->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
