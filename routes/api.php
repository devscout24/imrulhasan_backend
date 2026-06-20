<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReviewController;



Route::controller(AuthController::class)->group(function () {
    // user login and logout
    Route::post('/user-login', 'login');
    Route::post('/user-signup', 'signup');


    // user profile

    Route::post('/delete-account', [AuthController::class, 'deleteSelfAccount'])->middleware('auth:api');


    Route::post('forget/password', 'forgetPassword');
    Route::post('otp/check', 'checkOtp');
    Route::post('reset/password', 'resetPassword');
    Route::post('/resend/otp', 'resendOtp');

});




Route::middleware('auth:api')->group(function () {


Route::controller(AuthController::class)->group(function () {
    Route::post('/user/profile/update', 'userProfileUpdate');
    Route::post('/profile/image/update','ProfileImageUpdate');
    Route::get('/user/profile/get', 'userProfileGet');
    Route::post('/user/password/change', 'changePassword');
     Route::post('/user-logout', 'logout');
    Route::get('user/profile/image/get', 'userProfileImage');

});


});
require __DIR__ . '/shahinApi.php';
