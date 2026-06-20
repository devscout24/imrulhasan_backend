@extends('backend.master')

@section('title', 'Apartments List')

@section('content')

<div class="row mb-4">
    <div class="col-md-6">
        <h3>Apartments</h3>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('appartment.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add New Apartment
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover" id="apartmentTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Price/Night</th>
                    <th>Guests</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Save DataTable instance
    var table = $('#apartmentTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('appartment.getData') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'address', name: 'address' },
            { data: 'price_per_night', name: 'price_per_night' },
            { data: 'max_guests', name: 'max_guests' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // Toggle Status
    $(document).on('click', '.btn-status', function() {
        var id = $(this).data('id');
        if (!id) return;

        $.ajax({
            url: '/admin/apartment/toggle_status/' + id,
            type: 'POST',
            data: {_token: '{{ csrf_token() }}'},
            success: function(response) {
                table.ajax.reload();
                toastr.success(response.message || 'Status updated successfully.');
            },
            error: function() {
                toastr.error('Failed to update status.');
            }
        });
    });

    // Delete Apartment
    $(document).on('click', '.btn-delete', function() {
        var id = $(this).data('id');
        if (!id) return;

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/admin/apartment/delete/' + id,
                    type: 'POST',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function(response) {
                        table.ajax.reload();
                        toastr.success(response.message || 'Apartment deleted successfully.');
                    },
                    error: function() {
                        toastr.error('Failed to delete apartment.');
                    }
                });
            }
        });
    });
});
</script>
@endpush
