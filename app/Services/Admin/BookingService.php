<?php

namespace App\Services\Admin;

use App\Models\Booking;
use App\Models\BookingStatusLog;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function createWalkIn(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $checkIn = Carbon::parse($data['check_in_date']);
            $checkOut = Carbon::parse($data['check_out_date']);
            $nights = $checkIn->diffInDays($checkOut);
            $rooms = Room::with('category')->whereIn('id', $data['room_ids'])->lockForUpdate()->get();

            if ($rooms->count() !== count(array_unique($data['room_ids'])) || $rooms->contains(function (Room $room) {
                return !$room->isAvailable();
            })) {
                throw ValidationException::withMessages(['room_ids' => 'One or more selected rooms are no longer available.']);
            }

            $hasConflict = Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN])
                ->where('check_in_date', '<', $checkOut->toDateString())
                ->where('check_out_date', '>', $checkIn->toDateString())
                ->whereHas('rooms', function ($query) use ($rooms) {
                    $query->whereIn('rooms.id', $rooms->pluck('id'));
                })
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages(['room_ids' => 'One or more selected rooms are already booked for these dates.']);
            }

            $subtotal = $rooms->sum(function (Room $room) use ($nights) {
                return $room->effective_price * $nights;
            });
            $tax = round($subtotal * ((float) ($data['tax_rate'] ?? 0) / 100), 2);
            $discount = (float) ($data['discount_amount'] ?? 0);
            $booking = Booking::create([
                'booking_number' => $this->nextBookingNumber(),
                'guest_id' => $data['guest_id'] ?? null,
                'guest_name' => $data['guest_name'],
                'guest_email' => $data['guest_email'] ?? null,
                'guest_phone' => $data['guest_phone'] ?? null,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'adults' => $data['adults'],
                'children' => $data['children'] ?? 0,
                'rooms_count' => $rooms->count(),
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'discount_amount' => $discount,
                'total_amount' => max(0, $subtotal + $tax - $discount),
                'status' => Booking::STATUS_CONFIRMED,
                'payment_status' => $data['payment_status'] ?? 'unpaid',
                'source' => 'walk_in',
                'notes' => $data['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $roomPivotData = [];
            foreach ($rooms as $room) {
                $roomPivotData[$room->id] = [
                    'room_category_id' => $room->room_category_id,
                    'nightly_rate' => $room->effective_price,
                    'nights' => $nights,
                    'subtotal' => $room->effective_price * $nights,
                ];
            }
            $booking->rooms()->attach($roomPivotData);
            $this->logStatus($booking, null, Booking::STATUS_CONFIRMED, 'Walk-in booking created.');
            return $booking;
        });
    }

    public function checkIn(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            $booking = Booking::with('rooms')->lockForUpdate()->findOrFail($booking->id);
            if (!$booking->canCheckIn()) throw ValidationException::withMessages(['status' => 'Only confirmed bookings can be checked in.']);
            $rooms = Room::whereIn('id', $booking->rooms->pluck('id'))->lockForUpdate()->get();
            if ($rooms->contains(function (Room $room) {
                return !$room->isAvailable();
            })) {
                throw ValidationException::withMessages(['rooms' => 'A booked room is no longer available.']);
            }
            foreach ($rooms as $room) {
                $room->update(['status' => 'occupied']);
            }
            $booking->update(['status' => Booking::STATUS_CHECKED_IN, 'checked_in_at' => now(), 'checked_in_by' => Auth::id()]);
            $this->logStatus($booking, Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN, 'Guest checked in.');
            return $booking->fresh(['rooms']);
        });
    }

    public function checkOut(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            $booking = Booking::with('rooms')->lockForUpdate()->findOrFail($booking->id);
            if (!$booking->canCheckOut()) throw ValidationException::withMessages(['status' => 'Only checked-in bookings can be checked out.']);
            $rooms = Room::whereIn('id', $booking->rooms->pluck('id'))->lockForUpdate()->get();
            foreach ($rooms as $room) {
                $room->update(['status' => 'available']);
            }
            $booking->update(['status' => Booking::STATUS_CHECKED_OUT, 'checked_out_at' => now(), 'checked_out_by' => Auth::id()]);
            $this->logStatus($booking, Booking::STATUS_CHECKED_IN, Booking::STATUS_CHECKED_OUT, 'Guest checked out.');
            return $booking->fresh(['rooms']);
        });
    }

    public function calendar(Carbon $month): array
    {
        return Booking::with('rooms')->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN])
            ->where('check_in_date', '<=', $month->copy()->endOfMonth())
            ->where('check_out_date', '>=', $month->copy()->startOfMonth())->orderBy('check_in_date')->get()->all();
    }

    private function logStatus(Booking $booking, ?string $from, string $to, string $notes): void
    {
        $booking->statusLogs()->create(['from_status' => $from, 'to_status' => $to, 'notes' => $notes, 'changed_by' => Auth::id()]);
    }

    private function nextBookingNumber(): string
    {
        do { $number = 'BK-' . now()->format('Ymd') . '-' . strtoupper(str()->random(5)); } while (Booking::where('booking_number', $number)->exists());
        return $number;
    }
}
