@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="container" style="max-width:720px;">
    <h2 class="section-title">My Profile</h2>
    <div class="card form-card"><div class="card-body p-4">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="d-flex align-items-center gap-3 mb-4">
                <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
                <div class="flex-grow-1">
                    <label for="avatar" class="form-label mb-1">Profile photo</label>
                    <input type="file" id="avatar" name="avatar" accept="image/*" data-preview="#avatarPreview" class="form-control @error('avatar') is-invalid @enderror">
                    @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <hr>
            <p class="text-muted small mb-2">Leave the password fields empty to keep your current password.</p>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label">New password</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Confirm new password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> Save profile</button>
        </form>
    </div></div>
</div>
@endsection
