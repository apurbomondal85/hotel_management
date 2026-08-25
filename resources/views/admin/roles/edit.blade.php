@extends('admin.layouts.app')

@section('title', 'Edit Role')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Edit Role</h1>
            <p>Rename this role.</p>
        </div>
    </div>

    <div class="card" style="max-width:480px;">
        <form action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label" for="name">Role Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-brass">Save Changes</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
