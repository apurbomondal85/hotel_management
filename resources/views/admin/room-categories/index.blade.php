@extends('admin.layouts.app')

@section('title', 'Room Categories')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Room Categories</h1>
            <p>Room types such as Deluxe, Suite, or Standard, with their base pricing and capacity.</p>
        </div>
        @can('room_categories.create')
            <a href="{{ route('admin.room-categories.create') }}" class="btn btn-brass">+ New Category</a>
        @endcan
    </div>

    <div class="card">
        <div class="table-wrap">
            <table id="room-categories-table" class="data-table" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Capacity</th>
                        <th>Price / Night</th>
                        <th>Rooms</th>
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
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    class: 'text-center',
                    orderable: false,
                    searchable: false,
                    defaultContent: '-',
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'capacity',
                    name: 'capacity',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'price',
                    name: 'base_price'
                },
                {
                    data: 'rooms_count',
                    name: 'rooms_count',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'status_badge',
                    name: 'status',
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
                targets: [0, 4, 6]
            }, ];

            $('#room-categories-table').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: '{{ route('admin.room-categories.datatable') }}',
                },
                columns: columns,
                columnDefs: column_defs,
                language: {
                    searchPlaceholder: 'Search categories...',
                    search: '',
                },
            });
        });
    </script>
@endpush
