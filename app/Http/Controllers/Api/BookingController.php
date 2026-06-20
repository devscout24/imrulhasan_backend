<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    use ApiResponse;
    public function storeApartmentBooking(Request $request)
    {

         $validator = Validator::make($request->all(), [
                        'apartment_id' => 'required|exists:apartments,id',

                        'user_id' => 'nullable|exists:users,id',


                        'guest_name'  => 'required|string',
                        'guest_email' => 'required|email',
                        'guest_phone' => 'required|string',


                        'check_in_date'  => 'required|date|after_or_equal:today',
                        'check_out_date' => 'required|date|after:check_in_date',


                        'base_price'  => 'required|numeric|min:0',
                        'tax'         => 'nullable|numeric|min:0',
                        'total_price' => 'required|numeric|min:0',

                        'messege' => 'nullable|string'
                    ]);

                    if ($validator->fails()) {
                        return $this->error($validator->errors(), 422);
                    }

       try{

            $user=Auth::guard('api')->user()->id;
            $booking =new Booking();
            $invoiceNumber = 'INV-' .random_int(100000, 999999);
            $booking->apartment_id = $request->apartment_id;
            $booking->user_id = $user?? null;
            $booking->guest_name = $request->guest_name ?? null;
            $booking->guest_email = $request->guest_email ?? null;
            $booking->guest_phone = $request->guest_phone ?? null;
            $booking->check_in_date = $request->check_in_date;
            $booking->check_out_date = $request->check_out_date;
            $booking->base_price = $request->base_price;
            $booking->tax = $request->tax ?? 0.00;
            $booking->invoice_number = $invoiceNumber;
            $booking->total_price = $request->total_price;
            $booking->messege = $request->messege ?? null;
            $booking->status = 'pending';
            $booking->save();
            return $this->success($booking, 'Booking created successfully', 200);

       }
      catch(\Exception $e){
        return $this->error($e->getMessage(), 500);
       }



    }
}
