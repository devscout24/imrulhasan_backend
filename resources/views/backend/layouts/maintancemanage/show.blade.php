@extends('backend.master')

@section('title', 'Service Request Details')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3>Service Request Details</h3>
        <small class="text-muted">
            View guest maintenance / customization request
        </small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('maintaince.index') }}" class="btn btn-secondary">
            ← Back to Requests
        </a>
    </div>
</div>

<div class="row">

    {{-- LEFT: REQUEST INFO --}}
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <strong>Request Information</strong>
            </div>
            <div class="card-body">

                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="180">Request ID</th>
                        <td>#{{ $request->id }}</td>
                    </tr>
                    <tr>
                        <th>Request Type</th>
                        <td>{{ $request->category->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Message</th>
                        <td>{{ $request->description }}</td>
                    </tr>
                    <tr>
                        <th>Requested At</th>
                        <td>{{ $request->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @php
                                $statusClass = match($request->status) {
                                    'pending' => 'warning',
                                    'in_progress' => 'info',
                                    'resolved' => 'success',
                                    'rejected' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">
                                {{ ucfirst(str_replace('_',' ', $request->status)) }}
                            </span>
                        </td>
                    </tr>
                </table>

            </div>
        </div>
    </div>

    {{-- RIGHT: BOOKING & USER INFO --}}
    <div class="col-md-4">

        {{-- Guest Info --}}
        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <strong>Guest Information</strong>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong>
                    {{ $request->user->name ?? $request->bookings->guest_name ?? 'N/A' }}
                </p>
                <p><strong>Phone:</strong>
                    {{ $request->user->phone ?? $request->bookings->guest_phone ?? 'N/A' }}
                </p>
            </div>
        </div>

        {{-- Apartment Info --}}
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                <strong>Apartment Information</strong>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong>
                    {{ $request->apartment->name ?? 'N/A' }}
                </p>
                <p><strong>Booking ID:</strong>
                    {{ $request->bookings->invoice_number ?? 'N/A' }}
                </p>
            </div>
        </div>

        {{-- Status Update --}}


    </div>
</div>

@endsection
