@extends('admin.layouts.app')

@section('title', 'New Room')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>New Room</h1>
            <p>Add a room to a category, tag its amenities, and upload photos.</p>
        </div>
    </div>

    <div class="card" style="max-width:720px;">
        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.rooms._form')

            <button type="submit" class="btn btn-brass">Create Room</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
