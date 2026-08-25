@extends('admin.layouts.app')

@section('title', 'Edit Room Category')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Edit Room Category</h1>
            <p>Update pricing, capacity, or status for "{{ $category->name }}".</p>
        </div>
    </div>

    <div class="card" style="max-width:640px;">
        <form action="{{ route('admin.room-categories.update', $category) }}" method="POST">
            @csrf @method('PUT')
            @include('admin.room-categories._form')

            <button type="submit" class="btn btn-brass">Save Changes</button>
            <a href="{{ route('admin.room-categories.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
