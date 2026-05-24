@extends('layouts.app')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Our Journey & Milestones</h1>
            <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">A chronological look at our evolution, clinical certificates, and excellence.</p>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-20 relative">

        <div class="absolute left-1/2 transform -translate-x-1/2 top-0 bottom-0 w-0.5 bg-amber-700/20 hidden md:block"></div>

        <div class="space-y-16">

            <div class="relative flex flex-col md:flex-row items-center justify-between">
                <div class="w-full md:w-[45%] md:text-right bg-white p-8 rounded-3xl shadow-sm border border-stone-100">
                    <span class="text-xl font-bold font-serif text-amber-800">2021</span>
                    <h3 class="text-lg font-medium text-stone-900 mt-1 mb-2">The Humble Conception</h3>
                    <p class="text-stone-600 text-sm leading-relaxed">Launched our very first premium boutique salon setup focus area, delivering custom bridal services with elite safety profiles.</p>
                </div>
                <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-amber-800 border-4 border-stone-50 rounded-full hidden md:block"></div>
                <div class="w-full md:w-[45%]"></div>
            </div>

            <div class="relative flex flex-col md:flex-row-reverse items-center justify-between">
                <div class="w-full md:w-[45%] bg-white p-8 rounded-3xl shadow-sm border border-stone-100">
                    <span class="text-xl font-bold font-serif text-amber-800">2023</span>
                    <h3 class="text-lg font-medium text-stone-900 mt-1 mb-2">Clinical Aesthetic Expansion</h3>
                    <p class="text-stone-600 text-sm leading-relaxed">Partnered with certified clinical skincare specialists to branch aggressively into advanced, non-invasive clinic therapies.</p>
                </div>
                <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-amber-800 border-4 border-stone-50 rounded-full hidden md:block"></div>
                <div class="w-full md:w-[45%]"></div>
            </div>

            <div class="relative flex flex-col md:flex-row items-center justify-between">
                <div class="w-full md:w-[45%] md:text-right bg-white p-8 rounded-3xl shadow-sm border border-stone-100">
                    <span class="text-xl font-bold font-serif text-amber-800">2026</span>
                    <h3 class="text-lg font-medium text-stone-900 mt-1 mb-2">Multi-Branch Digital Integration</h3>
                    <p class="text-stone-600 text-sm leading-relaxed">Established our multi-branch footprint across major luxury zones, launching a dynamic full-stack booking system engine.</p>
                </div>
                <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-amber-800 border-4 border-stone-50 rounded-full hidden md:block"></div>
                <div class="w-full md:w-[45%]"></div>
            </div>

        </div>
    </section>
@endsection
