@extends('admin.layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Roles &amp; Permissions</h1>
            <p>Create roles and control what each role can access in the admin panel.</p>
        </div>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-brass">+ New Role</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table id="roles-table" class="data-table" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role</th>
                        <th>Permissions Assigned</th>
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
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    class: 'text-center',
                    orderable: false,
                    searchable: false,
                    defaultContent: '-', // Key missing thakle warning ashte dibe na
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1; // 1, 2, 3... auto page index
                    }
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'permissions_badge',
                    name: 'permissions_badge',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                },
            ];

            let column_defs = [{
                className: 'text-center',
                targets: [0, 3]
            }, ];

            $('#roles-table').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: '{{ route('admin.roles.datatable') }}',
                },
                columns: columns,
                columnDefs: column_defs,
                language: {
                    searchPlaceholder: 'Search roles...',
                    search: '',
                },
            });
        });
    </script>
@endpush
