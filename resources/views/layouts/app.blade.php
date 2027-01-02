<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') | @endif HalalKitchen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/halalkitchen.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark hk-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-egg-fried"></i> Halal<span>Kitchen</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('recipes.index') ? 'active' : '' }}" href="{{ route('recipes.index') }}">Recipes</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                        <ul class="dropdown-menu">
                            @foreach (\App\Models\Category::orderBy('name')->get() as $navCategory)
                                <li><a class="dropdown-item" href="{{ route('recipes.index', ['category' => $navCategory->id]) }}">{{ $navCategory->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    @auth
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('favourites.index') ? 'active' : '' }}" href="{{ route('favourites.index') }}">Favourites</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('recipes.mine') ? 'active' : '' }}" href="{{ route('recipes.mine') }}">My Recipes</a></li>
                    @endauth
                </ul>

                <ul class="navbar-nav align-items-lg-center">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-brand btn-sm ms-lg-2" href="{{ route('register') }}">Register</a></li>
                    @else
                        <li class="nav-item me-lg-2"><a class="btn btn-brand btn-sm" href="{{ route('recipes.create') }}"><i class="bi bi-plus-lg"></i> Add Recipe</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ Auth::user()->avatar_url }}" class="hk-avatar" alt=""> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if (Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Admin Dashboard</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('recipes.mine') }}"><i class="bi bi-journal-text"></i> My Recipes</a></li>
                                <li><a class="dropdown-item" href="{{ route('favourites.index') }}"><i class="bi bi-heart"></i> Favourites</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i> Logout</a>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="hk-footer py-4 mt-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>&copy; {{ date('Y') }} HalalKitchen. BIIT 2305 Group Project.</div>
            <div class="d-flex gap-3">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="{{ route('guidelines') }}">Halal Guidelines</a>
            </div>
        </div>
    </footer>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Favourite heart: toggles without reloading the page
        document.querySelectorAll('.fav-form').forEach(function (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const btn = form.querySelector('button');
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: new FormData(form)
                    });
                    if (res.status === 401 || res.status === 419) { window.location = '{{ route('login') }}'; return; }
                    const data = await res.json();
                    btn.querySelector('i').className = data.favourited ? 'bi bi-heart-fill' : 'bi bi-heart';
                    btn.classList.toggle('is-fav', data.favourited);
                    const label = btn.querySelector('.fav-label');
                    if (label) { label.textContent = data.favourited ? 'Remove from Favourites' : 'Add to Favourites'; }
                } catch (err) {
                    form.submit();
                }
            });
        });

        // Live image preview for file inputs marked with data-preview="#imgId"
        document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
            input.addEventListener('change', function () {
                const target = document.querySelector(input.dataset.preview);
                if (target && input.files && input.files[0]) {
                    target.src = URL.createObjectURL(input.files[0]);
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
