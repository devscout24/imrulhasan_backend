<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\Booking;
use App\Models\Order;
use App\Models\OrderItemDetail;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BackendController extends Controller
{
    // dashboard show
public function index()
{
    // Today booking
    $todaysBooking = Booking::whereDate('created_at', Carbon::today())->count();

    // Booking status
    $approvedBooking   = Booking::where('status', 'approved')->count();
    $completedBooking  = Booking::where('status', 'completed')->count();
    $pendingBooking    = Booking::where('status', 'pending')->count();
    $cancelledBooking  = Booking::where('status', 'cancelled')->count();
    $unavailableBooking = Booking::where('status', 'unavailable')->count();

    // Apartment
    $totalApartment = Apartment::count();
    $activeApartment = Apartment::where('status', 'active')->count();
    $inactiveApartment = Apartment::where('status', 'inactive')->count();
    $maintenanceApartment = Apartment::where('status', 'under_maintenance')->count();

    $apartmentList = Apartment::latest()->take(10)->get();

    // Total booking
    $totalBooking = Booking::count();

    // Pending booking list
    $newBookingList = Booking::with('apartment')
        ->where('status', 'pending')
        ->latest()
        ->take(10)
        ->get();

    // Booking Pie Chart
    $pieChartData = [
        'approved'    => $approvedBooking,
        'completed'   => $completedBooking,
        'pending'     => $pendingBooking,
        'cancelled'   => $cancelledBooking,
        'unavailable' => $unavailableBooking,
    ];

    // Apartment Chart (Status Wise)
    $apartmentChart = [
        'active' => $activeApartment,
        'inactive' => $inactiveApartment,
        'maintenance' => $maintenanceApartment,
    ];

    return view('backend.layouts.dashboard', compact(
        'todaysBooking',
        'approvedBooking',
        'completedBooking',
        'pendingBooking',
        'cancelledBooking',
        'unavailableBooking',
        'totalBooking',
        'newBookingList',
        'pieChartData',
        'totalApartment',
        'apartmentList',
        'apartmentChart'
    ));
}


}
