@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Dashboard</h1>
            <p>Welcome back, {{ auth()->user()->name }}.</p>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Admin / Staff Users</div>
            <div class="stat-value mono">{{ $stats['total_admins'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Registered Guests</div>
            <div class="stat-value mono">{{ $stats['total_guests'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Bookings Today</div>
            <div class="stat-value mono">{{ $stats['bookings_today'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Rooms Occupied</div>
            <div class="stat-value mono">{{ $stats['rooms_occupied'] }} / {{ $stats['total_rooms'] }}</div>
        </div>
    </div>

    <div class="card">
        <h3>Front desk today</h3>
        <p style="color:#667085;font-size:.9rem;">
            <strong>{{ $stats['arrivals_today'] }}</strong> arrivals and <strong>{{ $stats['departures_today'] }}</strong> departures scheduled today.
            Review the <a href="{{ route('admin.bookings.calendar') }}" style="text-decoration:underline">booking calendar</a>
            or create a <a href="{{ route('admin.bookings.create') }}" style="text-decoration:underline">walk-in booking</a>.
        </p>
    </div>
@endsection
