{{-- @extends('layouts.app')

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
@endsection --}}


@extends('layouts.app')
@section('title', 'Book Your Premium Appointment | Luxury Studio')

@section('content')

    <section class="bg-stone-50 border-b border-stone-200 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto space-y-4">
            <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Reserve Your Slot</span>
            <h1 class="text-4xl md:text-5xl font-serif text-stone-900 tracking-wide">Contact Us</h1>
            <p class="text-stone-400 text-xs tracking-widest uppercase font-medium">Book your appointment or visit our nearest branch.</p>
            <div class="w-12 h-0.5 bg-amber-700 mx-auto my-4"></div>

            <p class="text-stone-600 text-sm md:text-base leading-relaxed font-light max-w-2xl mx-auto">
                Book your appointment today and experience professional salon, spa and aesthetic services in a comfortable and premium environment. Our team is ready to guide you and help you choose the right service for your needs.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <div class="lg:col-span-7 bg-white border border-stone-200 rounded-3xl p-6 md:p-10 shadow-xs">
                <div class="mb-6">
                    <h2 class="text-2xl font-serif text-stone-900 tracking-wide">Request a Consultation</h2>
                    <p class="text-stone-400 text-xs mt-1">Please fill out the registry layout fields securely below.</p>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('appointments.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-stone-700">Full Name</label>
                            <input type="text" name='name' required value="{{ old('name') }}" placeholder="Your name" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-amber-800 transition">
                            @error('name') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-stone-700">Phone Number</label>
                            <input type="tel" name='phone' required value="{{ old('phone') }}" placeholder="e.g. +92 300 1234567" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-amber-800 transition">
                            @error('phone') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-stone-700">Email Address</label>
                            <input type="email" name='email' required value="{{ old('email') }}" placeholder="yourname@domain.com" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-amber-800 transition">
                            @error('email') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-stone-700">Select Nearest Branch Location</label>
                            <select name="branch" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-amber-800 transition appearance-none text-stone-700">
                                <option value="Karachi - Branch 1">DHA Phase 6 Lounge, Karachi</option>
                                <option value="Karachi - Branch 2">PECHS Block 2 Clinic, Karachi</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-stone-700">Service Required</label>
                            <input type="text" name="service" required value="{{ old('service') }}" placeholder="e.g. Bridal Makeup, Skincare Treatment" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-amber-800 transition">
                            @error('service') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-stone-700">Preferred Target Date</label>
                            <input type="date" name='appointment_date' required value="{{ old('appointment_date') }}" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-amber-800 transition text-stone-700">
                            @error('appointment_date') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] uppercase tracking-wider font-bold text-stone-700">Special Notes / Requests (Optional)</label>
                        <textarea name='message' rows="4" placeholder="Describe any specific expectations or requests..." class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl p-4 focus:outline-none focus:border-amber-800 transition resize-none">{{ old('message') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-amber-800 hover:bg-amber-900 text-white text-xs uppercase font-semibold tracking-widest py-4 rounded-xl transition shadow-xs">
                            Submit Live Booking Request
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-6">

                <div class="bg-stone-900 text-white p-6 md:p-8 rounded-3xl space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">📅</span>
                        <div>
                            <h3 class="font-serif text-lg tracking-wide">Working Hours</h3>
                            <p class="text-amber-400 text-[10px] uppercase tracking-widest font-bold mt-0.5">Open Throughout the Week</p>
                        </div>
                    </div>
                    <div class="border-t border-white/10 pt-3 flex justify-between items-center text-sm font-light">
                        <span class="text-stone-300">Monday to Sunday</span>
                        <span class="font-mono text-amber-400 font-medium">11:00 AM - 9:00 PM</span>
                    </div>
                </div>

                <div class="bg-white border border-stone-200 rounded-3xl p-6 md:p-8 space-y-6">
                    <h3 class="font-serif text-stone-900 text-xl tracking-wide border-b border-stone-100 pb-3">Contact Details</h3>

                    <div class="space-y-4 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="text-base text-amber-800 mt-0.5">📞</span>
                            <div>
                                <h4 class="font-bold text-stone-900 uppercase text-[9px] tracking-wider mb-0.5">Direct Hotline Support</h4>
                                <p class="text-stone-600 font-mono text-sm">+92 21 35123456</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-base text-emerald-600 mt-0.5">💬</span>
                            <div>
                                <h4 class="font-bold text-stone-900 uppercase text-[9px] tracking-wider mb-0.5">WhatsApp Concierge</h4>
                                <a href="https://wa.me/923001234567" target="_blank" class="text-stone-600 font-mono text-sm hover:text-emerald-600 transition">+92 300 1234567</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-base text-amber-800 mt-0.5">✉️</span>
                            <div>
                                <h4 class="font-bold text-stone-900 uppercase text-[9px] tracking-wider mb-0.5">Official Registry Email</h4>
                                <p class="text-stone-600 font-mono text-sm">appointments@luxurystudio.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-stone-100 pt-5 space-y-4 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="text-base text-stone-400 mt-0.5">📍</span>
                            <div>
                                <h4 class="font-bold text-stone-900 uppercase text-[9px] tracking-wider mb-0.5">Branch 1 Address (Premium Lounge)</h4>
                                <p class="text-stone-600 leading-relaxed font-light text-sm">Plot 45-C, Bukhari Commercial Lane 4, DHA Phase 6, Karachi, Pakistan.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-base text-stone-400 mt-0.5">📍</span>
                            <div>
                                <h4 class="font-bold text-stone-900 uppercase text-[9px] tracking-wider mb-0.5">Branch 2 Address (Aesthetic Suite)</h4>
                                <p class="text-stone-600 leading-relaxed font-light text-sm">Suite 102, Block 2, Main Shahrah-e-Faisal, PECHS, Karachi, Pakistan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-stone-100 pt-4 flex items-center justify-center gap-6 text-xs font-semibold uppercase tracking-wider text-stone-400">
                        <a href="https://www.instagram.com/kashees_official" class="hover:text-amber-800 transition">Instagram</a>
                        <span>•</span>
                        <a href="https://www.facebook.com/kasheesofficial" class="hover:text-amber-800 transition">Facebook</a>
                        <span>•</span>
                        <a href="https://www.tiktok.com/@kashees_official" class="hover:text-amber-800 transition">TikTok</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="w-full h-96 bg-stone-200 border-t border-stone-200 relative grayscale opacity-90 contrast-110">
        <iframe class="w-full h-full border-none" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14484.156108112338!2d67.06813295!3d24.81122175!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33c3dbfb96a11%3A0x7d67cf8e11b332b5!2sDHA%20Phase%206%20Karachi!5e0!3m2!1sen!2spk!4v1710000000000!5m2!1sen!2spk" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

    <div class="fixed bottom-4 right-4 z-50 md:hidden animate-bounce">
        <a href="https://wa.me/923001234567?text=Hi%2C%20I%20want%20to%20book%20an%20appointment%20with%20your%20beauty%20experts." target="_blank" class="flex items-center gap-2 bg-emerald-600 text-white font-semibold text-xs tracking-wider uppercase px-4 py-3 rounded-full shadow-lg hover:bg-emerald-700 transition">
            <span class="text-base">💬</span> Chat Live
        </a>
    </div>

@endsection
