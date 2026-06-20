<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingManage extends Controller
{
    public function index(){
        return view('backend.layouts.BookingManage.index');
    }

  public function getData(Request $request)
{
    $query = Booking::with('apartment', 'user')->latest();

    if ($request->invoice) {
        $query->where('invoice_number', 'like', '%' . $request->invoice . '%');
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    if ($request->calling_status) {
        $query->where('calling_status', $request->calling_status);
    }

    return datatables()->of($query)
        ->addIndexColumn()

        ->addColumn('checkbox', fn($row) =>
            '<input type="checkbox" class="row-check" value="'.$row->id.'">'
        )

        ->addColumn('apartment', fn($row) =>
            $row->apartment->name ?? 'N/A'
        )

        ->addColumn('guest', fn($row) =>
            $row->user
                ? $row->user->name . ' (User)'
                : ($row->guest_name ?? 'Guest')
        )

        ->addColumn('created_at', fn($row) =>
            $row->created_at->format('Y-m-d')
        )

        ->addColumn('total_price', fn($row) =>
            '$ ' . number_format($row->total_price, 2)
        )

        ->addColumn('calling_status', fn($row) => '
            <select class="form-select form-select-sm calling-status"
                    data-id="'.$row->id.'">
                <option value="pending" '.($row->calling_status=='pending'?'selected':'').'>Pending</option>
                <option value="in_progress" '.($row->calling_status=='in_progress'?'selected':'').'>In Progress</option>
                <option value="called" '.($row->calling_status=='called'?'selected':'').'>Called</option>
            </select>
        ')

        ->addColumn('status', fn($row) => '
            <select class="form-select form-select-sm booking-status"
                    data-id="'.$row->id.'">
                <option value="pending" '.($row->status=='pending'?'selected':'').'>Pending</option>
                <option value="approved" '.($row->status=='approved'?'selected':'').'>Approved</option>
                <option value="cancelled" '.($row->status=='cancelled'?'selected':'').'>Cancelled</option>
                <option value="completed" '.($row->status=='completed'?'selected':'').'>Completed</option>
                <option value="unavailable" '.($row->status=='unavailable'?'selected':'').'>Unavailable</option>
                <option value="no_show" '.($row->status=='no_show'?'selected':'').'>No Show</option>
            </select>
        ')

        ->addColumn('action', fn($row) => '
            <a href="'.route('admin.bookings.show',$row->id).'"
               class="btn btn-sm btn-outline-primary me-1">
                <i class="bi bi-eye"></i>
            </a>

        ')

        ->rawColumns(['checkbox','calling_status','status','action'])
        ->make(true);
}


public function bulkUpdate(Request $request)
{


    $ids = $request->ids;
    $status = $request->status;
    $calling_status = $request->calling_status;

    foreach ($ids as $id) {
        $booking = Booking::findOrFail($id);
        $booking->status = $status??$booking->status;
        $booking->calling_status = $calling_status??$booking->calling_status;
        $booking->save();
    }

    return response()->json(['message' => 'Bookings updated successfully.']);
}


public function callingStatusUpdate(Request $request, $bookingId)
{
    $booking = Booking::findOrFail($bookingId);
    $booking->calling_status = $request->calling_status;
    $booking->save();

    return response()->json(['message' => 'Calling status updated successfully.']);

}

public function toggleStatus(Request $request, $id)
{
    $booking = Booking::findOrFail($id);
    $booking->status = $request->status;
    $booking->save();

    return response()->json(['message' => 'Booking status updated successfully.']);



}

public function show($id){
    $booking = Booking::with('apartment', 'user')->findOrFail($id);
    return view('backend.layouts.BookingManage.show', compact('booking'));

}

}
