<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Room;
use App\Models\RoomImage;
use App\Services\Admin\RoomCategoryService;
use App\Services\Admin\RoomService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function __construct(
        protected RoomService $roomService,
        protected RoomCategoryService $roomCategoryService,
    ) {
    }

    public function index()
    {
        return view('admin.rooms.index');
    }

    /**
     * Server-side ajax source for the rooms DataTable.
     */
    public function datatable()
    {
        return $this->roomService->datatable();
    }

    public function create()
    {
        $categories = $this->roomCategoryService->allActive();
        $amenities = Amenity::orderBy('name')->get();

        return view('admin.rooms.create', compact('categories', 'amenities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $this->roomService->createRoom(
            $data,
            $data['amenities'] ?? [],
            $request->file('images', []),
        );

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully.');
    }

    public function edit(Room $room)
    {
        $categories = $this->roomCategoryService->allActive();
        $amenities = Amenity::orderBy('name')->get();
        $room->load(['amenities', 'images']);
        $roomAmenityIds = $room->amenities->pluck('id')->toArray();

        return view('admin.rooms.edit', compact('room', 'categories', 'amenities', 'roomAmenityIds'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate($this->rules($room));

        $this->roomService->updateRoom(
            $room,
            $data,
            $data['amenities'] ?? [],
            $request->file('images', []),
        );

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $this->roomService->deleteRoom($room);

        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted.');
    }

    /**
     * Remove a single photo from a room (used on the edit page).
     */
    public function destroyImage(RoomImage $roomImage)
    {
        $this->roomService->deleteImage($roomImage);

        return back()->with('success', 'Photo removed.');
    }

    /**
     * Mark a single photo as the room's primary/cover photo.
     */
    public function setPrimaryImage(RoomImage $roomImage)
    {
        $this->roomService->setPrimaryImage($roomImage);

        return back()->with('success', 'Cover photo updated.');
    }

    private function rules(?Room $room = null): array
    {
        return [
            'room_category_id' => ['required', 'integer', 'exists:room_categories,id'],
            'room_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('rooms', 'room_number')->ignore($room?->id),
            ],
            'floor' => ['nullable', 'string', 'max:20'],
            'price_override' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['available', 'occupied', 'maintenance', 'inactive'])],
            'description' => ['nullable', 'string'],
            'amenities' => ['array'],
            'amenities.*' => ['integer', 'exists:amenities,id'],
            'images' => ['array', 'max:10'],
            'images.*' => ['image', 'max:4096'],
        ];
    }
}
