<?php

namespace App\Services\Admin;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleService
{
    /**
     * Server-side ajax payload for the roles listing DataTable.
     */
    public function datatable()
    {
        $query = Role::query()->withCount('permissions');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('permissions_badge', fn(Role $role) => '<span class="badge badge-muted">' . $role->permissions_count . ' permissions</span>')
            ->addColumn('action', fn(Role $role) => $this->getActionHtml($role))
            ->rawColumns(['permissions_badge', 'action'])
            ->make(true);
    }

    /**
     * Action-column buttons for a single row (Permissions / Rename / Delete).
     * The 'admin' role is protected and can never be deleted.
     */
    private function getActionHtml(Role $role): string
    {
        $html = '<a href="' . route('admin.roles.permissions.edit', $role) . '" class="btn btn-outline btn-sm">Permissions</a> ';
        $html .= '<a href="' . route('admin.roles.edit', $role) . '" class="btn btn-outline btn-sm">Rename</a> ';

        if ($role->name !== 'admin') {
            $destroy = route('admin.roles.destroy', $role);
            $html .= '<form action="' . $destroy . '" method="POST" style="display:inline" onsubmit="return confirm(\'Delete this role?\')">'
                . csrf_field() . method_field('DELETE')
                . '<button class="btn btn-danger btn-sm">Delete</button></form>';
        }

        return $html;
    }

    /**
     * Get all roles with their permission count, for the roles listing page.
     */
    public function allRoles()
    {
        return Role::withCount('permissions')->orderBy('name')->paginate(15);
    }

    /**
     * Get all permissions grouped by module (permission name convention: "module.action").
     * Used to render the checkbox groups on the permission-assign page.
     */
    public function permissionsGroupedByModule()
    {
        return Permission::orderBy('name')->get()->groupBy(function (Permission $permission) {
            return explode('.', $permission->name)[0];
        });
    }

    public function createRole(array $data): Role
    {
        return Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);
    }

    public function updateRole(Role $role, array $data): Role
    {
        $role->update(['name' => $data['name']]);

        return $role;
    }

    /**
     * Sync a role's permissions from an array of permission names/ids
     * (checkbox values submitted from the permission-assign form).
     */
    public function updateRolePermissions(Role $role, array $permissions): Role
    {
        $role->syncPermissions($permissions);

        return $role;
    }

    public function deleteRole(Role $role): bool
    {
        return (bool) $role->delete();
    }
}
