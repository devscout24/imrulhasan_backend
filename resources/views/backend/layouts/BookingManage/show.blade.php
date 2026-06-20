@extends('backend.master')

@section('title', 'Booking Details')

@section('content')

<div class="row mb-3">
    <div class="col-md-6">
        <h3>Booking Details</h3>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('booking.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    {{-- LEFT SIDE --}}
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <strong>Booking Information</strong>
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="30%">Invoice Number</th>
                        <td>{{ $booking->invoice_number }}</td>
                    </tr>
                    <tr>
                        <th>Booking Status</th>
                        <td>
                            <span class="badge bg-info">
                                {{ ucfirst(str_replace('_',' ',$booking->status)) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Calling Status</th>
                        <td>
                            <span class="badge bg-warning text-dark">
                                {{ ucfirst(str_replace('_',' ',$booking->calling_status)) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Check In</th>
                        <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Check Out</th>
                        <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Booked At</th>
                        <td>{{ $booking->created_at->format('d M Y h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- PRICE DETAILS --}}
        <div class="card">
            <div class="card-header bg-success text-white">
                <strong>Payment Summary</strong>
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th>Base Price</th>
                        <td>$ {{ number_format($booking->base_price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Tax</th>
                        <td>$ {{ number_format($booking->tax, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Total Price</th>
                        <td>
                            <strong class="text-success">
                                $ {{ number_format($booking->total_price, 2) }}
                            </strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- RIGHT SIDE --}}
    <div class="col-lg-4">
        {{-- APARTMENT --}}
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                <strong>Apartment Info</strong>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $booking->apartment->name ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ $booking->apartment->address ?? 'N/A' }}</p>
                <p><strong>Price/Night:</strong> $ {{ $booking->apartment->price_per_night ?? 'N/A' }}</p>
                <p><strong>Max Guests:</strong> {{ $booking->apartment->max_guests ?? 'N/A' }}</p>
            </div>
        </div>

        {{-- GUEST --}}
        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <strong>Guest Information</strong>
            </div>
            <div class="card-body">
                @if($booking->user)
                    <p><strong>Name:</strong> {{ $booking->user->name }}</p>
                    <p><strong>Email:</strong> {{ $booking->user->email }}</p>
                @else
                    <p><strong>Name:</strong> {{ $booking->guest_name }}</p>
                    <p><strong>Email:</strong> {{ $booking->guest_email }}</p>
                    <p><strong>Phone:</strong> {{ $booking->guest_phone }}</p>
                @endif
            </div>
        </div>

        {{-- MESSAGE --}}
        @if($booking->messege)
        <div class="card">
            <div class="card-header bg-warning">
                <strong>Special Request</strong>
            </div>
            <div class="card-body">
                {{ $booking->messege }}
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
