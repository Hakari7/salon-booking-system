<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ServiceController;

Route::group(['middleware'=> 'UserMiddleware'],function(){
Route::get('/userbooking',[BookingController::class,'userBooking'])->name('user.booking');
Route::post('/userbookingcreate',[BookingController::class,'userBookingCreate'])->name('user.userbookingcreate');
Route::get('/employee/{employee}/slots', [EmployeeController::class, 'getSlots']);

Route::get('/appointmentlist',[BookingController::class,'appointmentlist'])->name('user.appointmentlist');
Route::post('/appointmentcancel/{id}',[BookingController::class,'appointmentcancel'])->name('user.appointmentcancel');

Route::post('/contactcreate',[ContactController::class,'contactCreate'])->name('user.contactcreate');
});

Route::get('/service',[ServiceController::class,'servicelist'])->name('user.servicelist');
Route::get('/servicecategory/{id}',[ServiceController::class,'servicecategory'])->name('user.servicecategory');
Route::get('/servicedetail/{slug}',[ServiceController::class,'servicedetail'])->name('user.servicedetail');





