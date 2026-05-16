<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;

Route::get('/', function () {
    return view('layouts.home');
});

Route::get('/home', function () {
    return view('layouts.home');
});

Route::get('/about', function () {
    return view('layouts.about');
});

Route::get('/login', function () {
    return view('layouts.login');
})->name('login');


// --- ROUTE UTAMA UNTUK MODUL CRUD STAFF ---
Route::resource('staff', StaffController::class);