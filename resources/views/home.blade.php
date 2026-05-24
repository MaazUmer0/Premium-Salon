@extends('layouts.app')

@section('content')

    <section class="relative h-[650px] flex items-center justify-center text-center">
        <img src="{{ asset('images/hero.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Premium Salon Cover Banner">
        <div class="absolute inset-0 bg-stone-950/40 backdrop-blur-[1px]"></div>

        <div class="relative z-10 max-w-4xl mx-auto text-white px-6">
            <span class="text-xs font-semibold uppercase tracking-widest bg-amber-800/80 backdrop-blur-md text-white px-4 py-1.5 rounded-full">
                Welcome To Luxury Experience
            </span>

            <h1 class="text-4xl md:text-6xl font-serif mt-6 leading-tight tracking-wide">
                Premium Beauty, Salon &<br>Aesthetic Experience
            </h1>

            <p class="mt-6 text-base md:text-lg max-w-2xl mx-auto text-stone-100/90 leading-relaxed">
                A modern beauty and wellness destination offering professional salon, skincare, spa and aesthetic services.
            </p>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="/contact" class="bg-amber-800 text-white px-8 py-3.5 rounded-full font-medium hover:bg-amber-900 transition shadow-md tracking-wide text-sm">
                    Book an Appointment
                </a>
                <a href="/services" class="bg-white/10 border border-white/40 text-white px-8 py-3.5 rounded-full font-medium hover:bg-white hover:text-stone-900 transition tracking-wide text-sm">
                    Explore Services
                </a>
            </div>
        </div>
    </section>


    <section class="bg-white py-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">About Our Studio</span>
            <h2 class="text-3xl font-serif text-stone-900 mt-4 tracking-wide">Absolute Quality, Comfort & Hygiene</h2>
            <div class="w-12 h-0.5 bg-amber-700 mx-auto mt-4 mb-6"></div>

            <p class="text-stone-600 text-base md:text-lg leading-relaxed max-w-3xl mx-auto font-light">
                Our beauty and wellness studio is designed to provide a premium experience in a comfortable and professional environment. We offer a complete range of salon, spa, skincare and aesthetic services under one roof, helping every client look confident, refreshed and beautiful.
            </p>
        </div>
    </section>


    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-center mb-12">
            <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Catalog Overview</span>
            <h2 class="text-3xl font-serif text-stone-900 mt-3">Our Specialized Departments</h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
            @php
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
                <div class="bg-white p-5 rounded-3xl shadow-xs border border-stone-100 hover:border-amber-200 hover:shadow-sm transition duration-300 flex flex-col items-center group">
                    <div class="w-20 h-20 rounded-2xl overflow-hidden mb-4 bg-stone-50 shadow-inner">
                        <img src="{{ asset('images/' . $service['image']) }}" alt="{{ $service['name'] }} Department Asset" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <h3 class="font-medium text-stone-800 text-xs uppercase tracking-wider mt-1">{{ $service['name'] }}</h3>
                </div>
            @endforeach
        </div>
    </section>


    <section class="bg-stone-50 border-y border-stone-200 py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">The Luxury Edge</span>
                <h2 class="text-3xl font-serif text-stone-900 mt-3">Why Elite Clients Choose Us</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-8 text-center">
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-2xl mb-3">🎓</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm tracking-wide">Professional Team</h4>
                    <p class="text-xs text-stone-500 mt-2 leading-relaxed">Certified specialists delivering premier clinic treatments.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-2xl mb-3">🔬</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm tracking-wide">Modern Techniques</h4>
                    <p class="text-xs text-stone-500 mt-2 leading-relaxed">Advanced state-of-the-art beauty technology matrices.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-2xl mb-3">✨</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm tracking-wide">Clean Environment</h4>
                    <p class="text-xs text-stone-500 mt-2 leading-relaxed">Absolute sterile spaces maintaining elite hygiene codes.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-2xl mb-3">🤍</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm tracking-wide">Customized Care</h4>
                    <p class="text-xs text-stone-500 mt-2 leading-relaxed">Bespoke diagnostic protocols tailored per individual client.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs">
                    <div class="text-2xl mb-3">👑</div>
                    <h4 class="font-serif font-medium text-stone-900 text-sm tracking-wide">Premium Experience</h4>
                    <p class="text-xs text-stone-500 mt-2 leading-relaxed">Uncompromised luxury and dedicated absolute client pampering.</p>
                </div>
            </div>
        </div>
    </section>


    <section class="max-w-5xl mx-auto px-6 py-24">
        <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-sm grid grid-cols-1 md:grid-cols-2 items-center">
            <div class="h-80 md:h-full bg-stone-100">
                <img src="{{ asset('images/founder.jpg') }}" class="w-full h-full object-cover" alt="Studio Founder Journey Portrait">
            </div>
            <div class="p-8 md:p-12 space-y-4">
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">The Visionary Vision</span>
                <h3 class="text-2xl font-serif text-stone-900 tracking-wide">Crafting a New Legacy in Aesthetics</h3>
                <div class="w-8 h-0.5 bg-amber-700 mt-2"></div>
                <p class="text-stone-600 text-sm leading-relaxed font-light">
                    Driven by passion and built on absolute excellence, our founder embarked on a mission to redefine advanced clinical beauty care. By bringing together world-class medical-grade technology and luxury salon pampering, she established an oasis where health meets premium aesthetic brilliance seamlessly.
                </p>
                <div class="pt-2">
                    <a href="/founder" class="inline-block bg-stone-900 text-white text-xs uppercase font-semibold tracking-wider px-6 py-3 rounded-full hover:bg-stone-800 transition">
                        Read Founder Story
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-stone-50 border-t border-stone-200 py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Real Transformative Results</span>
                <h2 class="text-3xl font-serif text-stone-900 mt-3">Before & After Previews</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $cases = ['hairafter.png', 'makeupafter.png', 'skincare.png', 'spa.png'];
                @endphp
                @foreach($cases as $case)
                    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-xs group">
                        <div class="h-64 overflow-hidden bg-stone-100">
                            <img src="{{ asset('images/' . $case) }}" class="w-full h-full object-cover group-hover:scale-102 transition duration-500" alt="Clinic Transformation Profile Portfolio">
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="/work" class="inline-block border border-stone-300 bg-white text-stone-800 text-xs uppercase font-semibold tracking-wider px-8 py-3.5 rounded-full hover:bg-stone-50 transition">
                    View Our Work
                </a>
            </div>
        </div>
    </section>


    <section class="bg-stone-900 text-white py-14 px-6 text-center">
        <div class="max-w-4xl mx-auto space-y-6">
            <h3 class="text-2xl md:text-3xl font-serif tracking-wide text-white">Book Your Premium Treatment Appointment Today</h3>
            <p class="text-stone-400 text-xs uppercase tracking-widest max-w-xl mx-auto">Experience unmatched clinical hygiene standards paired with absolute luxury lifestyle comfort.</p>

            <div class="flex flex-wrap justify-center gap-4 pt-2">
                <a href="tel:+9231167073294" class="bg-amber-800 text-white text-xs uppercase font-semibold tracking-wider px-6 py-3.5 rounded-xl hover:bg-amber-900 transition">
                    📞 Call +92 311 67073294
                </a>
                <a href="https://wa.me/923116707294?text=Hi,%20I've%20visited%20your%20website%20and%20want%20to%20book%20an%20appointment." target="_blank" class="bg-emerald-600 text-white text-xs uppercase font-semibold tracking-wider px-6 py-3.5 rounded-xl hover:bg-emerald-700 transition">
                    💬 Chat on WhatsApp
                </a>
            </div>
        </div>
    </section>

@endsection
