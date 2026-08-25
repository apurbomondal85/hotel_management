@extends('admin.layouts.app')

@section('title', 'New Employee')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>New Employee</h1>
            <p>Create an admin-panel account and assign it a role.</p>
        </div>
    </div>

    <div class="card" style="max-width:560px;">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Assign Role(s)</label>
                <div class="permission-group">
                    <div class="permission-group__grid">
                        @foreach ($roles as $role)
                            <label class="permission-check">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                                {{ $role->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
                @error('roles') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-brass">Create Employee</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
