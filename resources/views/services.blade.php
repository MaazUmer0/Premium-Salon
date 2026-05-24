{{-- @extends('layouts.app')
@section('title', 'Expert Salon Services & Treatments | Luxury Studio')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Our Services</h1> <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">Professional beauty and aesthetic services tailored for every client.</p> </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($services as $service)
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-stone-100 flex flex-col justify-between hover:shadow-md transition duration-300">
                    <div>
                        <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-800 text-xl font-bold mb-6">
                            ✨
                        </div>
                        <h2 class="text-xl font-serif text-stone-900 mb-3">{{ $service->name }}</h2>
                        <p class="text-stone-600 text-sm leading-relaxed mb-6">
                            {{ $service->description }}
                        </p>
                    </div>

                    <div class="border-t border-stone-50 pt-4 flex justify-between items-center">
                        <span class="text-xs text-stone-400 font-medium uppercase tracking-wider">Premium Care</span>
                        <a href="/contact" class="text-amber-800 hover:text-amber-900 text-sm font-semibold tracking-wide flex items-center gap-1 transition">
                            Book Service ➔ </a>
                    </div>
                </div>
            @endforeach

        </div>
    </section>
@endsection --}}


@extends('layouts.app')
@section('title', 'Expert Salon Services & Treatments | Luxury Studio')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Our Services</h1>
            <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">Professional beauty and aesthetic services tailored for every client.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($services as $service)
                @php
                    // Dynamic Image Selection Based on Database Field Name
                    $imageName = 'makeup.jpg'; // fallback

                    if (str_contains(strtolower($service->name), 'makeup')) {
                        $imageName = 'makeupafter.png';
                    } elseif (str_contains(strtolower($service->name), 'hair')) {
                        $imageName = 'hairafter.png';
                    } elseif (str_contains(strtolower($service->name), 'skin')) {
                        $imageName = 'skincare.png';
                    } elseif (str_contains(strtolower($service->name), 'spa')) {
                        $imageName = 'spa.png';
                    } elseif (str_contains(strtolower($service->name), 'nail')) {
                        $imageName = 'nailsafter.png';
                    } elseif (str_contains(strtolower($service->name), 'aesthetic')) {
                        $imageName = 'aesthetic.png';
                    }
                @endphp

                <div class="relative h-[420px] rounded-3xl overflow-hidden shadow-sm flex flex-col justify-between p-8 group hover:shadow-xl transition duration-500">

                    <img src="{{ asset('images/' . $imageName) }}"
                         alt="{{ $service->name }}"
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700 z-0">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-black/20 z-10"></div>

                    <div class="relative z-20">
                        <span class="inline-block text-[10px] uppercase tracking-widest text-amber-400 font-bold bg-white/10 backdrop-blur-sm px-3 py-1 rounded-full mb-6">
                            Premium Care
                        </span>

                        <h2 class="text-2xl font-serif text-white mb-3 tracking-wide">{{ $service->name }}</h2>
                        <p class="text-stone-200 text-sm leading-relaxed opacity-90">
                            {{ $service->description }}
                        </p>
                    </div>

                    <div class="relative z-20 border-t border-white/10 pt-4 flex justify-between items-center">
                        <span class="text-xs text-stone-300 font-medium uppercase tracking-wider">Luxury Experience</span>
                        <a href="/contact" class="bg-amber-800 hover:bg-amber-900 text-white text-xs uppercase font-semibold tracking-widest px-4 py-2 rounded-xl transition duration-300">
                            Book Now
                        </a>
                    </div>
                </div>
            @endforeach

        </div>
    </section>
@endsection
