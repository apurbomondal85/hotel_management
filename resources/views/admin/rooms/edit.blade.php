@extends('admin.layouts.app')

@section('title', 'Edit Room')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Edit Room</h1>
            <p>Update room "{{ $room->room_number }}" — category, pricing, amenities, and photos.</p>
        </div>
    </div>

    <div class="card" style="max-width:720px;">
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.rooms._form')

            <button type="submit" class="btn btn-brass">Save Changes</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
