<?php

namespace App\Services\Admin;

use App\Models\Amenity;
use Illuminate\Validation\ValidationException;

class AmenityService
{
    public function allAmenities()
    {
        return Amenity::withCount('rooms')->orderBy('name')->get();
    }

    public function createAmenity(array $data): Amenity
    {
        return Amenity::create([
            'name' => $data['name'],
            'icon' => $data['icon'] ?? null,
        ]);
    }

    public function updateAmenity(Amenity $amenity, array $data): Amenity
    {
        $amenity->update([
            'name' => $data['name'],
            'icon' => $data['icon'] ?? null,
        ]);

        return $amenity;
    }

    public function deleteAmenity(Amenity $amenity): bool
    {
        if ($amenity->rooms()->exists()) {
            throw ValidationException::withMessages([
                'name' => 'This amenity is still attached to one or more rooms. Remove it from those rooms first.',
            ]);
        }

        return (bool) $amenity->delete();
    }
}
