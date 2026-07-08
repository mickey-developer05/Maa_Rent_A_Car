<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Website\AboutController;
use App\Http\Controllers\Website\BlogController;
use App\Http\Controllers\Website\DivisionalRentController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\MapController;
use App\Http\Controllers\Website\PaymentOptionController;
use App\Http\Controllers\Website\QuotationController;
use App\Http\Controllers\Website\ReservationController;
use App\Http\Controllers\Website\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// home
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
});

// vehicles
Route::controller(VehicleController::class)->group(function () {
    Route::get('browse/vehicles/{param?}/', 'index')->name('browse.vehicles');
    Route::get('vehicle/{slug}', 'show')->name('vehicle.show');
});

// blogs
Route::controller(BlogController::class)->group(function () {
    Route::get('browse/blogs/{param?}/', 'index')->name('browse.blogs');
    Route::get('blog/{slug}', 'show')->name('blog.show');
});

// reservation
Route::controller(ReservationController::class)->group(function () {
    Route::get('vehicle-reservations', 'index')->name('vehicle.reservations');
    Route::post('get/vehicles-rents/', 'get_vehicles_rents')->name('get.vehicles.rents');
    Route::post('make-reservation', 'make_reservation')->name('make.reservation');
});
// reservation
Route::controller(ReservationController::class)->group(function () {
    Route::get('vehicle-reservations', 'index')->name('vehicle.reservations');
    Route::post('get/vehicles-rents/', 'get_vehicles_rents')->name('get.vehicles.rents');
});

// map
Route::controller(MapController::class)->group(function () {
    Route::get('map', 'index')->name('map');
});

// quotations
Route::get('quotations/{slug}', [QuotationController::class, 'index'])->name('quotations');

// divisional rents
Route::get('divisional-rents/{slug}', [DivisionalRentController::class, 'index'])->name('divisional.rents');

// about
Route::get('about-us', [AboutController::class, 'index'])->name('about.us');

// profile
Route::view('profile', 'website::profile.index')->name('profile');

// terms_and_conditions
Route::view('terms-and-conditions', 'website::terms_and_conditions.index')->name('terms.and.conditions');

// privacy_policy
Route::view('privacy-policy', 'website::privacy_policy.index')->name('privacy.policy');

// payment options
Route::get('payment-options', [PaymentOptionController::class, 'index'])->name('payment.options');

// change language
Route::post('select-language', function (Request $request) {
    if ($request->has('language') && ! empty($request->language)) {
        Session::put('language', $request->language);
        return back()->with('success', translate("Language has been changed."));
    }
})->name('select.language');

require __DIR__ . '/auth.php';
