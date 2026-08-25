<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\RoleService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(protected RoleService $roleService)
    {
    }

    public function index()
    {
        return view('admin.roles.index');
    }

    /**
     * Server-side ajax source for the roles DataTable.
     */
    public function datatable()
    {
        return $this->roleService->datatable();
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
        ]);

        $role = $this->roleService->createRole($data);

        return redirect()
            ->route('admin.roles.permissions.edit', $role)
            ->with('success', 'Role created. Now select the permissions for this role.');
    }

    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name,' . $role->id],
        ]);

        $this->roleService->updateRole($role, $data);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Show the checkbox permission-assign page for a role.
     */
    public function editPermissions(Role $role)
    {
        $groupedPermissions = $this->roleService->permissionsGroupedByModule();
        $assignedPermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.permissions', compact('role', 'groupedPermissions', 'assignedPermissions'));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        $data = $request->validate([
            'permissions' => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $this->roleService->updateRolePermissions($role, $data['permissions'] ?? []);

        return redirect()->route('admin.roles.index')->with('success', 'Permissions updated for "' . $role->name . '".');
    }

    public function destroy(Role $role)
    {
        $this->roleService->deleteRole($role);

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted.');
    }
}
