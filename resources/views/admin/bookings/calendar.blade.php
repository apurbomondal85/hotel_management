@extends('admin.layouts.app')

@section('title', 'Booking Calendar')

@section('content')
@php($previous = $month->copy()->subMonth()->format('Y-m'))
@php($next = $month->copy()->addMonth()->format('Y-m'))
<div class="admin-page-header"><div><h1>Booking calendar</h1><p>Arrivals and in-house stays for {{ $month->format('F Y') }}.</p></div><div><a class="btn btn-outline" href="{{ route('admin.bookings.calendar', ['month' => $previous]) }}">Previous</a> <a class="btn btn-outline" href="{{ route('admin.bookings.calendar', ['month' => $next]) }}">Next</a> <a class="btn btn-brass" href="{{ route('admin.bookings.create') }}">+ Walk-in booking</a></div></div>
<div class="card booking-calendar"><div class="calendar-grid calendar-head">@foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)<strong>{{ $day }}</strong>@endforeach</div><div class="calendar-grid">@for($day = $month->copy()->startOfWeek(); $day <= $month->copy()->endOfMonth()->endOfWeek(); $day->addDay())<div class="calendar-day {{ $day->month !== $month->month ? 'is-muted' : '' }}"><span class="day-number">{{ $day->day }}</span>@foreach($bookings as $booking)@if($day->betweenIncluded($booking->check_in_date, $booking->check_out_date->copy()->subDay()))<a class="calendar-booking status-{{ $booking->status }}" href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->booking_number }}<small>{{ $booking->guest_name }}</small></a>@endif@endforeach</div>@endfor</div></div>
@endsection
