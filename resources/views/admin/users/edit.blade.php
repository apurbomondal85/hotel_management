@extends('admin.layouts.app')

@section('title', 'Edit Employee')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Edit Employee</h1>
            <p>Update details or change this employee's role.</p>
        </div>
    </div>

    <div class="card" style="max-width:560px;">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">New Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="banned" {{ $user->status === 'banned' ? 'selected' : '' }}>Banned</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Assign Role(s)</label>
                <div class="permission-group">
                    <div class="permission-group__grid">
                        @foreach ($roles as $role)
                            <label class="permission-check">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" {{ in_array($role->name, old('roles', $userRoles)) ? 'checked' : '' }}>
                                {{ $role->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-brass">Save Changes</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Cancel</a>
        </form>
    </div>
@endsection
