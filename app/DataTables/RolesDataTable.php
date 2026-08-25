<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

/**
 * Same reusable shape as AdminUsersDataTable — copy this pattern for any
 * future listing (Rooms, Bookings, Guests, etc.).
 */
class RolesDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('permissions_badge', fn (Role $role) => '<span class="badge badge-muted">'.$role->permissions_count.' permissions</span>')
            ->addColumn('actions', function (Role $role) {
                $html = '<a href="'.route('admin.roles.permissions.edit', $role).'" class="btn btn-outline btn-sm">Permissions</a> ';
                $html .= '<a href="'.route('admin.roles.edit', $role).'" class="btn btn-outline btn-sm">Rename</a> ';

                if ($role->name !== 'admin') {
                    $destroy = route('admin.roles.destroy', $role);
                    $html .= '<form action="'.$destroy.'" method="POST" style="display:inline" onsubmit="return confirm(\'Delete this role?\')">'
                        .csrf_field().method_field('DELETE')
                        .'<button class="btn btn-danger btn-sm">Delete</button></form>';
                }

                return $html;
            })
            ->rawColumns(['permissions_badge', 'actions'])
            ->setRowId('id');
    }

    public function query(Role $model): Builder
    {
        return $model->newQuery()->withCount('permissions');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('roles-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'searchDelay' => 400,
                'language' => [
                    'search' => '',
                    'searchPlaceholder' => 'Search roles...',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->searchable(false),
            Column::make('name')->title('Role'),
            Column::computed('permissions_badge')->title('Permissions Assigned')->searchable(false)->orderable(false),
            Column::computed('actions')->title('Actions')->exportable(false)->printable(false)->width(220)->searchable(false)->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Roles_'.date('YmdHis');
    }
}
