@extends('layouts.app')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Book An Appointment</h1>
            <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">Schedule your premium salon or clinic experience smoothly.</p>
        </div>
    </section>

    <section class="max-w-3xl mx-auto px-6 py-16">
        <div class="bg-white p-8 md:p-12 rounded-3xl shadow-sm border border-stone-100">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl mb-8 text-sm font-medium">
                    ✨ {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('appointments.store') }}" method="POST" class="space-y-6">
                @csrf <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Full Name</label>
                        <input type="text" name="name" required class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Email Address</label>
                        <input type="email" name="email" required class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Phone Number</label>
                        <input type="tel" name="phone" placeholder="+92 XXX XXXXXXX" required class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Select Service</label>
                        <select name="service" required class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition">
                            <option value="Makeup Services">Makeup Services</option>
                            <option value="Hair Services">Hair Services</option>
                            <option value="Skin Care & Clinic">Skin Care & Clinic</option>
                            <option value="Spa Services">Spa Services</option>
                            <option value="Nail Services">Nail Services</option>
                            <option value="Aesthetic Treatments">Aesthetic Treatments</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Preferred Date</label>
                    <input type="date" name="appointment_date" required class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Special Instructions / Message (Optional)</label>
                    <textarea name="message" rows="4" class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition" placeholder="Any specific requirements or expert preferences..."></textarea>
                </div>

                <button type="submit" class="w-full bg-amber-800 text-white font-medium py-4 rounded-xl hover:bg-amber-900 transition tracking-wide text-sm shadow-sm">
                    Submit Appointment Request
                </button>
            </form>

        </div>
    </section>
@endsection
