<?php

use App\Http\Controllers\Api\ApartmentApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BanerController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\MaintanceController;
use App\Http\Controllers\Api\MyBookingController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\UserDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApartmentLoveController;



Route::controller(ContactController::class)->group(function () {
    Route::post('/contact/store','storeContact');
     Route::get('/privacy/policy/get','getPrivacyPolicy');
    Route::get('/terms/services/get','getTermsServices');
    Route::get('/about/us/get','aboutus');
    Route::get('/faq/get','faq');
    Route::get('/contact/get','contact');
});


Route::controller(BanerController::class)->group(function () {
    Route::get('baner/pages/get/{banner_type}','getBanerPages');

});


Route::controller(ApartmentApiController::class)->group(function () {
    Route::get('/apartments/list', 'getApartmentsList');
    Route::get('/apartment/details/{id}', 'getApartmentDetails');
    Route::get('/appartment/calender/{id}','getApartmentCalendar');
    Route::post('/apartment/search','searchApartments');
    Route::get('/featured/apartments','getFeaturedApartments');
    Route::get('/appartment/lovely/{apartment_id}','toggleLovelyApartment');
    Route::get('/appartment/lovely/get/{apartment_id}','AppartmentLove');
    Route::get('apartment/share/{apartment_id}','ShareApartment');
});






 Route::middleware('auth:api')->group(function () {






Route::controller(BookingController::class)->group(function () {
    Route::post('/apartment/booking/store', 'storeApartmentBooking');

});

Route::controller(MyBookingController::class)->group(function () {
    Route::get('/my/bookings/{status}','myBookings');
});


Route::controller(UserDashboardController::class)->group(function () {
    Route::get('/user/dashboard','userDashboard');
});

Route::controller(MaintanceController::class)->group(function () {
      Route::get('/mybookings/invoice','myBookingsInvoice');
      Route::get('/mybooking/amenity/category/{invoice_id}','MyBookingAmenityCategory');

      Route::post('/apartment/amenity/booking/repair/store','StoreApartmentAmenityRepairBooking');
      Route::get('/maintaince/request/get/all','getAllMaintainceRequest');
});

// billal
 Route::controller(ApartmentLoveController::class)->group(function () {
     Route::post('/apartment/love/store','storeLove');
     Route::get('/apartments/loved/all','allLovedApartments');
 });



 });


