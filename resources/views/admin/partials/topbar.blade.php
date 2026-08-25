<header class="admin-topbar">
    <button data-sidebar-toggle class="btn btn-outline btn-sm" style="display:none">&#9776;</button>

    <div class="admin-topbar__search">
        <input type="text" placeholder="Search bookings, guests, rooms...">
    </div>

    <div class="admin-topbar__user">
        <div>
            <div>{{ auth()->user()->name }}</div>
            <div class="role-tag">{{ auth()->user()->getRoleNames()->first() ?? 'No role' }}</div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Logout</button>
        </form>
    </div>
</header>
