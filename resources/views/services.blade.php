@extends('layouts.app')
@section('title', 'Expert Salon Services & Treatments | Luxury Studio')

@section('content')

    <section class="bg-stone-50 border-b border-stone-200 py-20 px-6 text-center">
        <div class="max-w-3xl mx-auto space-y-4">
            <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Our Menu Matrix</span>
            <h1 class="text-4xl md:text-5xl font-serif text-stone-900 tracking-wide">Our Services</h1>
            <p class="text-stone-400 text-xs tracking-widest uppercase font-medium">Professional beauty and aesthetic services tailored for every client.</p>
            <div class="w-12 h-0.5 bg-amber-700 mx-auto my-4"></div>

            <p class="text-stone-600 text-sm md:text-base leading-relaxed font-light max-w-2xl mx-auto">
                We offer a wide range of professional salon, spa and aesthetic services designed to match different beauty needs. From everyday grooming to event makeovers and advanced skincare, every service is delivered with care, hygiene and attention to detail.
            </p>
        </div>
    </section>


    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">Primary Core Offerings</span>
            <h2 class="text-2xl font-serif text-stone-900 mt-2">Specialized Treatments</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
                @php
                    $imageName = 'makeup.jpg'; // Default fallback asset
                    $normalizedName = strtolower($service->name);

                    if (str_contains($normalizedName, 'makeup')) {
                        $imageName = 'makeupafter.png';
                    } elseif (str_contains($normalizedName, 'hair')) {
                        $imageName = 'hairafter.png';
                    } elseif (str_contains($normalizedName, 'skin')) {
                        $imageName = 'skincare.png';
                    } elseif (str_contains($normalizedName, 'spa')) {
                        $imageName = 'spa.png';
                    } elseif (str_contains($normalizedName, 'nail')) {
                        $imageName = 'nailsafter.png';
                    } elseif (str_contains($normalizedName, 'aesthetic')) {
                        $imageName = 'aesthetic.png';
                    }
                @endphp

                <div class="relative h-[420px] rounded-3xl overflow-hidden shadow-xs flex flex-col justify-between p-8 group hover:shadow-md transition duration-500">
                    <img src="{{ asset('images/' . $imageName) }}" alt="{{ $service->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-102 transition duration-700 z-0">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-950 via-stone-950/60 to-transparent z-10"></div>

                    <div class="relative z-20">
                        <span class="inline-block text-[9px] uppercase tracking-widest text-amber-400 font-bold bg-white/10 backdrop-blur-md px-3 py-1 rounded-full mb-4">
                            Premium Care
                        </span>
                        <h3 class="text-2xl font-serif text-white mb-2 tracking-wide">{{ $service->name }}</h3>
                        <p class="text-stone-200 text-xs leading-relaxed opacity-90 font-light line-clamp-4">
                            {{ $service->description }}
                        </p>
                    </div>

                    <div class="relative z-20 border-t border-white/10 pt-4 flex justify-between items-center">
                        <div class="flex flex-col">
                            <span class="text-[9px] text-stone-400 uppercase tracking-wider">Premium Investment</span>
                            <span class="text-white font-serif font-medium text-sm mt-0.5">{{ $service->price ?? 'Consultation' }}</span>
                        </div>
                        <a href="/contact" class="bg-amber-800 hover:bg-amber-900 text-white text-[11px] uppercase font-semibold tracking-wider px-4 py-2.5 rounded-xl transition shadow-sm">
                            Book Now
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>


    <section class="bg-stone-50 border-t border-stone-200 py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Curated Experiences</span>
                <h2 class="text-3xl font-serif text-stone-900 mt-3">Popular Bundled Packages</h2>
                <div class="w-12 h-0.5 bg-amber-700 mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold tracking-wider text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md">Signature Event</span>
                        <h4 class="font-serif font-medium text-stone-900 text-lg mt-2">Bridal Packages</h4>
                        <p class="text-xs text-stone-500 mt-2 leading-relaxed font-light">Complete luxury transformation layout including premium makeup, hairstyling, and pre-bridal skin therapy tracks.</p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-stone-100 flex justify-between items-center">
                        <span class="text-stone-400 text-xs font-mono">Premium Range</span>
                        <a href="/contact" class="text-amber-800 hover:text-amber-900 text-xs font-semibold tracking-wide">Reserve ➔</a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold tracking-wider text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md">Celebration</span>
                        <h4 class="font-serif font-medium text-stone-900 text-lg mt-2">Party Makeover Packages</h4>
                        <p class="text-xs text-stone-500 mt-2 leading-relaxed font-light">Stunning customized glam, hair alignment, and quick skin glow treatments perfect for high-profile luxury events.</p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-stone-100 flex justify-between items-center">
                        <span class="text-stone-400 text-xs font-mono">Elite Style</span>
                        <a href="/contact" class="text-amber-800 hover:text-amber-900 text-xs font-semibold tracking-wide">Reserve ➔</a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold tracking-wider text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md">Clinical Therapy</span>
                        <h4 class="font-serif font-medium text-stone-900 text-lg mt-2">Skin Glow Packages</h4>
                        <p class="text-xs text-stone-500 mt-2 leading-relaxed font-light">Advanced combination skin protocols utilizing hydrafacial formulas and medical-grade vitamin infusions.</p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-stone-100 flex justify-between items-center">
                        <span class="text-stone-400 text-xs font-mono">Deep Radiance</span>
                        <a href="/contact" class="text-amber-800 hover:text-amber-900 text-xs font-semibold tracking-wide">Reserve ➔</a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-[9px] uppercase font-bold tracking-wider text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md">Restorative</span>
                        <h4 class="font-serif font-medium text-stone-900 text-lg mt-2">Hair Treatment Packages</h4>
                        <p class="text-xs text-stone-500 mt-2 leading-relaxed font-light">Intense therapeutic restoration options specializing in custom keratin, protein matrices, and scalp scaling detoxes.</p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-stone-100 flex justify-between items-center">
                        <span class="text-stone-400 text-xs font-mono">Nourishing</span>
                        <a href="/contact" class="text-amber-800 hover:text-amber-900 text-xs font-semibold tracking-wide">Reserve ➔</a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-stone-900 text-white py-16 px-6 text-center border-t border-stone-800">
        <div class="max-w-2xl mx-auto space-y-4">
            <h3 class="text-2xl md:text-3xl font-serif tracking-wide">Ready to book your service?</h3>
            <p class="text-stone-400 text-xs tracking-wider uppercase font-light">Schedule an slot with our elite medical aesthetic experts and professional salon stylists.</p>
            <div class="pt-4">
                <a href="/contact" class="inline-block bg-amber-800 text-white text-xs uppercase font-semibold tracking-widest px-8 py-4 rounded-xl hover:bg-amber-900 transition shadow-md">
                    Book an Appointment
                </a>
            </div>
        </div>
    </section>

@endsection
