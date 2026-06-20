@extends('backend.master')

@section('title', 'Bookings List')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3>All Bookings</h3>
    </div>
</div>

{{-- 🔍 FILTER CARD --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label">Invoice Number</label>
                <input type="text" id="invoice_filter" class="form-control" placeholder="INV-XXXX">
            </div>

            <div class="col-md-3">
                <label class="form-label">Booking Status</label>
                <select id="status_filter" class="form-select">
                     <option value="">All</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="completed">Completed</option>
                     <option value="unavailable">Unavailable</option>
                    <option value="no_show">No Show</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Calling Status</label>
                <select id="calling_status_filter" class="form-select">
                    <option value="">All</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="called">Called</option>
                </select>
            </div>

            <div class="col-md-3">
                <button id="filterBtn" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>

        </div>
    </div>
</div>

{{-- 🔁 BULK ACTION CARD --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label">Bulk Booking Status</label>
                <select id="bulk_status" class="form-select">
                    <option value="">Select Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="completed">Completed</option>
                     <option value="unavailable">Unavailable</option>
                    <option value="no_show">No Show</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Bulk Calling Status</label>
                <select id="bulk_calling_status" class="form-select">
                    <option value="">Select Call Status</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="called">Called</option>
                </select>
            </div>

            <div class="col-md-4">
                <button id="bulkUpdateBtn" class="btn btn-success w-100">
                    <i class="bi bi-arrow-repeat"></i> Update Selected
                </button>
            </div>

        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- 📊 TABLE --}}
<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover w-100" id="bookingTable">
                <thead class="table-light">
                    <tr>
                        <th>
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>#</th>
                        <th>Invoice</th>
                        <th>Apartment</th>
                        <th>Guest</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Total Price</th>
                        <th>Call Status</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>
</div>


@endsection

@push('scripts')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {

    let table = $('#bookingTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.bookings.getData') }}',
            data: function (d) {
                d.invoice = $('#invoice_filter').val();
                d.status = $('#status_filter').val();
                d.calling_status = $('#calling_status_filter').val();
            }
        },
        columns: [
            {
                data: 'checkbox',
                orderable: false,
                searchable: false
            },
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'invoice_number' },
            { data: 'apartment' },
            { data: 'guest' },
            { data: 'check_in_date' },
            { data: 'check_out_date' },
            { data: 'total_price' },
            { data: 'calling_status', orderable: false, searchable: false },
            { data: 'status', orderable: false, searchable: false },
            { data: 'created_at' },
            { data: 'action', orderable: false, searchable: false },
        ]
    });


   $(document).on('change', '.calling-status', function () {
        let bookingId = $(this).data('id');
        let newStatus = $(this).val();

        $.ajax({
            url: '/admin/bookings/update-calling-status/' + bookingId,
            method: 'POST',
            data: {
                calling_status: newStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                toastr.success('Calling status updated successfully');
                table.ajax.reload();
            },
            error: function (xhr) {
                toastr.error('An error occurred while updating calling status');
            }
        });
    });

    $(document).on('change', '.booking-status', function () {
        let bookingId = $(this).data('id');
        let newStatus = $(this).val();

        $.ajax({
            url: '/admin/bookings/toggle-status/' + bookingId,
            method: 'POST',
            data: {
                status: newStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                toastr.success('Booking status updated successfully');
                table.ajax.reload();
            },
            error: function (xhr) {
                toastr.error('An error occurred while updating booking status');
            }
        });
    });






    $('#filterBtn').click(function () {
        table.ajax.reload();
    });

    $('#selectAll').on('click', function () {
        $('.row-check').prop('checked', this.checked);
    });

    $('#bulkUpdateBtn').click(function () {

        let ids = $('.row-check:checked').map(function () {
            return $(this).val();
        }).get();

        if (ids.length === 0) {
            toastr.warning('Please select at least one booking');
            return;
        }

       $.ajax({
            url: '{{ route('admin.bookings.bulkUpdate') }}',
            method: 'POST',
            data: {
                ids: ids,
                status: $('#bulk_status').val()??null,
                calling_status: $('#bulk_calling_status').val()??null,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                toastr.success(response.message);
                table.ajax.reload();
            },
            error: function (xhr) {
                toastr.error('An error occurred while updating bookings');
            }
        });

    });

});
</script>
@endpush
