<div class="list-group admin-side">
    <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.recipes.pending') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.recipes.pending') ? 'active' : '' }}"><i class="bi bi-hourglass-split"></i> Pending Recipes</a>
    <a href="{{ route('admin.recipes.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.recipes.index') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> All Recipes</a>
    <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a>
    <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Users</a>
</div>
