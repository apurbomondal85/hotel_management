@extends('admin.layouts.app')

@section('title', 'New Role')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>New Role</h1>
            <p>Give the role a name. You'll assign permissions on the next screen.</p>
        </div>
    </div>

    <div class="card" style="max-width:480px;">
        <form action="{{ route('admin.roles.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Role Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Housekeeping Supervisor" value="{{ old('name') }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-brass">Create &amp; Continue to Permissions</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
