@extends('backend.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- ========== Dashboard Cards Row ========== -->
    <div class="row g-4 mb-5">
        <!-- Today's Booking -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-primary text-white me-3 p-3 rounded">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Today's Booking</h6>
                        <h3 class="fw-bold mb-0">{{ $todaysBooking }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Booking -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-success text-white me-3 p-3 rounded">
                        <i class="bi bi-bookmark-check fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Booking</h6>
                        <h3 class="fw-bold mb-0">{{ $totalBooking }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Apartments -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-info text-white me-3 p-3 rounded">
                        <i class="bi bi-building fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Apartments</h6>
                        <h3 class="fw-bold mb-0">{{ $totalApartment }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Booking -->
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-warning text-white me-3 p-3 rounded">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Pending Booking</h6>
                        <h3 class="fw-bold mb-0">{{ $pendingBooking }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== Tables Row ========== -->
    <div class="row g-4 mb-5">
        <!-- Recent Pending Bookings Table -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">Recent Pending Bookings</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Apartment</th>
                                <th>User</th>
                                <th>Status</th>
                                <th>Booking Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($newBookingList as $key => $booking)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $booking->apartment->name ?? 'N/A' }}</td>
                                <td>{{ $booking->user->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-warning">{{ ucfirst($booking->status) }}</span>
                                </td>
                                <td>{{ $booking->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Apartments Table -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">Recent Apartments</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Price/Night</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($apartmentList as $key => $apartment)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $apartment->name }}</td>
                                <td>
                                    <span class="badge
                                        {{ $apartment->status == 'active' ? 'bg-success' :
                                           ($apartment->status == 'inactive' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ ucfirst(str_replace('_',' ', $apartment->status)) }}
                                    </span>
                                </td>
                                <td>${{ $apartment->price_per_night }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== Charts Row ========== -->
    <div class="row g-4 mb-5">
        <!-- Booking Status Pie Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">Booking Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="bookingPieChart" height="260"></canvas>
                </div>
            </div>
        </div>

        <!-- Apartment Status Bar Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">Apartment Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="apartmentChart" height="260"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Booking Pie Chart
    const bookingData = @json($pieChartData);
    new Chart(document.getElementById('bookingPieChart'), {
        type: 'doughnut',
        data: {
            labels: ['Approved','Completed','Pending','Cancelled','Unavailable'],
            datasets: [{
                data: [
                    bookingData.approved,
                    bookingData.completed,
                    bookingData.pending,
                    bookingData.cancelled,
                    bookingData.unavailable
                ],
                backgroundColor: [
                    '#22c55e','#0ea5e9','#f59e0b','#ef4444','#9ca3af'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Apartment Bar Chart
    const apartmentData = @json($apartmentChart);
    new Chart(document.getElementById('apartmentChart'), {
        type: 'bar',
        data: {
            labels: ['Active','Inactive','Maintenance'],
            datasets: [{
                label: 'Apartments',
                data: [
                    apartmentData.active,
                    apartmentData.inactive,
                    apartmentData.maintenance
                ],
                backgroundColor: [
                    '#22c55e','#ef4444','#facc15'
                ],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
