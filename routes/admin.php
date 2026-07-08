<?php

use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\DestinationRentController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ExpenseLabelController;
use App\Http\Controllers\Admin\HomeSliderController;
use App\Http\Controllers\Admin\OurServiceController;
use App\Http\Controllers\Admin\PaymentOptionController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuotationColumnController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\QuotationManagementController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\ReservationExpenseController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VehicleBrandController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VehicleModelController;
use App\Http\Controllers\Admin\VehicleRentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'admin'])->group(function () {

    // dashboard
    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');
    });

    // profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'index')->name('profile');
        Route::post('profile/update', 'update')->name('profile.update');
    });

    // brand
    Route::prefix('vehicles')->name('vehicles.')->controller(VehicleBrandController::class)->group(function () {
        Route::get('brands', 'index')->name('brands');
        Route::get('brands/create', 'create')->name('brands.create');
        Route::post('brands/store', 'store')->name('brands.store');

        Route::middleware('record.checker:vehicle_brands,id')->group(function () {
            Route::get('brands/edit/{id}', 'edit')->name('brands.edit');
            Route::post('brands/update/{id}', 'update')->name('brands.update');
            Route::get('brands/delete/{id}', 'delete')->name('brands.delete');
        });
    });

    // model
    Route::prefix('vehicles')->name('vehicles.')->controller(VehicleModelController::class)->group(function () {
        Route::get('models', 'index')->name('models');
        Route::get('models/create', 'create')->name('models.create');
        Route::post('models/store', 'store')->name('models.store');

        Route::middleware('record.checker:vehicle_models,id')->group(function () {
            Route::get('models/edit/{id}', 'edit')->name('models.edit');
            Route::post('models/update/{id}', 'update')->name('models.update');
            Route::get('models/delete/{id}', 'delete')->name('models.delete');
        });
    });

    // rent
    Route::prefix('vehicles')->name('vehicles.')->controller(VehicleRentController::class)->group(function () {
        Route::get('rents', 'index')->name('rents');
        Route::get('rents/create', 'create')->name('rents.create');
        Route::post('rents/store', 'store')->name('rents.store');

        Route::middleware('record.checker:vehicle_rents,id')->group(function () {
            Route::get('rents/edit/{id}', 'edit')->name('rents.edit');
            Route::post('rents/update/{id}', 'update')->name('rents.update');
            Route::get('rents/delete/{id}', 'delete')->name('rents.delete');
        });
    });

    // vehicles
    Route::controller(VehicleController::class)->group(function () {
        Route::get('vehicles', 'index')->name('vehicles');
        Route::get('vehicles/create', 'create')->name('vehicles.create');
        Route::post('vehicles/store', 'store')->name('vehicles.store');

        Route::middleware('record.checker:vehicles,code')->group(function () {
            Route::get('vehicles/edit/{code}', 'edit')->name('vehicles.edit');
            Route::post('vehicles/update/{code}', 'update')->name('vehicles.update');
            Route::get('vehicles/delete/{code}', 'delete')->name('vehicles.delete');
        });
        Route::post('vehicles/thumbnail/delete', 'delete_thumbnail')->name('vehicles.thumbnail.delete');
        Route::get('vehicles/delete/gallery/{id}/{key}', 'delete_gallery')->name('vehicles.gallery.delete');
    });

    // blogs
    Route::controller(BlogController::class)->group(function () {
        Route::get('blogs', 'index')->name('blogs');
        Route::get('blogs/create', 'create')->name('blogs.create');
        Route::post('blogs/store', 'store')->name('blogs.store');

        Route::middleware('record.checker:blogs,slug')->group(function () {
            Route::get('blogs/edit/{slug}', 'edit')->name('blogs.edit');
            Route::post('blogs/update/{slug}', 'update')->name('blogs.update');
            Route::get('blogs/delete/{slug}', 'delete')->name('blogs.delete');
        });
    });

    // ads
    Route::controller(AdController::class)->group(function () {
        Route::get('ads', 'index')->name('ads');
        Route::get('ads/create', 'create')->name('ads.create');
        Route::post('ads/store', 'store')->name('ads.store');

        Route::middleware('record.checker:ads,slug')->group(function () {
            Route::get('ads/edit/{slug}', 'edit')->name('ads.edit');
            Route::post('ads/update/{slug}', 'update')->name('ads.update');
            Route::get('ads/delete/{slug}', 'delete')->name('ads.delete');
        });
    });

    // destination rents
    Route::controller(DestinationRentController::class)->group(function () {
        Route::get('destination-rents', 'index')->name('destination.rents');
        Route::get('destination-rents/create', 'create')->name('destination.rents.create');
        Route::post('destination-rents/store', 'store')->name('destination.rents.store');
        Route::get('destination-rents/edit/{id}', 'edit')->name('destination.rents.edit');
        Route::post('destination-rents/update/{id}', 'update')->name('destination.rents.update');
        Route::get('destination-rents/delete/{id}', 'delete')->name('destination.rents.delete');
    });

    // new reservation
    Route::controller(ReservationController::class)->group(function () {
        Route::get('reservations', 'index')->name('reservations');
        Route::get('reservations/create', 'create')->name('reservations.create');
        Route::post('reservations/store', 'store')->name('reservations.store');
        Route::get('reservations/edit/{id}', 'edit')->name('reservations.edit');
        Route::post('reservations/update/{id}', 'update')->name('reservations.update');
        Route::get('reservations/delete/{id}', 'delete')->name('reservations.delete');
        Route::post('reservations/fetch/rent', 'fetchRent')->name('reservations.fetch.rent');
    });

    // reservation expenses
    Route::controller(ReservationExpenseController::class)->group(function () {
        Route::get('reservations/expenses/create/{id}', 'create')->name('reservations.expenses.create');
        Route::post('reservations/expenses/store/{id}', 'store')->name('reservations.expenses.store');
        Route::get('reservations/expenses/edit/{id}', 'edit')->name('reservations.expenses.edit');
        Route::post('reservations/expenses/update/{id}', 'update')->name('reservations.expenses.update');
        Route::get('reservations/expenses/delete/{id}', 'delete')->name('reservations.expenses.delete');
    });

    // expenses labels
    Route::controller(ExpenseLabelController::class)->group(function () {
        Route::get('expenses/labels', 'index')->name('expenses.labels');
        Route::get('expenses/labels/create', 'create')->name('expenses.labels.create');
        Route::post('expenses/labels/store', 'store')->name('expenses.labels.store');
        Route::get('expenses/labels/edit/{id}', 'edit')->name('expenses.labels.edit');
        Route::post('expenses/labels/update/{id}', 'update')->name('expenses.labels.update');
        Route::get('expenses/labels/delete/{id}', 'delete')->name('expenses.labels.delete');
    });

    // expenses labels
    Route::controller(ExpenseController::class)->group(function () {
        Route::get('expenses', 'index')->name('expenses');
        Route::get('expenses/create', 'create')->name('expenses.create');
        Route::post('expenses/store', 'store')->name('expenses.store');
        Route::get('expenses/edit/{id}', 'edit')->name('expenses.edit');
        Route::post('expenses/update/{id}', 'update')->name('expenses.update');
        Route::get('expenses/delete/{id}', 'delete')->name('expenses.delete');
    });

    // report
    Route::controller(ReportController::class)->group(function () {
        Route::get('reports/{action?}', 'index')->name('reports');
    });

    // old reservation system
    // Route::controller(ReservationController::class)->group(function () {
    //     Route::get('vehicle-reservations', 'index')->name('vehicle.reservations');
    //     Route::get('vehicle-reservations/create', 'create')->name('vehicle.reservations.create');

    //     Route::middleware('record.checker:reservations,id')->group(function () {
    //         Route::get('vehicle-reservations/preview/{id}', 'preview')->name('vehicle.reservations.preview');
    //         Route::post('vehicle-reservations/update/{id}', 'update')->name('vehicle.reservations.update');
    //         Route::get('vehicle-reservations/delete/{id}', 'delete')->name('vehicle.reservations.delete');
    //         Route::get('confirm/vehicle-reservations/{id}', 'confirm')->name('vehicle.reservations.confirm');
    //     });
    // });

    // division
    Route::controller(DivisionController::class)->group(function () {
        Route::get('divisions', 'index')->name('divisions');
        Route::get('divisions/create', 'create')->name('divisions.create');
        Route::post('divisions/store', 'store')->name('divisions.store');

        Route::middleware('record.checker:divisions,id')->group(function () {
            Route::get('divisions/edit/{id}', 'edit')->name('divisions.edit');
            Route::post('divisions/update/{id}', 'update')->name('divisions.update');
            Route::get('divisions/delete/{id}', 'delete')->name('divisions.delete');
        });

        Route::get('divisions/manage/{id}', 'manage')->name('divisions.manage');
        Route::get('divisions/manage/{id}/rent/create', 'rentCreate')->name('divisions.manage.rent.create');
        Route::post('divisions/manage/{id}/rent/store', 'rentStore')->name('divisions.manage.rent.store');
        Route::get('divisions/manage/{id}/rent/edit', 'rentEdit')->name('divisions.manage.rent.edit');
        Route::post('divisions/manage/{id}/rent/update', 'rentUpdate')->name('divisions.manage.rent.update');
        Route::get('divisions/manage/{id}/rent/delete', 'rentDelete')->name('divisions.manage.rent.delete');
    });

    // drivers
    Route::controller(DriverController::class)->group(function () {
        Route::get('drivers', 'index')->name('drivers');
        Route::get('drivers/create', 'create')->name('drivers.create');
        Route::post('drivers/store', 'store')->name('drivers.store');
        Route::get('drivers/edit/{id}', 'edit')->name('drivers.edit');
        Route::post('drivers/update/{id}', 'update')->name('drivers.update');
        Route::get('drivers/delete/{id}', 'delete')->name('drivers.delete');
    });

    // our services
    Route::controller(OurServiceController::class)->group(function () {
        Route::get('our-services', 'index')->name('our.services');
        Route::get('our-services/create', 'create')->name('our.services.create');
        Route::post('our-services/store', 'store')->name('our.services.store');
        Route::get('our-services/edit/{id}', 'edit')->name('our.services.edit');
        Route::post('our-services/update/{id}', 'update')->name('our.services.update');
        Route::get('our-services/delete/{id}', 'delete')->name('our.services.delete');
    });

    // destination
    Route::controller(DestinationController::class)->group(function () {
        Route::get('destinations', 'index')->name('destinations');
        Route::get('destinations/create', 'create')->name('destinations.create');
        Route::post('destinations/store', 'store')->name('destinations.store');

        Route::middleware('record.checker:destinations,id')->group(function () {
            Route::get('destinations/edit/{id}', 'edit')->name('destinations.edit');
            Route::post('destinations/update/{id}', 'update')->name('destinations.update');
            Route::get('destinations/delete/{id}', 'delete')->name('destinations.delete');
        });
    });

    // quotations
    Route::controller(QuotationController::class)->group(function () {
        Route::get('quotations', 'index')->name('quotations');
        Route::get('quotations/create', 'create')->name('quotations.create');
        Route::post('quotations/store', 'store')->name('quotations.store');
        Route::get('quotations/edit/{id}', 'edit')->name('quotations.edit');
        Route::post('quotations/update/{id}', 'update')->name('quotations.update');
        Route::get('quotations/delete/{id}', 'delete')->name('quotations.delete');
    });

    Route::controller(QuotationManagementController::class)->group(function () {
        Route::get('quotations/manage/{id}', 'index')->name('quotations.manage');
        Route::post('quotations/rows/{id}/store', 'store')->name('quotations.rows.store');
        Route::post('quotations/rows/{id}/update/{rowId}', 'update')->name('quotations.rows.update');
        Route::get('quotations/rows/{id}/delete/{rowId}', 'delete')->name('quotations.rows.delete');

        Route::post('quotations/{id}/columns/order', 'updateColumnOrder')->name('quotations.columns.order');
    });

    Route::controller(QuotationColumnController::class)->group(function () {
        Route::get('quotations/columns/{id}/create', 'create')->name('quotations.columns.create');
        Route::post('quotations/columns/{id}/store', 'store')->name('quotations.columns.store');
        Route::get('quotations/columns/{id}/edit/{columnId}', 'edit')->name('quotations.columns.edit');
        Route::post('quotations/columns/{id}/update/{columnId}', 'update')->name('quotations.columns.update');
        Route::get('quotations/columns/{id}/delete/{columnId}', 'delete')->name('quotations.columns.delete');
    });

    // quotation management
    Route::controller(QuotationManagementController::class)->middleware('record.checker:quotations,slug')->group(function () {
        Route::get('quotation/management/{slug}', 'index')->name('quotation.management');
        Route::get('quotation/management/{slug}/create', 'create')->name('quotation.management.create');
        Route::post('quotation/management/{slug}/store', 'store')->name('quotation.management.store');

        Route::middleware('record.checker:quotation_managements,id')->group(function () {
            Route::get('quotation/management/{slug}/edit/{id}', 'edit')->name('quotation.management.edit');
            Route::post('quotation/management/{slug}/update/{id}', 'update')->name('quotation.management.update');
            Route::get('quotation/management/{slug}/delete/{id}', 'delete')->name('quotation.management.delete');
        });
    });

    // payment options
    Route::controller(PaymentOptionController::class)->group(function () {
        Route::get('payment-options', 'index')->name('payment.options');
        Route::get('payment-options/create', 'create')->name('payment.options.create');
        Route::post('payment-options/store', 'store')->name('payment.options.store');

        Route::middleware('record.checker:payment_options,id')->group(function () {
            Route::get('payment-options/edit/{id}', 'edit')->name('payment.options.edit');
            Route::post('payment-options/update/{id}', 'update')->name('payment.options.update');
            Route::get('payment-options/delete/{id}', 'delete')->name('payment.options.delete');
        });
    });

    // homepage slider
    Route::controller(HomeSliderController::class)->group(function () {
        Route::get('home-sliders', 'index')->name('home.sliders');
        Route::get('home-sliders/create', 'create')->name('home.sliders.create');
        Route::post('home-sliders/store', 'store')->name('home.sliders.store');

        Route::middleware('record.checker:home_sliders,id')->group(function () {
            Route::get('home-sliders/edit/{id}', 'edit')->name('home.sliders.edit');
            Route::post('home-sliders/update/{id}', 'update')->name('home.sliders.update');
            Route::get('home-sliders/delete/{id}', 'delete')->name('home.sliders.delete');
        });
    });

    // settings
    Route::controller(SettingController::class)->group(function () {
        Route::get('system-settings', 'index')->name('settings');
        Route::post('system-settings/update', 'update')->name('settings.update');

        Route::get('about-settings', 'about')->name('about.settings');
        Route::post('about-settings', 'updateAbout')->name('about.update.settings');
        // Route::post('system-settings/update', 'update')->name('settings.update');

        Route::get('website-settings', 'website_settings')->name('website.settings');
        Route::get('smtp-settings', 'smtp_settings')->name('smtp.settings');
        Route::post('docs/delete', 'docs_delete')->name('docs.delete');

        Route::get('phrases', 'phrases')->name('phrases');
        Route::post('update/language', 'update_language')->name('update.language');
    });
});
