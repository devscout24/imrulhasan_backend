<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Maintaince;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 use App\Traits\ApiResponse;
class MaintanceController extends Controller
{
    use ApiResponse;
    public function myBookingsInvoice()
    {
        try{
             $user=Auth::guard('api')->user()->id;
             $booking=Booking::where('user_id',$user)->where('status','approved')->get();
             $bookingData=$booking->map(function($booking){
                 $data=[
                     "booking_invoice"=>$booking->invoice_number,
                     "booking_id"=>$booking->id
                 ];
                 return $data;
             });
             return $this->success($bookingData,"invoice number list");

        }
        catch(\Exception $e){
            return $this->error([],$e->getMessage());
        }

    }

   public function MyBookingAmenityCategory($bookingId)
            {
                try {
                    $booking = Booking::with([
                        'apartment.apartment_amenities.amenity.category'
                    ])->where('invoice_number', $bookingId)->first();

                    $apartment = $booking->apartment;

                    if (!$apartment) {
                        return $this->error([], 'Apartment not found');
                    }


                    $categories = $apartment->apartment_amenities
                        ->filter(fn ($aa) => $aa->amenity && $aa->amenity->category)
                        ->map(fn ($aa) => $aa->amenity->category)
                        ->unique('id')
                        ->values()
                        ->map(function ($category) {
                            return [
                                'category_id'   => $category->id,
                                'category_name' => $category->name,
                            ];
                        });

                    return $this->success($categories, 'Amenity categories retrieved successfully');

                } catch (\Exception $e) {
                    return $this->error($e->getMessage());
                }
            }

            public function StoreApartmentAmenityRepairBooking(Request $request)
            {
                try {
                    $user = Auth::guard('api')->user()->id;
                    $booking = Booking::where('invoice_number', $request->invoice_number)->first();

                    if (!$booking) {
                        return $this->error([], 'Booking not found');
                    }

                    $maintaince=new Maintaince();
                    $maintaince->apartment_id=$booking->apartment_id;
                    $maintaince->booking_id=$booking->id;
                    $maintaince->amenity_category_id=$request->amenity_category_id;
                    $maintaince->user_id=$user;
                    $maintaince->description=$request->description;
                    $maintaince->save();

                    return $this->success($maintaince, 'Maintaince created successfully');


                }
                catch (\Exception $e) {
                    return $this->error($e->getMessage());
                }
            }


            public function getAllMaintainceRequest(){
                try {
                    $user = Auth::guard('api')->user()->id;
                    $maintaince=Maintaince::where('user_id',$user)->get();

                    $maintaince=$maintaince->map(function($maintaince){
                        $data=[
                            "booking_invoice"=>$maintaince->bookings->invoice_number,
                            "apartment_title"=>$maintaince->apartment->name,
                            "booking_id"=>$maintaince->booking_id,
                            "amenity_category_id"=>$maintaince->category->name,
                            "description"=>$maintaince->description,
                            "status"=>$maintaince->status,
                            "submitted_at"  => $maintaince->created_at
                                ? $maintaince->created_at->format('Y-m-d')
                                : "N/A",

                            "resolved_at" => $maintaince->resolved_date
                                ? \Carbon\Carbon::parse($maintaince->resolved_date)->format('Y-m-d')
                                : "N/A",
                        ];
                        return $data;
                    });
                    return $this->success($maintaince,"Maintaince request list");
                }
                catch (\Exception $e) {
                    return $this->error($e->getMessage());
                }
            }
}



