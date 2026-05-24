@extends('layouts.app')

@section('content')

    <section class="relative h-[600px] flex items-center justify-center text-center">

        <!-- Background Image -->
        <img src="{{ asset('images/hero.jpg') }}"
            class="absolute inset-0 w-full h-full object-cover"
            alt="Salon Hero">

        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Content -->
        <div class="relative z-10 max-w-4xl mx-auto text-white px-6">

            <span class="text-xs font-semibold tracking-widest uppercase bg-white/20 px-3 py-1 rounded-full">
                Welcome To Luxury
            </span>

            <h1 class="text-4xl md:text-6xl font-serif mt-6 leading-tight">
                Premium Beauty, Salon &<br>Aesthetic Experience
            </h1>

            <p class="mt-6 text-base md:text-lg max-w-2xl mx-auto">
                A modern beauty and wellness destination offering professional salon, skincare, spa, and aesthetic services.
            </p>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="/contact" class="bg-amber-800 text-white px-8 py-3.5 rounded-full font-medium hover:bg-amber-900 transition shadow-sm">
                    Book an Appointment
                </a>

                <a href="/services" class="bg-white/20 border border-white text-white px-8 py-3.5 rounded-full font-medium hover:bg-white hover:text-stone-900 transition">
                    Explore Services
                </a>
            </div>

        </div>

    </section>

{{--
    <section class="relative bg-stone-100 py-24 px-6 text-center md:py-32">
        <div class="max-w-4xl mx-auto">
            <span class="text-xs font-semibold tracking-widest text-amber-700 uppercase bg-amber-50 px-3 py-1 rounded-full">Welcome To Luxury</span>
            <h1 class="text-4xl md:text-6xl font-serif text-stone-900 font-normal tracking-wide mt-6 leading-tight">
                Premium Beauty, Salon &<br>Aesthetic Experience
            </h1>
            <p class="text-stone-600 mt-6 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                A modern beauty and wellness destination offering professional salon, skincare, spa, and aesthetic services.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="/contact" class="bg-amber-800 text-white px-8 py-3.5 rounded-full font-medium hover:bg-amber-900 transition shadow-sm">
                    Book an Appointment
                </a>
                <a href="/services" class="bg-white border border-stone-300 text-stone-800 px-8 py-3.5 rounded-full font-medium hover:bg-stone-50 transition">
                    Explore Services
                </a>
            </div>
        </div>
    </section> --}}

    <section class="max-w-7xl mx-auto px-6 py-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-serif text-stone-900">Our Services Overview</h2>
                <div class="w-12 h-0.5 bg-amber-700 mx-auto mt-3"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
                @php
                    // Mapping each service title to its exact image file inside public/images/
                    $previews = [
                        ['name' => 'Makeup', 'image' => 'makeupafter.png'],
                        ['name' => 'Hair', 'image' => 'hairafter.png'],
                        ['name' => 'Skin Care', 'image' => 'skincare.png'],
                        ['name' => 'Spa', 'image' => 'spa.png'],
                        ['name' => 'Nails', 'image' => 'nailsafter.png'],
                        ['name' => 'Aesthetic Treatments', 'image' => 'aesthetic.png'],
                    ];
                @endphp

                @foreach($previews as $service)
                    <div class="bg-white p-4 rounded-3xl shadow-sm border border-stone-100 hover:border-amber-200 transition duration-300 flex flex-col items-center group">

                        <div class="w-16 h-16 rounded-2xl overflow-hidden mb-4 bg-stone-100 shadow-inner">
                            <img src="{{ asset('images/' . $service['image']) }}"
                                alt="{{ $service['name'] }} Service Preview"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>

                        <h3 class="font-medium text-stone-800 text-sm tracking-wide mt-1">{{ $service['name'] }}</h3>
                    </div>
                @endforeach
            </div>
    </section>

{{--
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-serif text-stone-900">Our Services Overview</h2>
            <div class="w-12 h-0.5 bg-amber-700 mx-auto mt-3"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
            @php
                $previews = ['Makeup', 'Hair', 'Skin Care', 'Spa', 'Nails', 'Aesthetic Treatments'];
            @endphp

            @foreach($previews as $service)
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-stone-100 hover:border-amber-200 transition duration-300">
                    <div class="w-10 h-10 bg-amber-50 rounded-full mx-auto mb-4 flex items-center justify-center text-amber-800 font-bold">✨</div>
                    <h3 class="font-medium text-stone-800 text-sm tracking-wide">{{ $service }}</h3>
                </div>
            @endforeach
        </div>
    </section> --}}
@endsection
