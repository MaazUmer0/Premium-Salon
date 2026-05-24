<?php

use Illuminate\Support\Facades\Route;
use App\Models\Service;
use App\Models\TeamMember;
use App\Http\Controllers\AppointmentController;

// 1. Landing Page / Home Page
Route::get('/', function () {
    return view('home');
});

// 2. Services Page
Route::get('/services', function () {
    $allServices = Service::all();
    return view('services', ['services' => $allServices]);
});

// 3. Team Page
Route::get('/team', function () {
    $allTeam = TeamMember::all();
    return view('team', ['team' => $allTeam]);
});

// 4. Founder & History Page
Route::get('/founder', function () {
    return view('founder');
});

Route::get('/founder-history', function () {
    return view('founder-history');
});

Route::get('/work', function () {
    return view('work');
});

// 5. Contact / Booking tracks
Route::get('/contact', [AppointmentController::class, 'showForm'])->name('appointments.form');
Route::post('/contact', [AppointmentController::class, 'storeForm'])->name('appointments.store');

// 6. Admin Authentication Portal Tracks
Route::get('/admin/login', [AppointmentController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AppointmentController::class, 'processLogin']);
Route::post('/admin/logout', [AppointmentController::class, 'logout'])->name('admin.logout');

// 7. Secure Admin Management Panel Log Map
Route::get('/admin/appointments', [AppointmentController::class, 'index'])->name('admin.appointments');
