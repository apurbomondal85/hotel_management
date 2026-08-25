@extends('admin.layouts.app')

@section('title', 'Amenities')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Amenities</h1>
            <p>The tags rooms can be attached to — Wi-Fi, AC, Sea View, and so on.</p>
        </div>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline">Back to Rooms</a>
    </div>

    <div style="display:flex; gap:24px; align-items:flex-start; flex-wrap:wrap;">
        @can('rooms.create')
            <div class="card" style="width:320px;">
                <div class="card__header">Add Amenity</div>
                <form action="{{ route('admin.amenities.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="name">Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Free Wi-Fi" value="{{ old('name') }}" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="icon">Icon (optional)</label>
                        <input type="text" id="icon" name="icon" class="form-control" placeholder="e.g. wifi" value="{{ old('icon') }}">
                        @error('icon') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-brass">Add</button>
                </form>
            </div>
        @endcan

        <div class="card" style="flex:1; min-width:420px;">
            <div class="card__header">All Amenities</div>

            <div style="display:flex; padding:10px 4px; font-size:.78rem; text-transform:uppercase; letter-spacing:.04em; opacity:.6;">
                <div style="flex:2;">Name</div>
                <div style="flex:1;">Icon</div>
                <div style="width:70px;" class="text-center">Rooms</div>
                <div style="width:190px;" class="text-center">Actions</div>
            </div>

            @forelse ($amenities as $amenity)
                <div style="display:flex; align-items:center; gap:10px; padding:10px 4px; border-top:1px solid rgba(0,0,0,.06);">
                    <form id="amenity-form-{{ $amenity->id }}" action="{{ route('admin.amenities.update', $amenity) }}" method="POST" style="display:contents;">
                        @csrf
                        @method('PUT')
                        <div style="flex:2;">
                            <input type="text" name="name" class="form-control" value="{{ $amenity->name }}" @unless(auth()->user()->can('rooms.edit')) disabled @endunless>
                        </div>
                        <div style="flex:1;">
                            <input type="text" name="icon" class="form-control" value="{{ $amenity->icon }}" @unless(auth()->user()->can('rooms.edit')) disabled @endunless>
                        </div>
                        <div style="width:70px;" class="text-center">{{ $amenity->rooms_count }}</div>
                        <div style="width:190px; display:flex; gap:6px; justify-content:center;">
                            @can('rooms.edit')
                                <button type="submit" class="btn btn-outline btn-sm">Save</button>
                            @endcan
                        </div>
                    </form>
                    @can('rooms.delete')
                        <form action="{{ route('admin.amenities.destroy', $amenity) }}" method="POST" onsubmit="return confirm('Remove this amenity?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    @endcan
                </div>
            @empty
                <p class="form-hint" style="padding:10px 4px;">No amenities yet — add the first one on the left.</p>
            @endforelse
        </div>
    </div>
@endsection
