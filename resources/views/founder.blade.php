{{-- @extends('layouts.app')

@section('content')
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-5">
                <div class="bg-stone-200 h-[500px] rounded-3xl overflow-hidden flex items-center justify-center shadow-sm relative group">
                    <span class="text-6xl opacity-20 group-hover:scale-105 transition duration-500">📸</span>
                    <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-sm text-stone-900 text-xs px-4 py-2 rounded-full font-semibold tracking-wider uppercase shadow-sm">
                        Founder & Creative Director
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-semibold tracking-widest text-amber-700 uppercase bg-amber-50 px-3 py-1 rounded-full">The Visionary</span>
                <h1 class="text-4xl md:text-5xl font-serif text-stone-900 font-normal leading-tight">Crafting a New Standard for Luxury Beauty</h1>
                <div class="w-16 h-0.5 bg-amber-700 my-4"></div>

                <p class="text-stone-600 leading-relaxed text-base">
                    Welcome to our premium studio destination. Driven by an absolute passion for clinical refinement, high-end bridal transformations, and authentic client care, I founded this studio to establish a safe, hyper-hygienic, and deeply restorative luxury space.
                </p>
                <p class="text-stone-600 leading-relaxed text-base">
                    We believe that true beauty experiences combine advanced technological aesthetics with therapeutic, high-comfort salon arts. Every service we deliver across our branches is tailored meticulously around your individual needs.
                </p>

                <div class="pt-6">
                    <a href="/founder-history" class="inline-flex items-center gap-2 bg-stone-900 text-white px-6 py-3 rounded-full font-medium text-sm hover:bg-stone-800 transition">
                        Explore Our Milestones Timeline ➔
                    </a>
                </div>
            </div>

        </div>
    </section>
@endsection --}}


@extends('layouts.app')

@section('content')
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-5">
                <div class="bg-stone-200 h-[500px] rounded-3xl overflow-hidden shadow-sm relative group">

                    <img src="{{ asset('images/founder.jpg') }}"
                         alt="Founder & Creative Director"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">

                    <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-sm text-stone-900 text-xs px-4 py-2 rounded-full font-semibold tracking-wider uppercase shadow-sm">
                        Founder & Creative Director
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-semibold tracking-widest text-amber-700 uppercase bg-amber-50 px-3 py-1 rounded-full">The Visionary</span>
                <h1 class="text-4xl md:text-5xl font-serif text-stone-900 font-normal leading-tight">Crafting a New Standard for Luxury Beauty</h1>
                <div class="w-16 h-0.5 bg-amber-700 my-4"></div>

                <p class="text-stone-600 leading-relaxed text-base">
                    Welcome to our premium studio destination. Driven by an absolute passion for clinical refinement, high-end bridal transformations, and authentic client care, I founded this studio to establish a safe, hyper-hygienic, and deeply restorative luxury space.
                </p>
                <p class="text-stone-600 leading-relaxed text-base">
                    We believe that true beauty experiences combine advanced technological aesthetics with therapeutic, high-comfort salon arts. Every service we deliver across our branches is tailored meticulously around your individual needs.
                </p>

                <div class="pt-6">
                    <a href="/founder-history" class="inline-flex items-center gap-2 bg-stone-900 text-white px-6 py-3 rounded-full font-medium text-sm hover:bg-stone-800 transition">
                        Explore Our Milestones Timeline ➔
                    </a>
                </div>
            </div>

        </div>
    </section>
@endsection
