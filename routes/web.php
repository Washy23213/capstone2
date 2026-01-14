<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Set login page as root
Route::get('/', function () {
    return view('login'); // Show login page as root
})->name('login');

// Handle login submission
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Optional signup page
Route::get('/signup', function () {
    return view('signup');
})->name('signup');

// Dashboard (after login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Surveys
Route::get('/surveys', function () {
    return view('survey');
})->name('surveys');

// Announcements
Route::get('/announcements', function () {
    return view('announcementdashboard');
})->name('announcements');

// Account Settings
Route::get('/account-settings', function () {
    return view('account_settings');
})->name('account-settings');

use App\Http\Controllers\RegistrationController;

Route::get('/signup', function () {
    return view('registration');
})->name('signup');

Route::post('/register', [RegistrationController::class, 'store'])->name('register.submit');


