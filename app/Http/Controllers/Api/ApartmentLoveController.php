<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppartmentLove;
use App\Models\Apartment;
use App\Models\ApartmentGallery;
use App\Models\ApartmentAmenities;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ApartmentLoveController extends Controller
{
    use ApiResponse;

    public function storeLove(Request $request)
    {
        $request->validate([
            'apartment_id' => 'required|integer|exists:apartments,id',

        ]);
        $userId = auth()->id();
        $love = AppartmentLove::updateOrCreate(
            [
                'user_id' => $userId,
                'apartment_id' => $request->apartment_id,
                'is_loved' => true,
            ],

        );

        return $this->success($love, 'Apartment added to love list successfully.', 200);
    }

    public function allLovedApartments()
    {
        $userId = auth()->id();

        $lovedApartments = AppartmentLove::with('apartment.apartment_amenities', 'apartment.galleries')
            ->where('user_id', $userId)
            ->where('is_loved', true)
            ->get();

        $data = $lovedApartments->map(function ($love) {
            $apartment = $love->apartment;

            if (! $apartment) {
                return null;
            }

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
                })->values();

            $nightly = (float) $apartment->price_per_night;
            $monthly = round($nightly * 30, 2);

            return [
                'love_id' => $love->id,
                'user_id' => $love->user_id,
                'apartment_id' => $apartment->id,
                'name' => $apartment->name,
                'short_description' => $apartment->short_description,
                'full_address' => $apartment->full_address,
                'bedrooms' => $apartment->bedrooms,
                'bathrooms' => $apartment->bathrooms,
                'description' => $apartment->description,
                'max_guests' => $apartment->max_guests,
                'square_feet' => $apartment->square_feet,
                'price' => [
                    'nightly' => $nightly,
                    'monthly' => $monthly,
                ],
                'status' => $apartment->status,
                'images' => $images,
                'amenities' => $amenities,
                'latitude' => $apartment->latitude,
                'longitude' => $apartment->longitude,
            ];
        })->filter()->values();

        return $this->success($data, 'Loved apartments retrieved successfully.', 200);
    }
}
