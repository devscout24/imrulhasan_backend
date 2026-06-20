<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\AppartmentLove;
use App\Models\Booking;
use App\Traits\ApiResponse;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ApartmentApiController extends Controller
{
    use ApiResponse;
   public function getApartmentsList()
{
    try {
        $apartments = Apartment::with(['apartment_amenities.amenity', 'galleries'])->where('status', 'active')
            ->get();

        $response = $apartments->map(function ($apartment) {

            $images = $apartment->galleries->map(function ($gallery) {
                return asset($gallery->image);
            })->values();


            $amenities = $apartment->apartment_amenities
                ->map(function ($aa) {
                    return [
                        'id' => $aa->amenity_id,
                        'name' => $aa->amenity->name ?? 'N/A',
                        'icon' => $aa->amenity->icon ? asset($aa->amenity->icon) : null,
                    ];
                })
                ->shuffle()
                ->take(5)
                ->values();


            $nightly = (float) $apartment->price_per_night;
            $monthly = round($nightly * 30, 2);

            return [
                'id' => $apartment->id,
                'name' => $apartment->name,
                'short_description' => $apartment->short_description,
                'full_address' => $apartment->full_address,
                'bedrooms' => $apartment->bedrooms,
                'bathrooms' => $apartment->bathrooms,
                'max_guests' => $apartment->max_guests,
                'square_feet' => $apartment->square_feet,
                'status' => $apartment->status,
                'is_featured' => $apartment->is_featured === 'featured',
                'pricing' => [
                    'nightly' => $nightly,
                    'monthly' => $monthly,
                ],
                'images' => $images,
                'amenities' => $amenities,
                'latitude' => $apartment->latitude,
                'longitude' => $apartment->longitude,
            ];
        });

        return $this->success($response,'Apartments retrieved successfully');

    } catch (\Exception $e) {
        return $this->error('Failed to retrieve apartments', 500);
    }

}


  public function getApartmentDetails($id)
{
    try {
        $singleApartment = Apartment::with([
            'apartment_amenities.amenity.category',
            'galleries'
        ])
        ->where('id', $id)
        ->where('status', 'active')
        ->first();

        if (!$singleApartment) {
            return $this->error([],'Apartment not found', 404);
        }

        // Apartment images
        $images = $singleApartment->galleries->map(function ($gallery) {
            return asset($gallery->image);
        })->values();

        // Group amenities by category
        $groupedAmenities = $singleApartment->apartment_amenities
            ->groupBy(function ($aa) {
                return $aa->amenity->category->name ?? 'Uncategorized';
            })
            ->map(function ($items) {
                return $items->map(function ($aa) {
                    return [
                        'id' => $aa->amenity_id,
                        'name' => $aa->amenity->name ?? 'N/A',
                        'icon' => $aa->amenity->icon ? asset($aa->amenity->icon) : null,
                    ];
                })->values();
            });

        // Build final response
        $data = [
            'id' => $singleApartment->id,
            'name' => $singleApartment->name,
            'short_description' => $singleApartment->short_description,
            'full_address' => $singleApartment->full_address,
            'bedrooms' => $singleApartment->bedrooms,
            'bathrooms' => $singleApartment->bathrooms,
            'description' => $singleApartment->description,
            'max_guests' => $singleApartment->max_guests,
            'square_feet' => $singleApartment->square_feet,
            'price'=>[
                'nightly' => (float) $singleApartment->price_per_night,
                'monthly' => round((float) $singleApartment->price_per_night * 30, 2),
            ],
            'status' => $singleApartment->status,
            'images' => $images,
            'amenities_by_category' => $groupedAmenities,
            'latitude' => $singleApartment->latitude,
            'longitude' => $singleApartment->longitude,
        ];

        return $this->success($data, 'Apartment details retrieved successfully');

    } catch (\Exception $e) {

        return $this->error([],'Failed to retrieve apartment details');
    }
}



public function getApartmentCalendar($id)
{
    $bookings = Booking::where('apartment_id', $id)
        ->where('status', 'approved')
        ->get();
    //    dd($bookings);
    $unavailableDates = [];

    foreach ($bookings as $booking) {
        $period = new DatePeriod(
            new DateTime($booking->check_in_date),
            new DateInterval('P1D'),
            new DateTime($booking->check_out_date)
        );

        foreach ($period as $date) {
            $unavailableDates[] = $date->format('Y-m-d');
        }
    }

    return $this->success([
        'unavailable_dates' => $unavailableDates,
        'minimum_stay' => 30
    ]);
}

 public function searchApartments(Request $request)
{
    try {
        $query = Apartment::where('status', 'active');


        if ($request->filled('location')) {
            $query->where('full_address', 'like', '%' . $request->location . '%');
        }


        if ($request->filled('check_in_date') && $request->filled('check_out_date')) {
            $checkIn  = $request->check_in_date;
            $checkOut = $request->check_out_date;

            $query->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                $q->where('status', 'confirmed')
                  ->where(function ($q2) use ($checkIn, $checkOut) {
                      $q2->where('check_in_date', '<', $checkOut)
                         ->where('check_out_date', '>', $checkIn);
                  });
            });
        }

        $priceType = $request->price_type ?? 'nightly';

        if ($request->filled('min_price')) {
            if ($priceType === 'monthly') {
                $query->whereRaw('(price_per_night * 30) >= ?', [$request->min_price]);
            } else {
                $query->where('price_per_night', '>=', $request->min_price);
            }
        }

        if ($request->filled('max_price')) {
            if ($priceType === 'monthly') {
                $query->whereRaw('(price_per_night * 30) <= ?', [$request->max_price]);
            } else {
                $query->where('price_per_night', '<=', $request->max_price);
            }
        }


        $apartments = $query->with(['apartment_amenities.amenity', 'galleries'])->get();


        $response = $apartments->map(function ($apartment) {
            $images = $apartment->galleries->map(function ($gallery) {
                return asset($gallery->image);
            })->values();

            $amenities = $apartment->apartment_amenities
                ->map(function ($aa) {
                    return [
                        'id' => $aa->amenity_id,
                        'name' => $aa->amenity->name ?? 'N/A',
                        'icon' => $aa->amenity->icon ? asset($aa->amenity->icon) : null,
                    ];
                })
                ->shuffle()
                ->take(5)
                ->values();

            $nightly = (float) $apartment->price_per_night;
            $monthly = round($nightly * 30, 2);

            return [
                'id' => $apartment->id,
                'name' => $apartment->name,
                'short_description' => $apartment->short_description,
                'full_address' => $apartment->full_address,
                'bedrooms' => $apartment->bedrooms,
                'bathrooms' => $apartment->bathrooms,
                'max_guests' => $apartment->max_guests,
                'square_feet' => $apartment->square_feet,
                'status' => $apartment->status,
                'is_featured' => $apartment->is_featured === 'featured',
                'pricing' => [
                    'nightly' => $nightly,
                    'monthly' => $monthly,
                ],
                'images' => $images,
                'amenities' => $amenities,
                'latitude' => $apartment->latitude,
                'longitude' => $apartment->longitude,
            ];
        });

        return $this->success($response, 'Search results retrieved successfully');

    } catch (\Exception $e) {
        return $this->error('Failed to retrieve apartments', 500);
    }
}



public function getFeaturedApartments()
{
    try {
        $featuredApartments = Apartment::with(['apartment_amenities.amenity', 'galleries'])
            ->where('status', 'active')
            ->where('is_featured', 'featured')
            ->inRandomOrder()
            ->take(6)
            ->get();

        $response = $featuredApartments->map(function ($apartment) {
            $images = $apartment->galleries->map(function ($gallery) {
                return asset($gallery->image);
            })->values();

            $amenities = $apartment->apartment_amenities
                ->map(function ($aa) {
                    return [
                        'id' => $aa->amenity_id,
                        'name' => $aa->amenity->name ?? 'N/A',
                        'icon' => $aa->amenity->icon ? asset($aa->amenity->icon) : null,
                    ];
                })
                ->shuffle()
                ->take(5)
                ->values();

            $nightly = (float) $apartment->price_per_night;
            $monthly = round($nightly * 30, 2);

            return [
                'id' => $apartment->id,
                'name' => $apartment->name,
                'short_description' => $apartment->short_description,
                'full_address' => $apartment->full_address,
                'bedrooms' => $apartment->bedrooms,
                'bathrooms' => $apartment->bathrooms,
                'max_guests' => $apartment->max_guests,
                'square_feet' => $apartment->square_feet,
                'status' => $apartment->status,
                'is_featured' => $apartment->is_featured === 'featured',
                'pricing' => [
                    'nightly' => $nightly,
                    'monthly' => $monthly,
                ],
                'images' => $images,
                'amenities' => $amenities,
                'latitude' => $apartment->latitude,
                'longitude' => $apartment->longitude,
            ];
        });

        return $this->success($response,'Featured apartments retrieved successfully');

    } catch (\Exception $e) {
        return $this->error('Failed to retrieve featured apartments', 500);
    }

}


public function AppartmentLove($id){

    try{
    $user=Auth::guard('api')->user();
        if(!$user){
            return $this->unauthorized([],'user does not find', 401);
        }
        $loveRecord=AppartmentLove::where('user_id',$user->id)
                    ->where('apartment_id',$id)
                    ->first();
        return $this->success($loveRecord,'love react retrived successfully');

    }

    catch(\Exception $e){
    return $this->error([],$e->getMessage(), 500);

}
}






public function ShareApartment($id)
{
    try {
        $singleApartment = Apartment::with([
            'apartment_amenities.amenity.category',
            'galleries'
        ])->where('id', $id)
          ->where('status', 'active')
          ->first();

        if (!$singleApartment) {
            return $this->error([], 'Apartment not found', 404);
        }

        // Images
        $images = $singleApartment->galleries->map(fn($g) => asset($g->image))->values();

        // Group amenities
        $groupedAmenities = $singleApartment->apartment_amenities
            ->groupBy(fn($aa) => $aa->amenity->category->name ?? 'Uncategorized')
            ->map(fn($items) => $items->map(fn($aa) => [
                'id' => $aa->amenity_id,
                'name' => $aa->amenity->name ?? 'N/A',
                'icon' => $aa->amenity->icon ? asset($aa->amenity->icon) : null,
            ])->values());

        // SPA Share URL
        $shareUrl = url('/apartments/'.$singleApartment->slug); // full URL

        // Response
        $data = [
            'id' => $singleApartment->id,
            'name' => $singleApartment->name,
            'short_description' => $singleApartment->short_description,
            'full_address' => $singleApartment->full_address,
            'bedrooms' => $singleApartment->bedrooms,
            'bathrooms' => $singleApartment->bathrooms,
            'description' => $singleApartment->description,
            'max_guests' => $singleApartment->max_guests,
            'square_feet' => $singleApartment->square_feet,
            'price' => [
                'nightly' => (float)$singleApartment->price_per_night,
                'monthly' => round((float)$singleApartment->price_per_night * 30, 2),
            ],
            'status' => $singleApartment->status,
            'images' => $images,
            'amenities_by_category' => $groupedAmenities,
            'latitude' => $singleApartment->latitude,
            'longitude' => $singleApartment->longitude,
            'share_url' => $shareUrl, // <-- send to SPA
        ];

        return $this->success($data, 'Apartment details retrieved successfully');

    } catch (\Exception $e) {
        return $this->error([], 'Failed to retrieve apartment details');
    }
}










public function toggleLovelyApartment($id)
{
   try{
        $user=Auth::guard('api')->user();
        if(!$user){
            return $this->unauthorized([],'user does not find', 401);
        }
        $loveRecord=AppartmentLove::where('user_id',$user->id)
                    ->where('apartment_id',$id)
                    ->first();
         if(!$loveRecord) {
            $newLove=new AppartmentLove();
            $newLove->user_id=$user->id;
            $newLove->apartment_id=$id;
            $newLove->is_loved=true;
            $newLove->save();
            return $this->success($newLove,'Apartment marked as lovely',200);
         }
         else{
             if($loveRecord->is_loved==true){
                $loveRecord->is_loved=false;
             }
             else{
                $loveRecord->is_loved=true;
             }
            $loveRecord->save();
            $message = $loveRecord->is_loved ? 'Apartment marked as lovely' : 'Apartment unmarked as lovely';
            return $this->success($loveRecord, $message, 200);
         }
   }
   catch(\Exception $e){
    return $this->error([],$e->getMessage(), 500);

}
}

}
