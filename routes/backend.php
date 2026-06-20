<?php

use App\Http\Controllers\Backend\AmenitiesFeatureCategoryController;
use App\Http\Controllers\Backend\AmenitiesFeatureController;
use App\Http\Controllers\Backend\AppartmentController;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\BookingManage;
use App\Http\Controllers\Backend\FaqController;
use App\Http\Controllers\Backend\frontendSystemSettings;
use App\Http\Controllers\Backend\MaintanceManageController;
use App\Http\Controllers\Backend\TagController;
use App\Http\Controllers\Backend\TruckManageController;
use App\Http\Controllers\Backend\UserContactController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Dynamic\DynamicPageController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\RolePermission\PermissionController;
use App\Http\Controllers\RolePermission\RoleController;
use App\Http\Controllers\RolePermission\RolePermissionController;
use App\Http\Controllers\RolePermission\UserController;
use App\Http\Controllers\Settings\AdminSettingsController;
use App\Http\Controllers\Settings\MailSettingController;
use App\Http\Controllers\Settings\ProfileSettingController;
use App\Http\Controllers\Settings\SystemController;
use Illuminate\Support\Facades\Route;









// Route::get('/', [BackendController::class, 'Page404'])->name('dashboard');


 Route::middleware('auth.check')->group(function () {
       Route::controller(BannerController::class)->group(function () {
           Route::get('/banner/index', 'index')->name('banner.index');
           Route::get('/banner/data', 'getData')->name('banner.getData');
           Route::post('/banner/store', 'store')->name('banner.store');
           Route::get('/banner/edit/{id}', 'edit')->name('banner.edit');
           Route::post('/admin/banner/{id}', 'update')->name('banner.update');
           Route::post('/admin/banner/delete/{id}', 'destroy')->name('banner.destroy');
       });

       Route::controller(AmenitiesFeatureCategoryController::class)->group(function () {
           Route::get('/amenities/category/index', 'index')->name('amenities.category.index');
           Route::get('/amenities/category/data', 'getData')->name('AmenitiesCategory.getData');
           Route::post('/amenities/category/store', 'store')->name('amenities.category.store');

           Route::post('/admin/amenities-category/{id}', 'update')->name('amenities.category.update');
           Route::post('/admin/amenities-category/delete/{id}', 'destroy')->name('amenities.category.destroy');
           Route::post('/admin/amenities-category/toggle_status/{id}', 'toggleStatus')->name('amenities.category.toggleStatus');
       });


       Route::controller(BookingManage::class)->group(function () {
           Route::get('/booking/index', 'index')->name('booking.index');
           Route::get('/booking/data', 'getData')->name('admin.bookings.getData');
           Route::post('admin/bookings/bulkUpdate', 'bulkUpdate')->name('admin.bookings.bulkUpdate');

           Route::post('/admin/bookings/update-calling-status/{bookingId}', 'callingStatusUpdate')->name('admin.bookings.callingStatusUpdate');
           Route::post('/admin/bookings/toggle-status/{id}', 'toggleStatus')->name('admin.bookings.toggleStatus');
           Route::get('admin/bookings/show/{id}', 'show')->name('admin.bookings.show');

       });

        Route::controller(FaqController::class)->group(function(){
       Route::get('/faq/index','index')->name('faq.index');
       Route::get('faqs.data','getData')->name('faqs.data');

       Route::post('/faq/store','store')->name('faq.store');
       Route::post('/faq/{id}','update')->name('faq.update');
       Route::post('/faq/destroy/{id}','destroy')->name('faq.destroy');

    });
       Route::controller(UserContactController::class)->group(function () {
           Route::get('/contact/index', 'index')->name('contact.index');
           Route::get('/contact/data', 'getData')->name('contact.getData');
       });

       Route::controller(AmenitiesFeatureController::class)->group(function () {
           Route::get('/amenities/category/feature', 'index')->name('amenities.category.feature');
           Route::get('/amenities/feature/data', 'getData')->name('amenities.features.getData');
           Route::post('/amenities/feature/store', 'store')->name('amenities.feature.store');

           Route::post('/admin/amenities-feature/{id}', 'update')->name('amenities.feature.update');
           Route::post('/admin/amenities-feature/delete/{id}', 'destroy')->name('amenities.feature.destroy');
           Route::post('/admin/amenities-feature/toggle-status/{id}', 'toggleStatus')->name('amenities.feature.toggleStatus');
       });

       Route::controller(frontendSystemSettings::class)->group(function () {
          Route::get('/settings/system', 'index')->name('system.index');
          Route::post('/settings/system-update', 'systemUpdate')->name('system.update');
       });
       Route::controller(AppartmentController::class)->group(function () {
           Route::get('/appartment/index', 'index')->name('appartment.index');
           Route::get('/appartment/data', 'getData')->name('appartment.getData');

           Route::get('/appartment/data/add', 'add')->name('appartment.create');
           Route::post('/appartment/store', 'store')->name('appartment.store');

           Route::get('/appartment/edit/{id}', 'edit')->name('appartment.edit');
           Route::post('/admin/appartment/{id}', 'update')->name('appartment.update');
           Route::post('/admin/apartment/delete/{id}', 'destroy')->name('appartment.destroy');


           Route::get('/appartment/show/{id}', 'show')->name('appartment.show');
           Route::post('/admin/apartment/toggle_status/{id}', 'toggleStatus')->name('appartment.toggleStatus');
           Route::post('/admin/apartment/image/delete/{id}', 'deleteImage')->name('appartment.image.delete');

       });


       Route::controller(MaintanceManageController::class)->group(function () {
           Route::get('/maintance/index', 'index')->name('maintaince.index');
           Route::get('/maintance/data', 'getData')->name('admin.requests.getData');
           Route::post('/admin/requests/bulkUpdate', 'bulkUpdate')->name('admin.requests.bulkUpdate');
           Route::post('/admin/requests/update-status/{id}', 'updateStatus')->name('admin.requests.updateStatus');
           Route::get('admin/bookings/request/maintaince/{id}', 'show')->name('admin.bookings.request.maintaince');
       });



    });








Route::controller(BackendController::class)->middleware('auth.check')->group(function () {
    Route::get('/', 'index')->name('dashboard');
    Route::get('/dashboard-data', 'monthlyData');
});




// Role and Permission Management start
Route::controller(RoleController::class)->middleware('auth.check')->group(function () {
    Route::get('/role/index', 'index')->name('role.index');
    Route::post('/role/store', 'store')->name('role.store');
    Route::get('/role/destroy/{id}', 'destroy')->name('role.destroy');
    Route::get('/role/edit/{id}', 'edit')->name('role.edit');
    Route::put('/role/update/{id}', 'update')->name('role.update');
    Route::get('/permission/edit/{id}', 'editPermission')->name('permission.edit');
});

Route::controller(RolePermissionController::class)->middleware('auth.check')->group(function () {});

Route::controller(UserController::class)->middleware('auth.check')->group(function () {
    Route::get('/user/index', 'index')->name('user.index');
    Route::post('/user/store', 'store')->name('user.store');
    Route::get('/user/edit/{id}', 'edit')->name('user.edit');
    Route::put('/user/update/{id}', 'update')->name('user.update');
    Route::get('/user/destroy/{id}', 'destroy')->name('user.destroy');
    Route::get('/user/show/{id}', 'show')->name('user.show');
    Route::get('/user/role/change/{id}', 'ChangeRole')->name('user.role.change');
    Route::post('/user/role/Update/{id}', 'assignRoleUpate')->name('user.role.update');
});

Route::controller(PermissionController::class)->middleware('auth.check')->group(function () {
    Route::get('/permission/index', 'index')->name('permission.index');
    Route::post('/permission/store', 'store')->name('permission.store');
    // Route::get('/permission/destroy/{id}', 'destroy')->name('permission.destroy');
    Route::post('role/permission/update/{id}', 'UpdatePermissionByRole')->name('role.permission.update');
});


// settings Management start
Route::controller(MailSettingController::class)->middleware('auth.check')->group(function () {
    Route::get('/settings/mail', 'index')->name('mail.index');
    Route::post('/settings/mail-store', 'mailstore')->name('mail.store');
});

Route::controller(ProfileSettingController::class)->middleware('auth.check')->group(function () {
    Route::get('/settings/profile', 'index')->name('profile.index');
    Route::post('/settings/profile-update', 'profileupdate')->name('profile.update');
    Route::post('/settings/profile-password-update', 'PasswordUpdate')->name('profile.password.update');
});



Route::controller(AdminSettingsController::class)->middleware('auth.check')->group(function () {
    Route::get('/settings/admin', 'index')->name('admin.setting.index');
    Route::post('/settings/admin/update', 'adminSettingUpdate')->name('admin.setting.update');
});


// dynamic page management start
Route::controller(DynamicPageController::class)->middleware('auth.check')->group(function () {
    Route::resource('dynamic-pages', DynamicPageController::class);
    Route::get('/dynamic/pages/destroy/{id}', 'destroy')->name('dynamic-pages.delete');
    Route::get('/dynamic/pages/toggle-status/{id}/{status}', 'pageSatus')->name('dynamic-pages.toggleStatus');
});
