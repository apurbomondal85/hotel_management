@extends('admin.layouts.app')

@section('title', 'New Room Category')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>New Room Category</h1>
            <p>Define a room type — pricing, capacity, and size.</p>
        </div>
    </div>

    <div class="card" style="max-width:640px;">
        <form action="{{ route('admin.room-categories.store') }}" method="POST">
            @csrf
            @include('admin.room-categories._form')

            <button type="submit" class="btn btn-brass">Create Category</button>
            <a href="{{ route('admin.room-categories.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
