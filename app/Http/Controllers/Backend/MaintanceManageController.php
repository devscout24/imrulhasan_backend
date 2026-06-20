<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Maintaince;
use Illuminate\Http\Request;
   use Yajra\DataTables\Facades\DataTables;
class MaintanceManageController extends Controller
{
    public function index()
    {
        return view('backend.layouts.maintancemanage.index');
    }




public function getData(Request $request)
{
    if ($request->ajax()) {

        $data = Maintaince::with(['apartment', 'user', 'category', 'bookings'])
            ->latest();

        return DataTables::of($data)
            ->addIndexColumn()

            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" class="row-check" value="'.$row->id.'">';
            })

            ->addColumn('apartment', function ($row) {
                return $row->apartment->name ?? 'N/A';
            })

            ->addColumn('booking_id', function ($row) {
                return $row->bookings->invoice_number ?? 'N/A';
            })

            ->addColumn('guest_name', function ($row) {
                return $row->user->name ?? $row->bookings->guest_name ?? 'N/A';
            })

            ->addColumn('guest_phone', function ($row) {
                return $row->user->phone ?? $row->bookings->guest_phone ?? 'N/A';
            })

            ->addColumn('request_type', function ($row) {
                return $row->category->name ?? 'N/A';
            })

            ->addColumn('message', function ($row) {
                return Str::limit($row->description, 40);
            })

            ->addColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y');
            })

            ->addColumn('status', function ($row) {
                return match ($row->status) {
                    'pending' => '<span class="badge bg-warning">Pending</span>',
                    'resolved' => '<span class="badge bg-success">Resolved</span>',
                    'rejected' => '<span class="badge bg-danger">Rejected</span>',

                };
            })

           ->addColumn('action', function ($row) {

                    return '
                    <div class="btn-group" role="group" aria-label="Basic outlined example">
                        <select class="form-select form-select-sm request-status"
                                data-id="'.$row->id.'">
                            <option value="pending" '.($row->status=='pending'?'selected':'').'>Pending</option>

                            <option value="resolved" '.($row->status=='resolved'?'selected':'').'>Resolved</option>
                            <option value="rejected" '.($row->status=='rejected'?'selected':'').'>Rejected</option>
                        </select>

                         <a href="'.route('admin.bookings.request.maintaince',$row->id).'"
               class="btn btn-sm btn-outline-primary me-1 m-2">
                <i class="bi bi-eye"></i>
            </a>
            </div>
                    ';
                })

            ->rawColumns(['checkbox', 'status', 'action'])
            ->make(true);
    }
}

public function bulkUpdate(Request $request)
{
    $ids = $request->ids;
    $status = $request->status;

    Maintaince::whereIn('id', $ids)->update(['status' => $status]);

    return response()->json(['success' => true]);

}

public function updateStatus(Request $request, $id)
{

    $status = $request->status;
    Maintaince::findOrFail($id)->update(['status' => $status, 'resolved_date' => now()]);

    return response()->json(['success' => true]);
}

public function show($id)
{
    $request = Maintaince::with(['apartment', 'user', 'category', 'bookings'])->findOrFail($id);
    return view('backend.layouts.maintancemanage.show', compact('request'));
}

}
