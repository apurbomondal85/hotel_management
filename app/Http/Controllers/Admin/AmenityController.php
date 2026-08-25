<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Services\Admin\AmenityService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AmenityController extends Controller
{
    public function __construct(protected AmenityService $amenityService)
    {
    }

    /**
     * Amenities are simple enough to manage from a single list+form page.
     */
    public function index()
    {
        $amenities = $this->amenityService->allAmenities();

        return view('admin.amenities.index', compact('amenities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $this->amenityService->createAmenity($data);

        return redirect()->route('admin.amenities.index')->with('success', 'Amenity added.');
    }

    public function update(Request $request, Amenity $amenity)
    {
        $data = $request->validate($this->rules($amenity));

        $this->amenityService->updateAmenity($amenity, $data);

        return redirect()->route('admin.amenities.index')->with('success', 'Amenity updated.');
    }

    public function destroy(Amenity $amenity)
    {
        try {
            $this->amenityService->deleteAmenity($amenity);
        } catch (ValidationException $e) {
            return redirect()->route('admin.amenities.index')->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()->route('admin.amenities.index')->with('success', 'Amenity removed.');
    }

    private function rules(?Amenity $amenity = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('amenities', 'name')->ignore($amenity?->id)],
            'icon' => ['nullable', 'string', 'max:50'],
        ];
    }
}
