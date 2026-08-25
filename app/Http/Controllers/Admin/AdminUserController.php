<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Admin\AdminUserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class AdminUserController extends Controller
{
    public function __construct(protected AdminUserService $adminUserService)
    {
    }

    public function index()
    {
        return view('admin.users.index');
    }

    /**
     * Server-side ajax source for the employees DataTable.
     */
    public function datatable()
    {
        return $this->adminUserService->datatable();
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $this->adminUserService->createAdmin($data, $data['roles'] ?? []);

        return redirect()->route('admin.users.index')->with('success', 'Employee created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $userRoles = $user->roles->pluck('name')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'userRoles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['active', 'inactive', 'banned'])],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $this->adminUserService->updateAdmin($user, $data, $data['roles'] ?? []);

        return redirect()->route('admin.users.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->adminUserService->deleteAdmin($user);

        return redirect()->route('admin.users.index')->with('success', 'Employee removed.');
    }
}
