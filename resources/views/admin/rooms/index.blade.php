@extends('admin.layouts.app')

@section('title', 'Rooms')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>Rooms</h1>
            <p>Individual rooms, their category, pricing, and status.</p>
        </div>
        <div>
            @can('rooms.view')
                <a href="{{ route('admin.amenities.index') }}" class="btn btn-outline">Manage Amenities</a>
            @endcan
            @can('rooms.create')
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-brass">+ New Room</a>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table id="rooms-table" class="data-table" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Room #</th>
                        <th>Category</th>
                        <th>Floor</th>
                        <th>Price / Night</th>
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
                    data: 'room_number',
                    name: 'room_number'
                },
                {
                    data: 'category',
                    name: 'category'
                },
                {
                    data: 'floor',
                    name: 'floor'
                },
                {
                    data: 'price',
                    name: 'price_override'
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
                targets: [0, 6]
            }, ];

            $('#rooms-table').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: '{{ route('admin.rooms.datatable') }}',
                },
                columns: columns,
                columnDefs: column_defs,
                language: {
                    searchPlaceholder: 'Search rooms...',
                    search: '',
                },
            });
        });
    </script>
@endpush
