<?php

namespace App\Http\Controllers;

use App\Mail\SendTestEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialLoginController;

Route::get('/', function () {
    return view('user.home');
})->name('user#home');

Route::get('/home', function () {
    return view('user.home');
})->name('user#home');

Route::get('/userlogin', function () {
    return view('user.login');
})->name('userlogin');
Route::get('/about', function () {
    return view('user.about');
});
Route::get('/contact', function () {
    return view('user.contact');
});
Route::get('/faqs', function () {
    return view('user.faq');
});
Route::get('/location', function () {
    return view('user.location');
})->name('location');
Route::get('/services', function () {
    return view('user.services');
});


// Route::get('/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

//Socialite

Route::get('/auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])->name('socialRedirect');

Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'callback'])->name('socialCallback');

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/user.php';
