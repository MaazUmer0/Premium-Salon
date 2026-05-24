<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // 1. Show the booking form page
    public function showForm()
    {
        return view('contact');
    }

    // 2. Process and save the submitted form data
    public function storeForm(Request $request)
    {
        // Validate form inputs so users can't submit empty fields
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'service' => 'required|string',
            'appointment_date' => 'required|date|after_or_equal:today',
            'message' => 'nullable|string',
        ]);

        // Save into MySQL database using the Appointment Model
        Appointment::create($validated);

        // Send the user back with a successful confirmation flash message
        return redirect()->back()->with('success', 'Your appointment request has been submitted successfully! We will contact you shortly.');
    }

    // 3. Securely view all submitted appointments for administration
    public function index(Request $request)
    {
        // Secret URL password parameter check to block random visitors
        // Example URL access: http://127.0.0.1:8000/admin/appointments?password=mysecret123
        if ($request->query('password') !== 'mysecret123') {
            abort(403, 'Unauthorized access. Please provide the correct secure dashboard password.');
        }

        // Fetch all appointments from the database, sorted by date chronologically
        $bookings = Appointment::orderBy('appointment_date', 'asc')->get();

        // Return the admin view with the bookings data array matrix
        return view('admin.appointments', compact('bookings'));
    }
}
