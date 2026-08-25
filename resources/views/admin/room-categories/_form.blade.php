@php
    $category = $category ?? null;
@endphp

<div class="form-group">
    <label class="form-label" for="name">Category Name</label>
    <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Deluxe Room" value="{{ old('name', $category->name ?? '') }}" required>
    @error('name') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label" for="description">Description</label>
    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div style="display:flex; gap:16px;">
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="base_price">Base Price / Night</label>
        <input type="number" step="0.01" min="0" id="base_price" name="base_price" class="form-control" value="{{ old('base_price', $category->base_price ?? '') }}" required>
        @error('base_price') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="size_sqft">Size (sq ft)</label>
        <input type="number" min="0" id="size_sqft" name="size_sqft" class="form-control" value="{{ old('size_sqft', $category->size_sqft ?? '') }}">
        @error('size_sqft') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>

<div style="display:flex; gap:16px;">
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="capacity_adults">Adult Capacity</label>
        <input type="number" min="1" max="20" id="capacity_adults" name="capacity_adults" class="form-control" value="{{ old('capacity_adults', $category->capacity_adults ?? 2) }}" required>
        @error('capacity_adults') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <div class="form-group" style="flex:1;">
        <label class="form-label" for="capacity_children">Child Capacity</label>
        <input type="number" min="0" max="20" id="capacity_children" name="capacity_children" class="form-control" value="{{ old('capacity_children', $category->capacity_children ?? 0) }}">
        @error('capacity_children') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="status">Status</label>
    <select id="status" name="status" class="form-control">
        <option value="active" {{ old('status', $category->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ old('status', $category->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
    </select>
    @error('status') <div class="form-error">{{ $message }}</div> @enderror
</div>
