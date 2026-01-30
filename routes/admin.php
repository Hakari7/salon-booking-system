<?php

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DayoffController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChangeProfileController;

Route::group(['prefix' => 'admin'], function () {

    Route::group(['prefix' => 'category', 'middleware' => 'SuperAdminMiddleware'], function () {
        Route::get('/categorylist', [CategoryController::class, 'categoryServices'])->name('admin.category.services');
        Route::post('/create', [CategoryController::class, 'create'])->name('admin.category.create');
        Route::get('/delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');
        Route::post('/update', [CategoryController::class, 'update'])->name('admin.category.update');
    });

    Route::group(['prefix' => 'service', 'middleware' => 'SuperAdminMiddleware'], function () {
        Route::get('/servicelist', [ServiceController::class, 'service'])->name('admin.service');
        Route::post('/create', [ServiceController::class, 'create'])->name('admin.service.create');
        Route::get('/edit/{id}', [ServiceController::class, 'edit'])->name('admin.service.edit');
        Route::post('/update', [ServiceController::class, 'update'])->name('admin.service.update');
        Route::get('/delete/{id}', [ServiceController::class, 'delete'])->name('admin.service.delete');
    });

    Route::group(['prefix' => 'customer', 'middleware' => 'AdminMiddleware'], function () {
        Route::get('/admindashboard', [HomeController::class, 'index'])->name('admin.admindashboard');
        // Route::get('/customerlist', [CustomerController::class, 'customerlist'])->name('admin.customer.customerlist');
        // Route::post('/create', [CustomerController::class, 'create'])->name('admin.customer.create');
        // Route::get('/edit/{id}', [CustomerController::class, 'edit'])->name('admin.customer.edit');
        // Route::post('/update', [CustomerController::class, 'update'])->name('admin.customer.update');
        // Route::get('/delete/{id}', [CustomerController::class, 'delete'])->name('admin.customer.delete');
    });

    Route::group(['prefix' => 'contact', 'middleware' => 'SuperAdminMiddleware'], function () {
        Route::get('/contactlist', [ContactController::class, 'contactlist'])->name('admin.contact.contactlist');
        Route::get('/delete/{id}', [ContactController::class, 'delete'])->name('admin.contact.delete');
    });

    Route::group(['prefix' => 'changeProfile', 'middleware' => 'AdminMiddleware'], function () {
        Route::get('/edit', [ChangeProfileController::class, 'edit'])->name('admin.changeProfile.edit');
        Route::post('/update', [ChangeProfileController::class, 'update'])->name('admin.changeProfile.update');
        Route::get('/password', [ChangeProfileController::class, 'password'])->name('admin.changeProfile.password');
        Route::post('/changepassword', [ChangeProfileController::class, 'changepassword'])->name('admin.changeProfile.changepassword');
    });

    Route::group(['prefix' => 'employee', 'middleware' => 'SuperAdminMiddleware'], function () {
        Route::get('/employeelist', [EmployeeController::class, 'employeelist'])->name('admin.employee.employeelist');
        Route::post('/create', [EmployeeController::class, 'create'])->name('admin.employee.create');
        Route::get('/edit/{id}', [EmployeeController::class, 'edit'])->name('admin.employee.edit');
        Route::post('/update', [EmployeeController::class, 'update'])->name('admin.employee.update');
        Route::get('/delete/{id}', [EmployeeController::class, 'delete'])->name('admin.employee.delete');
    });

    Route::group(['prefix' => 'booking', 'middleware' => 'AdminMiddleware'], function () {
        Route::get('/adminbookinglist', [BookingController::class, 'adminbookinglist'])->name('admin.booking.bookinglist');
        Route::get('/bookingcheck/{id}', [BookingController::class, 'bookingcheck'])->name('admin.booking.bookingcheck');
        Route::post('/bookingupdate', [BookingController::class, 'bookingupdate'])->name('admin.booking.bookingupdate');
        Route::get('/bookingdelete/{id}', [BookingController::class, 'bookingdelete'])->name('admin.booking.bookingdelete');
    });

    Route::group(['prefix' => 'employee', 'middleware' => 'SuperAdminMiddleware'], function () {
        Route::get('/dayoff', [DayoffController::class, 'dayoff'])->name('admin.employee.dayoff');
        Route::post('/storeDayOff', [DayoffController::class, 'storeDayOff'])->name('admin.employee.storeDayOff');
        Route::get('/dayoffdelete/{id}', [DayoffController::class, 'dayoffdelete'])->name('admin.employee.dayoffdelete');
        Route::get('/dayoffedit/{id}', [DayoffController::class, 'dayoffedit'])->name('admin.employee.dayoffedit');
        Route::post('/dayoffupdate', [DayoffController::class, 'dayoffupdate'])->name('admin.employee.dayoffupdate');
    });

    Route::group(['middleware' => 'SuperAdminMiddleware'], function () {
        Route::get('/adminbooking', [BookingController::class, 'adminBooking'])->name('admin.booking');
        Route::get('/adminbookingcreate', [BookingController::class, 'adminBookingCreate'])->name('admin.adminbookingcreate');


        Route::get('/superadminbookinglist', [BookingController::class, 'superadminbookinglist'])->name('superadmin.booking.bookinglist');
        Route::get('/superadminbookingcheck/{id}', [BookingController::class, 'superadminbookingcheck'])->name('superadmin.booking.bookingcheck');
        Route::post('/superadminbookingupdate', [BookingController::class, 'superadminbookingupdate'])->name('superadmin.booking.bookingupdate')->middleware('SuperAdminMiddleware');

        Route::get('/dashboard', [DashboardController::class, 'superadmindashboard'])
            ->name('superadmin.dashboard');
        Route::get('/timetable', [HomeController::class, 'superadmintimetable'])
            ->name('superadmin.timetable');

        Route::get('/bookingreport', [BookingController::class, 'bookingreport'])->name('admin.bookingreport');
        Route::get('/revenue', [BookingController::class, 'revenue'])->name('admin.revenue');
        Route::get('/dayoffreport', [BookingController::class, 'dayoffreport'])->name('admin.dayoffreport');
        Route::get('/servicereport', [BookingController::class, 'servicereport'])->name('admin.servicereport');
    });

    Route::get('/employee/{employee}/slots', [EmployeeController::class, 'getSlots']);
});





Route::middleware('auth')->get('/api/bookings', [HomeController::class, 'getEvents'])->middleware('AdminMiddleware');
Route::middleware('auth')->get('/api/superadminbookings', [HomeController::class, 'superadmingetEvents'])->middleware('SuperAdminMiddleware');

Route::prefix('superadmin')
    ->middleware(['auth', 'SuperAdminMiddleware'])
    ->group(function () {
        // Route::get('/customer/customerlist', [CustomerController::class, 'customerlist'])
        //     ->name('superadmin.customer.customerlist');
        // Route::get('/edit/{id}', [CustomerController::class, 'edit'])->name('superadmin.customer.edit');
        // Route::post('/update', [CustomerController::class, 'update'])->name('superadmin.customer.update');
        Route::get('/edit', [ChangeProfileController::class, 'edit'])->name('superadmin.changeProfile.edit');
        Route::get('/password', [ChangeProfileController::class, 'password'])->name('superadmin.changeProfile.password');
    });
