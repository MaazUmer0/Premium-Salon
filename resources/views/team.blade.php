@extends('layouts.app')

@section('content')

    <section class="bg-stone-50 border-b border-stone-200 py-20 px-6 text-center">
        <div class="max-w-3xl mx-auto space-y-4">
            <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Artisans of Beauty</span>
            <h1 class="text-4xl md:text-5xl font-serif text-stone-900 tracking-wide">Meet Our Professional Team</h1>
            <p class="text-stone-400 text-xs tracking-widest uppercase font-medium">Skilled experts dedicated to beauty, care and transformation.</p>
            <div class="w-12 h-0.5 bg-amber-700 mx-auto my-4"></div>

            <p class="text-stone-600 text-sm md:text-base leading-relaxed font-light max-w-2xl mx-auto">
                Our team includes trained beauty professionals, makeup artists, hair stylists, skincare experts and aesthetic specialists. Each member focuses on quality service, client comfort and results that match individual beauty goals.
            </p>
        </div>
    </section>


    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($team as $member)
                @php
                    $imageFile = 'sara.jpg'; // Dynamic default fallback
                    $normalizedName = strtolower($member->name);

                    if (str_contains($normalizedName, 'amna')) {
                        $imageFile = 'amna.jpg';
                    } elseif (str_contains($normalizedName, 'sara')) {
                        $imageFile = 'sara.jpg';
                    } elseif (str_contains($normalizedName, 'zainab')) {
                        $imageFile = 'zainab.jpg';
                    }
                @endphp

                <div class="bg-white rounded-3xl overflow-hidden shadow-xs border border-stone-200 group hover:shadow-md transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-80 w-full relative overflow-hidden bg-stone-100">
                            <img src="{{ asset('images/' . $imageFile) }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-102 transition duration-700">
                            <div class="absolute bottom-4 left-4 bg-amber-800 text-white text-[10px] uppercase font-semibold tracking-wider px-3 py-1.5 rounded-full shadow-sm z-10">
                                {{ $member->role }}
                            </div>
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex justify-between items-baseline">
                                <h2 class="text-2xl font-serif text-stone-900 tracking-wide">{{ $member->name }}</h2>
                                <span class="text-[10px] font-mono text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-100 font-bold">
                                    {{ $member->experience ?? '5+ Yrs Exp' }}
                                </span>
                            </div>

                            <p class="text-xs font-medium text-stone-400 uppercase tracking-widest">
                                Specialization: <span class="text-stone-700 font-normal normal-case tracking-normal text-sm ml-1">{{ $member->specialization ?? 'Master Artistry' }}</span>
                            </p>

                            <p class="text-stone-600 text-xs leading-relaxed font-light pt-1">
                                {{ $member->bio ?? 'Committed to delivering bespoke aesthetic precision paired with premier luxury salon pampering solutions.' }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <div class="border-t border-stone-100 pt-4">
                            <a href="/contact" class="text-[11px] font-semibold uppercase tracking-widest text-amber-800 hover:text-amber-900 flex items-center gap-1 transition">
                                Schedule with {{ explode(' ', $member->name)[0] }} ➔
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>


    <section class="bg-stone-50 border-y border-stone-200 py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Core Mastery</span>
                <h2 class="text-3xl font-serif text-stone-900 mt-3">Our Fields of Expertise</h2>
                <div class="w-12 h-0.5 bg-amber-700 mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-xl mb-2">💄</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm">Makeup Artistry</h4>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-xl mb-2">✂️</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm">Hair Styling & Color</h4>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-xl mb-2">🧴</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm">Skincare Facials</h4>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-xl mb-2">🧬</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm">Aesthetic Procedures</h4>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-xl mb-2">💅</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm">Nail Extension Care</h4>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-xl mb-2">🧘‍♀️</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm">Spa Therapies</h4>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-stone-900 text-white py-16 px-6">
        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 items-center text-center md:text-left">
            <div class="md:col-span-2 space-y-3">
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-400">Clinical Safety Standards</span>
                <h3 class="text-2xl md:text-3xl font-serif tracking-wide text-white">Clean Tools, Safe Practices & Continuous Training</h3>
                <p class="text-stone-400 text-xs leading-relaxed font-light">
                    Our practitioners undergo continuous skill development tracks. We enforce strict clinical sterilization codes and single-use tool deployment parameters to protect your wellness completely.
                </p>
            </div>
            <div class="text-center md:text-right">
                <a href="/contact" class="inline-block bg-amber-800 text-white text-xs uppercase font-semibold tracking-widest px-8 py-4 rounded-xl hover:bg-amber-900 transition shadow-md">
                    Schedule Appointment
                </a>
            </div>
        </div>
    </section>

@endsection
