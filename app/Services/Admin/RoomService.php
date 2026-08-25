<?php

namespace App\Services\Admin;

use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class RoomService
{
    /**
     * Server-side ajax payload for the rooms listing DataTable.
     */
    public function datatable()
    {
        $query = Room::with('category')->select('rooms.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('category', fn(Room $room) => $room->category?->name ?? '—')
            ->addColumn('price', fn(Room $room) => number_format($room->effective_price, 2))
            ->addColumn('status_badge', function (Room $room) {
                $class = match ($room->status) {
                    'available' => 'badge-success',
                    'occupied' => 'badge-warning',
                    'maintenance' => 'badge-danger',
                    default => 'badge-muted',
                };

                return '<span class="badge ' . $class . '">' . e(ucfirst($room->status)) . '</span>';
            })
            ->addColumn('action', fn(Room $room) => $this->getActionHtml($room))
            ->filterColumn('category', function ($query, string $keyword) {
                $query->whereHas('category', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    private function getActionHtml(Room $room): string
    {
        $edit = route('admin.rooms.edit', $room);
        $destroy = route('admin.rooms.destroy', $room);

        return '<a href="' . $edit . '" class="btn btn-outline btn-sm">Edit</a> '
            . '<form action="' . $destroy . '" method="POST" style="display:inline" onsubmit="return confirm(\'Delete this room? This also removes its photos.\')">'
            . csrf_field() . method_field('DELETE')
            . '<button class="btn btn-danger btn-sm">Delete</button></form>';
    }

    public function paginateRooms(int $perPage = 15)
    {
        return Room::with(['category', 'images'])->latest()->paginate($perPage);
    }

    /**
     * Create a room, sync its amenities, and store any uploaded photos.
     *
     * @param  array<int, UploadedFile>  $images
     */
    public function createRoom(array $data, array $amenityIds = [], array $images = []): Room
    {
        return DB::transaction(function () use ($data, $amenityIds, $images) {
            $room = Room::create([
                'room_category_id' => $data['room_category_id'],
                'room_number' => $data['room_number'],
                'floor' => $data['floor'] ?? null,
                'price_override' => $data['price_override'] ?? null,
                'status' => $data['status'] ?? 'available',
                'description' => $data['description'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $room->amenities()->sync($amenityIds);

            $this->storeImages($room, $images);

            return $room->fresh(['category', 'amenities', 'images']);
        });
    }

    /**
     * Update a room, resync amenities, append any newly uploaded photos.
     *
     * @param  array<int, UploadedFile>  $images
     */
    public function updateRoom(Room $room, array $data, array $amenityIds = [], array $images = []): Room
    {
        return DB::transaction(function () use ($room, $data, $amenityIds, $images) {
            $room->fill([
                'room_category_id' => $data['room_category_id'],
                'room_number' => $data['room_number'],
                'floor' => $data['floor'] ?? null,
                'price_override' => $data['price_override'] ?? null,
                'status' => $data['status'] ?? $room->status,
                'description' => $data['description'] ?? null,
            ])->save();

            $room->amenities()->sync($amenityIds);

            $this->storeImages($room, $images);

            return $room->fresh(['category', 'amenities', 'images']);
        });
    }

    public function deleteRoom(Room $room): bool
    {
        foreach ($room->images as $image) {
            $this->deleteImage($image);
        }

        return (bool) $room->delete();
    }

    /**
     * Store uploaded photos for a room. The very first photo of a room
     * (when it has none yet) is automatically flagged as primary.
     *
     * @param  array<int, UploadedFile>  $images
     */
    public function storeImages(Room $room, array $images): void
    {
        if (empty($images)) {
            return;
        }

        $hasPrimary = $room->images()->where('is_primary', true)->exists();
        $nextSort = (int) $room->images()->max('sort_order');

        foreach ($images as $image) {
            if (! $image instanceof UploadedFile) {
                continue;
            }

            $path = $image->store('rooms', 'public');
            $nextSort++;

            $room->images()->create([
                'path' => $path,
                'is_primary' => ! $hasPrimary,
                'sort_order' => $nextSort,
            ]);

            $hasPrimary = true;
        }
    }

    public function deleteImage(RoomImage $image): bool
    {
        Storage::disk('public')->delete($image->path);

        $wasPrimary = $image->is_primary;
        $room = $image->room;

        $deleted = (bool) $image->delete();

        if ($wasPrimary && $room) {
            $next = $room->images()->orderBy('sort_order')->first();
            $next?->update(['is_primary' => true]);
        }

        return $deleted;
    }

    public function setPrimaryImage(RoomImage $image): void
    {
        RoomImage::where('room_id', $image->room_id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
    }
}
