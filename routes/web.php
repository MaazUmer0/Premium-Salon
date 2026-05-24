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
    // Fetch all records out of the services table using Eloquent
    $allServices = Service::all();

    // Pass that data array into our services blade file
    return view('services', ['services' => $allServices]);
});
// 3. Team Page
Route::get('/team', function () {
    // Fetch all specialists ordered by the newest addition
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
// 5. Contact Info Page
// Route to display the booking form page
Route::get('/contact', [AppointmentController::class, 'showForm']);

Route::get('/work', function () {
    return view('work');
});

// Route to handle the incoming form submission data (POST request)
Route::post('/contact', [AppointmentController::class, 'storeForm'])->name('appointments.store');

// Securely access the admin dashboard using your controller index method
Route::get('/admin/appointments', [AppointmentController::class, 'index'])->name('admin.appointments');
