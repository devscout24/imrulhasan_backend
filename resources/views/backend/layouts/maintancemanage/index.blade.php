@extends('backend.master')

@section('title', 'Service Requests')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3>Guest Service Requests</h3>
        <small class="text-muted">
            Repair, design change & custom requests after booking
        </small>
    </div>
</div>

{{-- 🔁 BULK ACTION --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label">Bulk Request Status</label>
                <select id="bulk_status" class="form-select">
                    <option value="">Select Status</option>
                    <option value="pending">Pending</option>
                    <option value="resolved">Resolved</option>
                    <option value="rejected">Rejected</option>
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

{{-- 📊 TABLE --}}
<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered table-hover w-100" id="requestTable">
                <thead class="table-light">
                    <tr>
                        <th width="40">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>#</th>
                        <th>Apartment</th>
                        <th>Booking ID</th>
                        <th>Guest</th>
                        <th>Contact</th>
                        <th>Request Type</th>
                        <th>Request Message</th>
                        <th>Request Date</th>
                        <th>Status</th>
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

<script>
$(document).ready(function () {

    let table = $('#requestTable').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        lengthChange: false,
        ajax: {
            url: '{{ route('admin.requests.getData') }}'
        },
        columns: [
            { data: 'checkbox', orderable: false, searchable: false },
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'apartment' },
            { data: 'booking_id' },
            { data: 'guest_name' },
            { data: 'guest_phone' },
            { data: 'request_type' },
            { data: 'message' },
            { data: 'created_at' },
            { data: 'status', orderable: false },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    // Select all
    $('#selectAll').on('click', function () {
        $('.row-check').prop('checked', this.checked);
    });

    // Bulk update
    $('#bulkUpdateBtn').click(function () {

        let ids = $('.row-check:checked').map(function () {
            return $(this).val();
        }).get();

        if (ids.length === 0) {
            toastr.warning('Please select at least one request');
            return;
        }

        $.ajax({
            url: '{{ route('admin.requests.bulkUpdate') }}',
            method: 'POST',
            data: {
                ids: ids,
                status: $('#bulk_status').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                toastr.success(res.message);
                table.ajax.reload();
            },
            error: function () {
                toastr.error('Something went wrong');
            }
        });
    });


    $(document).on('change', '.request-status', function () {
        let requestId = $(this).data('id');
        let newStatus = $(this).val();

        $.ajax({
            url: '/admin/requests/update-status/' + requestId,
            method: 'POST',
            data: {
                status: newStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                toastr.success(res.message);
                table.ajax.reload();
            },
            error: function () {
                toastr.error('Something went wrong');
            }
        });
    });

});
</script>

@endpush
