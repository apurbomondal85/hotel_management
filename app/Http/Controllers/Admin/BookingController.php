<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Services\Admin\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $bookings = Booking::with('rooms')->when($request->filled('status'), function ($query) use ($request) {
            $query->where('status', $request->string('status'));
        })->when($request->filled('search'), function ($query) use ($request) {
            $search = '%' . $request->string('search') . '%';
            $query->where(function ($nested) use ($search) {
                $nested->where('booking_number', 'like', $search)->orWhere('guest_name', 'like', $search)->orWhere('guest_phone', 'like', $search);
            });
        })->latest()->paginate(20)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function calendar(Request $request)
    {
        $month = $request->filled('month') ? Carbon::createFromFormat('Y-m', $request->string('month'))->startOfMonth() : now()->startOfMonth();
        $bookings = $this->bookingService->calendar($month);
        return view('admin.bookings.calendar', compact('month', 'bookings'));
    }

    public function create()
    {
        $rooms = Room::with('category')->available()->orderBy('room_number')->get();
        return view('admin.bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $booking = $this->bookingService->createWalkIn($data);
        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Walk-in booking created successfully.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['rooms.category', 'statusLogs.changedBy', 'createdBy']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function checkIn(Booking $booking)
    {
        $this->bookingService->checkIn($booking);
        return back()->with('success', 'Guest checked in and room status updated.');
    }

    public function checkOut(Booking $booking)
    {
        $this->bookingService->checkOut($booking);
        return back()->with('success', 'Guest checked out and room status released.');
    }

    private function rules(): array
    {
        return [
            'guest_name' => ['required', 'string', 'max:120'],
            'guest_email' => ['nullable', 'email', 'max:160'],
            'guest_phone' => ['nullable', 'string', 'max:20'],
            'guest_id' => ['nullable', 'integer', 'exists:users,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'room_ids' => ['required', 'array', 'min:1'],
            'room_ids.*' => ['integer', 'distinct', Rule::exists('rooms', 'id')->where(function ($query) {
                $query->where('status', 'available');
            })],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['required', Rule::in(['unpaid', 'partial', 'paid', 'refunded'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
