@extends('admin.layouts.app')

@section('title', 'Assign Permissions')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Permissions — {{ $role->name }}</h1>
            <p>Check the actions this role is allowed to perform, then save.</p>
        </div>
    </div>

    <form action="{{ route('admin.roles.permissions.update', $role) }}" method="POST">
        @csrf @method('PUT')

        @foreach ($groupedPermissions as $module => $permissions)
            <div class="permission-group">
                <div class="permission-group__title">{{ str_replace('_', ' ', $module) }}</div>
                <div class="permission-group__grid">
                    @foreach ($permissions as $permission)
                        <label class="permission-check">
                            <input
                                type="checkbox"
                                name="permissions[]"
                                value="{{ $permission->name }}"
                                {{ in_array($permission->name, $assignedPermissions) ? 'checked' : '' }}
                            >
                            {{ explode('.', $permission->name)[1] ?? $permission->name }}
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button type="submit" class="btn btn-brass">Save Permissions</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">Back to Roles</a>
    </form>
@endsection
