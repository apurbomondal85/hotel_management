<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/**
 * Reusable, project-wide DataTable class for the admin "Employees" listing.
 * Follows the standard Yajra scaffold (php artisan make:datatable) so any
 * future module (Rooms, Bookings, Guests, etc.) can copy this exact shape.
 */
class AdminUsersDataTable extends DataTable
{
    /**
     * Build the server-side ajax response.
     */
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('roles', fn (User $user) => $user->roles->pluck('name')->implode(', ') ?: '—')
            ->addColumn('status_badge', function (User $user) {
                $class = match ($user->status) {
                    'active' => 'badge-success',
                    'banned' => 'badge-danger',
                    default => 'badge-warning',
                };

                return '<span class="badge '.$class.'">'.e($user->status).'</span>';
            })
            ->addColumn('actions', function (User $user) {
                $edit = route('admin.users.edit', $user);
                $html = '<a href="'.$edit.'" class="btn btn-outline btn-sm">Edit</a> ';

                if ($user->id !== auth()->id()) {
                    $destroy = route('admin.users.destroy', $user);
                    $html .= '<form action="'.$destroy.'" method="POST" style="display:inline" onsubmit="return confirm(\'Remove this employee?\')">'
                        .csrf_field().method_field('DELETE')
                        .'<button class="btn btn-danger btn-sm">Delete</button></form>';
                }

                return $html;
            })
            ->filterColumn('roles', function (Builder $query, string $keyword) {
                $query->whereHas('roles', fn (Builder $q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->rawColumns(['status_badge', 'actions'])
            ->setRowId('id');
    }

    /**
     * The base (unpaginated, unsorted) query. DataTables applies
     * search/order/paging on top of this.
     */
    public function query(User $model): Builder
    {
        return $model->newQuery()->admins()->with('roles')->select('users.*');
    }

    /**
     * Client-side DataTables.net init options — kept here so the JS in the
     * Blade view stays a one-liner and every listing page configures the
     * same way (search delay, ordering, language, etc.).
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('employees-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'searchDelay' => 400,
                'language' => [
                    'search' => '',
                    'searchPlaceholder' => 'Search employees...',
                ],
            ]);
    }

    /**
     * Column definitions shared by both the html() builder above and,
     * if you ever move to full @datatables Blade-JS scaffolding, the view.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->searchable(false),
            Column::make('name'),
            Column::make('email'),
            Column::computed('roles')->title('Role')->orderable(false),
            Column::computed('status_badge')->title('Status')->searchable(false)->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->width(160)->searchable(false)->orderable(false),
        ];
    }

    /**
     * Export/print filename, used only if export buttons are enabled later.
     */
    protected function filename(): string
    {
        return 'Employees_'.date('YmdHis');
    }
}
