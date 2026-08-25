@extends('admin.layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Employees</h1>
            <p>Admin panel users — front desk, managers and other staff accounts.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-brass">+ New Employee</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table id="employees-table" class="data-table" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            let columns = [{
                    data: null,
                    name: 'DT_RowIndex',
                    class: 'text-center',
                    orderable: false,
                    searchable: false,
                    defaultContent: '-', // Missing key error/warning block korbe
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1; // Auto 1, 2, 3... index
                    }
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                {
                    data: 'roles',
                    name: 'roles',
                    orderable: false
                },
                {
                    data: 'status_badge',
                    name: 'status_badge',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                }
            ];

            $('#employees-table').DataTable({ // Table ID matching ensure korun
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: '{{ route('admin.users.datatable') }}', // ba apnar user datatable route
                },
                columns: columns,
                columnDefs: [{
                    className: 'text-center',
                    targets: [0, 5]
                }],
                language: {
                    searchPlaceholder: 'Search employees...',
                    search: '',
                },
            });
        });
    </script>
@endpush
