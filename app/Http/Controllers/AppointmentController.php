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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'service' => 'required|string',
            'appointment_date' => 'required|date|after_or_equal:today',
            'message' => 'nullable|string',
        ]);

        Appointment::create($validated);

        return redirect()->back()->with('success', 'Your appointment request has been submitted successfully! We will contact you shortly.');
    }

    // 3. Render the Admin Login interface screen
    public function showLoginForm()
    {
        if (session('admin_authenticated') === true) {
            return redirect('/admin/appointments');
        }
        return view('admin.login');
    }

    // 4. Authenticate Submitted Login Forms against secret keys
    public function processLogin(Request $request)
    {
        // 🌟 CHANGE YOUR USERNAME AND PASSWORD KEYS HERE
        $adminUserID   = 'admin';
        $adminPassword = 'admin';

        if ($request->input('username') === $adminUserID && $request->input('password') === $adminPassword) {
            session(['admin_authenticated' => true]);
            return redirect('/admin/appointments');
        }

        return redirect()->back()->withErrors(['login_error' => 'Invalid User ID or Security Password. Access Denied.']);
    }

    // 5. Securely view all submitted appointments for administration
    public function index()
    {
        // Session gate blocking anonymous requests
        if (!session()->has('admin_authenticated') || session('admin_authenticated') !== true) {
            return redirect('/admin/login');
        }

        $bookings = Appointment::orderBy('appointment_date', 'asc')->get();
        return view('admin.appointments', compact('bookings'));
    }

    // 6. Log out session clean destroy track
    public function logout()
    {
        session()->forget('admin_authenticated');
        return redirect('/admin/login');
    }
}
