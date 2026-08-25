@php
    $room = $room ?? null;
    $roomAmenityIds = $roomAmenityIds ?? [];
@endphp

<div style="display:flex; gap:16px;">
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="room_category_id">Room Category</label>
        <select id="room_category_id" name="room_category_id" class="form-control" required>
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (int) old('room_category_id', $room->room_category_id ?? '') === $category->id ? 'selected' : '' }}>
                    {{ $category->name }} ({{ number_format($category->base_price, 2) }})
                </option>
            @endforeach
        </select>
        @error('room_category_id') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="room_number">Room Number</label>
        <input type="text" id="room_number" name="room_number" class="form-control" placeholder="e.g. 101" value="{{ old('room_number', $room->room_number ?? '') }}" required>
        @error('room_number') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>

<div style="display:flex; gap:16px;">
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="floor">Floor</label>
        <input type="text" id="floor" name="floor" class="form-control" placeholder="e.g. 2nd Floor" value="{{ old('floor', $room->floor ?? '') }}">
        @error('floor') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="price_override">Price Override / Night</label>
        <input type="number" step="0.01" min="0" id="price_override" name="price_override" class="form-control" placeholder="Leave blank to use category price" value="{{ old('price_override', $room->price_override ?? '') }}">
        @error('price_override') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-control">
            @foreach (['available' => 'Available', 'occupied' => 'Occupied', 'maintenance' => 'Maintenance', 'inactive' => 'Inactive'] as $value => $label)
                <option value="{{ $value }}" {{ old('status', $room->status ?? 'available') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="description">Description</label>
    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $room->description ?? '') }}</textarea>
    @error('description') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label">Amenities</label>
    <div class="permission-group">
        <div class="permission-group__grid">
            @forelse ($amenities as $amenity)
                <label class="permission-check">
                    <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" {{ in_array($amenity->id, old('amenities', $roomAmenityIds)) ? 'checked' : '' }}>
                    {{ $amenity->name }}
                </label>
            @empty
                <span class="form-hint">No amenities yet — <a href="{{ route('admin.amenities.index') }}">add some first</a>.</span>
            @endforelse
        </div>
    </div>
    @error('amenities') <div class="form-error">{{ $message }}</div> @enderror
</div>

@if ($room && $room->images->isNotEmpty())
    <div class="form-group">
        <label class="form-label">Current Photos</label>
        <div style="display:flex; flex-wrap:wrap; gap:12px;">
            @foreach ($room->images as $image)
                <div style="width:120px;">
                    <img src="{{ $image->url }}" alt="Room photo" style="width:120px; height:90px; object-fit:cover; border-radius:6px; border:1px solid rgba(0,0,0,.1);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:4px;">
                        @if ($image->is_primary)
                            <span class="badge badge-success" style="font-size:.68rem;">Cover</span>
                        @else
                            <form action="{{ route('admin.room-images.primary', $image) }}" method="POST" style="display:inline">
                                @csrf @method('PUT')
                                <button type="submit" class="btn btn-outline btn-sm" style="padding:2px 8px; font-size:.68rem;">Set Cover</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.room-images.destroy', $image) }}" method="POST" style="display:inline" onsubmit="return confirm('Remove this photo?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="padding:2px 8px; font-size:.68rem;">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="form-group">
    <label class="form-label" for="images">{{ $room ? 'Add More Photos' : 'Photos' }}</label>
    <input type="file" id="images" name="images[]" class="form-control" accept="image/*" multiple>
    <div class="form-hint">Up to 10 images, 4MB each. The first photo uploaded becomes the cover photo automatically.</div>
    @error('images') <div class="form-error">{{ $message }}</div> @enderror
    @error('images.*') <div class="form-error">{{ $message }}</div> @enderror
</div>
