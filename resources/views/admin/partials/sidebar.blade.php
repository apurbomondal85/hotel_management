<aside class="admin-sidebar">
    <div class="admin-sidebar__brand">
        <span class="mark"></span>
        {{ config('app.name', 'Hotel Admin') }}
    </div>

    <div class="admin-sidebar__section">Overview</div>
    <ul class="admin-nav">
        <li class="admin-nav__item">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                <span class="icon">&#9670;</span> Dashboard
            </a>
        </li>
    </ul>

    <div class="admin-sidebar__section">Hotel Operations</div>
    <ul class="admin-nav">
        @can('room_categories.view')
        <li class="admin-nav__item">
            <a href="{{ route('admin.room-categories.index') }}" class="admin-nav__link {{ request()->routeIs('admin.room-categories.*') ? 'is-active' : '' }}">
                <span class="icon">&#9671;</span> Room Categories
            </a>
        </li>
        @endcan
        @can('rooms.view')
        <li class="admin-nav__item">
            <a href="{{ route('admin.rooms.index') }}" class="admin-nav__link {{ request()->routeIs('admin.rooms.*') || request()->routeIs('admin.amenities.*') ? 'is-active' : '' }}">
                <span class="icon">&#9671;</span> Rooms
            </a>
        </li>
        @endcan
        @can('bookings.view')
        <li class="admin-nav__item">
            <a href="{{ route('admin.bookings.index') }}" class="admin-nav__link {{ request()->routeIs('admin.bookings.*') ? 'is-active' : '' }}">
                <span class="icon">&#9671;</span> Bookings
            </a>
        </li>
        @endcan
        <li class="admin-nav__item"><span class="admin-nav__link" style="opacity:.45">&#9671; Guests <small style="margin-left:auto">soon</small></span></li>
    </ul>

    <div class="admin-sidebar__section">Website</div>
    <ul class="admin-nav">
        <li class="admin-nav__item"><span class="admin-nav__link" style="opacity:.45">&#9671; Content / CMS <small style="margin-left:auto">soon</small></span></li>
    </ul>

    <div class="admin-sidebar__section">Administration</div>
    <ul class="admin-nav">
        @can('roles.manage')
        <li class="admin-nav__item">
            <a href="{{ route('admin.roles.index') }}" class="admin-nav__link {{ request()->routeIs('admin.roles.*') ? 'is-active' : '' }}">
                <span class="icon">&#9776;</span> Roles &amp; Permissions
            </a>
        </li>
        @endcan
        @can('users.manage')
        <li class="admin-nav__item">
            <a href="{{ route('admin.users.index') }}" class="admin-nav__link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                <span class="icon">&#9782;</span> Employees
            </a>
        </li>
        @endcan
        <li class="admin-nav__item"><span class="admin-nav__link" style="opacity:.45">&#9776; Settings <small style="margin-left:auto">soon</small></span></li>
    </ul>
</aside>
