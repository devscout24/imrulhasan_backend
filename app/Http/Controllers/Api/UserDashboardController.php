<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    use ApiResponse;

    public function userDashboard(Request $request)
    {
        try {
            /** ✅ Auth User (API Guard) */
            $user = Auth::guard('api')->user();

            if (!$user) {
                return $this->error('Unauthorized', 'User not authenticated', 401);
            }

            $userId = $user->id;

            /** =====================
             *  Dashboard Stats
             *  ===================== */
            $totalInquiry = Booking::where('user_id', $userId)->count();

            $pendingInquiry = Booking::where('user_id', $userId)
                ->where('status', 'pending')
                ->count();

            $confirmedInquiry = Booking::where('user_id', $userId)
                ->where('status', 'approved')
                ->count();

            /** =====================
             *  Upcoming Bookings
             *  ===================== */
            $upcomingBookings = Booking::with(['apartment.galleries'])
                ->where('user_id', $userId)
                ->where('status', 'approved')
                ->whereDate('check_in_date', '>=', now())
                ->orderBy('check_in_date', 'asc')
                ->get();

            $upcomingData = $upcomingBookings->map(function ($booking) {

                $apartment = $booking->apartment;

                $imageUrl = $apartment?->galleries?->first()?->image
                    ? asset($apartment->galleries->first()->image)
                    : 'https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg';

                $checkIn  = $booking->check_in_date ? Carbon::parse($booking->check_in_date) : null;
                $checkOut = $booking->check_out_date ? Carbon::parse($booking->check_out_date) : null;

                $nights = ($checkIn && $checkOut) ? $checkIn->diffInDays($checkOut) : 0;

                return [
                    'booking_id'       => $booking->id,
                    'user_id'          => $booking->user_id,
                    'image'            => $imageUrl,
                    'title'            => $apartment?->name ?? 'N/A',
                    'address'          => $apartment?->full_address ?? 'Address unavailable',
                    'check_in_date'    => $checkIn?->format('M d') ?? '—',
                    'check_out_date'   => $checkOut?->format('M d, Y') ?? '—',
                    'nights'           => $nights,
                    'booking_invoice'  => $booking->invoice_number ?? 'N/A',
                    'price_per_month'  => '$' . number_format(($apartment?->price_per_night ?? 0) * 30, 0),
                    'total_price'      => '$' . number_format(($apartment?->price_per_night ?? 0) * $nights, 0),
                    'status'           => $booking->status,
                    'guest_name'       => $booking->guest_name ?? 'Guest',
                    'guest_email'      => $booking->guest_email ?? '',
                ];
            });

            /** =====================
             *  Recent Bookings
             *  ===================== */
            $recentBookings = Booking::with(['apartment.galleries'])
                ->where('user_id', $userId)
                ->whereDate('check_in_date', '<=', now())
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get();

            $recentData = $recentBookings->map(function ($booking) {

                $apartment = $booking->apartment;

                $imageUrl = $apartment?->galleries?->first()?->image
                    ? asset($apartment->galleries->first()->image)
                    : 'https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg';

                $checkIn  = $booking->check_in_date ? Carbon::parse($booking->check_in_date) : null;
                $checkOut = $booking->check_out_date ? Carbon::parse($booking->check_out_date) : null;

                $nights = ($checkIn && $checkOut) ? $checkIn->diffInDays($checkOut) : 0;

                return [
                    'booking_id'      => $booking->id,
                     'user_id'         => $booking->user_id,
                    'image'           => $imageUrl,
                    'title'           => $apartment?->name ?? 'N/A',
                    'address'         => $apartment?->full_address ?? 'Address unavailable',
                    'check_in_date'   => $checkIn?->format('M d, Y') ?? '—',
                    'check_out_date'  => $checkOut?->format('M d, Y') ?? '—',
                    'nights'          => $nights,
                    'booking_invoice' => $booking->invoice_number ?? 'N/A',
                    'price_per_month' => '$' . number_format(($apartment?->price_per_night ?? 0) * 30, 0),
                    'total_price'     => '$' . number_format(($apartment?->price_per_night ?? 0) * $nights, 0),
                    'status'          => $booking->status,
                    'guest_name'      => $booking->guest_name ?? 'Guest',
                ];
            });

            /** =====================
             *  Final Response
             *  ===================== */
            $data = [
                'stats' => [
                    'total_inquiries'     => $totalInquiry,
                    'pending_inquiries'   => $pendingInquiry,
                    'confirmed_inquiries' => $confirmedInquiry,
                ],
                'upcoming_bookings' => $upcomingData,
                'recent_bookings'   => $recentData,
            ];

            return $this->success('Dashboard data fetched successfully.', $data);

        } catch (\Exception $e) {
            return $this->error(
                'Failed to load dashboard data.',
                $e->getMessage(),
                500
            );
        }
    }
}
