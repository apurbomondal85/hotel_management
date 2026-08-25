<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class AdminUserService
{
    /**
     * Server-side ajax payload for the employees listing DataTable.
     * Only an admin-role user can see/manage the id=1 super admin account.
     */
    public function datatable()
    {
        $query = User::admins()->with('roles')->select('users.*');

        if (! Auth::user()->hasRole('admin')) {
            $query->where('users.id', '!=', 1);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('roles', fn(User $user) => $user->roles->pluck('name')->implode(', ') ?: '—')
            ->addColumn('status_badge', function (User $user) {
                $class = match ($user->status) {
                    'active' => 'badge-success',
                    'banned' => 'badge-danger',
                    default => 'badge-warning',
                };

                return '<span class="badge ' . $class . '">' . e($user->status) . '</span>';
            })
            ->addColumn('action', fn(User $user) => $this->getActionHtml($user))
            // Fixed: Parameter signature updated to 4 arguments with defaults
            ->filterColumn('roles', function ($query, string $keyword, string $str = '', string $column = '') {
                $query->whereHas('roles', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    /**
     * Action-column buttons for a single row (Edit / Delete).
     * A user can never delete their own account.
     */
    private function getActionHtml(User $user): string
    {
        $edit = route('admin.users.edit', $user);
        $html = '<a href="' . $edit . '" class="btn btn-outline btn-sm">Edit</a> ';

        if ($user->id !== Auth::id()) {
            $destroy = route('admin.users.destroy', $user);
            $html .= '<form action="' . $destroy . '" method="POST" style="display:inline" onsubmit="return confirm(\'Remove this employee?\')">'
                . csrf_field() . method_field('DELETE')
                . '<button class="btn btn-danger btn-sm">Delete</button></form>';
        }

        return $html;
    }

    /**
     * Paginated list of admin-type users (employees), for the users listing page.
     */
    public function paginateAdmins(int $perPage = 15)
    {
        return User::admins()->with('roles')->latest()->paginate($perPage);
    }

    /**
     * Create a new employee/admin user and assign one or more roles.
     */
    public function createAdmin(array $data, array $roleNames = []): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'user_type' => 'admin',
            'status' => $data['status'] ?? 'active',
            'created_by' => Auth::id(),
            'email_verified_at' => now(),
        ]);

        if (! empty($roleNames)) {
            $user->syncRoles($roleNames);
        }

        return $user;
    }

    public function updateAdmin(User $user, array $data, array $roleNames = []): User
    {
        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'] ?? $user->status,
        ]);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        $user->syncRoles($roleNames);

        return $user;
    }

    public function deleteAdmin(User $user): bool
    {
        return (bool) $user->delete();
    }
}
