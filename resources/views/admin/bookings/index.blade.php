@extends('admin.layouts.app')

@section('title', 'Bookings')

@section('content')
<div class="admin-page-header">
    <div><h1>Bookings</h1><p>Track arrivals, in-house guests, and departures from one place.</p></div>
    <div>
        @can('bookings.view')<a href="{{ route('admin.bookings.calendar') }}" class="btn btn-outline">Calendar</a>@endcan
        @can('bookings.create')<a href="{{ route('admin.bookings.create') }}" class="btn btn-brass">+ Walk-in booking</a>@endcan
    </div>
</div>

<form class="card filter-bar" method="GET">
    <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search booking, guest or phone...">
    <select class="form-control" name="status"><option value="">All statuses</option>@foreach(['confirmed', 'checked_in', 'checked_out', 'cancelled', 'no_show'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>@endforeach</select>
    <button class="btn btn-outline" type="submit">Filter</button>
    @if(request()->hasAny(['search', 'status']))<a href="{{ route('admin.bookings.index') }}" class="btn btn-outline">Clear</a>@endif
</form>

<div class="card"><div class="table-wrap"><table class="data-table"><thead><tr><th>Booking</th><th>Guest</th><th>Stay</th><th>Rooms</th><th>Total</th><th>Status</th><th>Action</th></tr></thead><tbody>
@forelse($bookings as $booking)
<tr><td><strong>{{ $booking->booking_number }}</strong><br><small>{{ ucfirst(str_replace('_', ' ', $booking->source)) }}</small></td><td>{{ $booking->guest_name }}<br><small>{{ $booking->guest_phone ?: $booking->guest_email }}</small></td><td>{{ $booking->check_in_date->format('d M Y') }}<br><small>to {{ $booking->check_out_date->format('d M Y') }}</small></td><td>{{ $booking->rooms->pluck('room_number')->join(', ') }}</td><td>{{ number_format($booking->total_amount, 2) }}<br><small>{{ ucfirst($booking->payment_status) }}</small></td><td><span class="badge badge-{{ $booking->status === 'checked_in' ? 'warning' : ($booking->status === 'confirmed' ? 'success' : ($booking->status === 'cancelled' ? 'danger' : 'muted')) }}">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span></td><td><a class="btn btn-outline btn-sm" href="{{ route('admin.bookings.show', $booking) }}">View</a></td></tr>
@empty
<tr><td colspan="7">No bookings found.</td></tr>
@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $bookings->links() }}</div></div>
@endsection
