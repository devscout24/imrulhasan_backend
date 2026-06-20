<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Booking;
class MyBookingController extends Controller
{
    use ApiResponse;
public function myBookings($status)
{
    try {
        $userId = Auth::guard('api')->user()->id;
        $allowedStatuses = ['pending','approved','cancelled','completed','unavailable','no_show'];

        // Start query
        $bookingsQuery = Booking::with(['apartment', 'apartment.galleries'])
            ->where('user_id', $userId)
            ->orderBy('check_in_date', 'asc');

        // Apply status filter only if it's provided and not 'all'
        if ($status && $status !== 'all') {
            if (!in_array($status, $allowedStatuses)) {
                return $this->error([], 'Invalid booking status');
            }

            $bookingsQuery->where('status', $status);

            // Optional: future bookings only for approved
            if ($status === 'approved') {
                $bookingsQuery->whereDate('check_in_date', '>=', now()->toDateString());
            }
        }

        $bookings = $bookingsQuery->get();

        // Map to SPA-friendly structure
        $bookingData = $bookings->map(function ($booking) {
            $apartment = $booking->apartment;

            $imageUrl = $apartment?->galleries?->first()?->image
                ? asset(ltrim($apartment->galleries->first()->image, '/'))
                : 'https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg';

            $checkIn = $booking->check_in_date
                ? \Carbon\Carbon::createFromFormat('Y-m-d', $booking->check_in_date)
                : null;

            $checkOut = $booking->check_out_date
                ? \Carbon\Carbon::createFromFormat('Y-m-d', $booking->check_out_date)
                : null;

                $nights =$checkIn && $checkOut ? $checkIn->diffInDays($checkOut) : 0;
            return [
                'image' => $imageUrl,
                'title' => $apartment?->name ?? 'N/A',
                'address' => $apartment?->full_address ?? 'Address unavailable',
                'check_in_date' => $checkIn ? $checkIn->format('M d') : '—',
                'check_out_date' => $checkOut ? $checkOut->format('M d, Y') : '—',
                'booking_invoice' => $booking->invoice_number ?? 'N/A',
                'nights' => $nights,
                'price_per_month' => '$' . number_format($booking->apartment->price_per_night * 30, 0),
                // 'base_price' => '$' . number_format($booking->base_price, 0),
                'total_price' => '$' . number_format($booking->apartment->price_per_night*$nights, 0),

                'status' => $booking->status,
                'guest_name' => $booking->guest_name ?? 'Guest',
                'guest_email' => $booking->guest_email ?? '',
                'booking_id' => $booking->id,
            ];
        });

        return $this->success($bookingData, 'Bookings retrieved successfully');

    } catch (\Exception $e) {
        return $this->error($e->getMessage());
    }
}


}
