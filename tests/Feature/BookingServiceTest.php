<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Models\User;
use App\Services\Admin\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_walk_in_booking_can_be_checked_in_and_checked_out(): void
    {
        $staff = User::factory()->create(['user_type' => 'admin']);
        $category = RoomCategory::create(['name' => 'Deluxe', 'slug' => 'deluxe', 'base_price' => 150, 'status' => 'active']);
        $room = Room::create(['room_category_id' => $category->id, 'room_number' => '101', 'status' => 'available']);
        $service = app(BookingService::class);

        $booking = $service->createWalkIn([
            'guest_name' => 'Test Guest',
            'guest_email' => 'guest@example.com',
            'check_in_date' => now()->addDay()->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'adults' => 2,
            'children' => 0,
            'room_ids' => [$room->id],
            'payment_status' => 'unpaid',
        ]);

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->status);
        $this->assertSame(300.0, (float) $booking->total_amount);
        $this->assertDatabaseHas('booking_status_logs', ['booking_id' => $booking->id, 'to_status' => Booking::STATUS_CONFIRMED]);

        $this->actingAs($staff);
        $service->checkIn($booking);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => Booking::STATUS_CHECKED_IN]);
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'status' => 'occupied']);

        $service->checkOut($booking->fresh());
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => Booking::STATUS_CHECKED_OUT]);
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'status' => 'available']);
    }
}
