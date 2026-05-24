{{-- @extends('layouts.app')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Our Transformations</h1>
            <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">Real, high-quality results from our salon, spa, and aesthetic clinic sessions.</p>
        </div>
    </section>

    <section x-data="{ activeTab: 'all' }" class="max-w-7xl mx-auto px-6 py-16">

        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">All Work</button>
            <button @click="activeTab = 'makeup'" :class="activeTab === 'makeup' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">Bridal & Party Makeup</button>
            <button @click="activeTab = 'hair'" :class="activeTab === 'hair' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">Hair Transformations</button>
            <button @click="activeTab = 'aesthetic'" :class="activeTab === 'aesthetic' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">Aesthetic Skin Care</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div x-show="activeTab === 'all' || activeTab === 'makeup'" x-transition class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100">
                <div class="grid grid-cols-2 bg-stone-200 h-64 border-b border-stone-100">
                    <div class="flex items-center justify-center border-r border-stone-300 relative">
                        <span class="absolute top-3 left-3 bg-stone-900/40 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold">Before</span>
                        <span class="text-4xl opacity-20">📸</span>
                    </div>
                    <div class="flex items-center justify-center relative">
                        <span class="absolute top-3 left-3 bg-amber-800 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold">After</span>
                        <span class="text-4xl opacity-30">✨</span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">Makeup Artistry</span>
                    <h3 class="text-lg font-serif text-stone-900 mt-1">Premium HD Bridal Glow</h3>
                    <p class="text-stone-500 text-xs leading-relaxed mt-2">Signature soft glam look highlighting radiant skin hydration and classic bridal definition.</p>
                </div>
            </div>

            <div x-show="activeTab === 'all' || activeTab === 'hair'" x-transition class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100">
                <div class="grid grid-cols-2 bg-stone-200 h-64 border-b border-stone-100">
                    <div class="flex items-center justify-center border-r border-stone-300 relative">
                        <span class="absolute top-3 left-3 bg-stone-900/40 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold">Before</span>
                        <span class="text-4xl opacity-20">📸</span>
                    </div>
                    <div class="flex items-center justify-center relative">
                        <span class="absolute top-3 left-3 bg-amber-800 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold">After</span>
                        <span class="text-4xl opacity-30">✨</span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">Hair Transformations</span>
                    <h3 class="text-lg font-serif text-stone-900 mt-1">Custom Balayage & Repair</h3>
                    <p class="text-stone-500 text-xs leading-relaxed mt-2">Intensive structure therapy accompanied by a seamless ash-blonde dimension update.</p>
                </div>
            </div>

            <div x-show="activeTab === 'all' || activeTab === 'aesthetic'" x-transition class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100">
                <div class="grid grid-cols-2 bg-stone-200 h-64 border-b border-stone-100">
                    <div class="flex items-center justify-center border-r border-stone-300 relative">
                        <span class="absolute top-3 left-3 bg-stone-900/40 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold">Before</span>
                        <span class="text-4xl opacity-20">📸</span>
                    </div>
                    <div class="flex items-center justify-center relative">
                        <span class="absolute top-3 left-3 bg-amber-800 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold">After</span>
                        <span class="text-4xl opacity-30">✨</span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">Aesthetic Clinic</span>
                    <h3 class="text-lg font-serif text-stone-900 mt-1">Advanced Laser Glow Therapy</h3>
                    <p class="text-stone-500 text-xs leading-relaxed mt-2">Non-invasive deep tone balancing session showing texture evening and tone clearance.</p>
                </div>
            </div>

        </div>

        <div class="mt-16 bg-stone-50 border border-stone-200 p-6 rounded-2xl max-w-3xl mx-auto">
            <h4 class="text-xs uppercase tracking-widest font-bold text-stone-700 flex items-center gap-1.5 mb-2">
                ⚠️ Clinic Results Disclaimer
            </h4>
            <p class="text-stone-500 text-xs leading-relaxed">
                All before-and-after case files displayed across our clinic gallery are shared with the explicit, informed digital consent of our individual clients. Individual results for clinical and non-invasive aesthetic treatments vary based on unique skin conditions, anatomical types, and lifestyle factors.
            </p>
        </div>

    </section>
@endsection --}}


@extends('layouts.app')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Our Transformations</h1>
            <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">Real, high-quality results from our salon, spa, and aesthetic clinic sessions.</p>
        </div>
    </section>

    <section x-data="{ activeTab: 'all' }" class="max-w-7xl mx-auto px-6 py-16">

        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">All Work</button>
            <button @click="activeTab = 'makeup'" :class="activeTab === 'makeup' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">Bridal & Party Makeup</button>
            <button @click="activeTab = 'hair'" :class="activeTab === 'hair' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">Hair Transformations</button>
            <button @click="activeTab = 'aesthetic'" :class="activeTab === 'aesthetic' ? 'bg-amber-800 text-white' : 'bg-white text-stone-600 border border-stone-200'" class="px-6 py-2 rounded-full text-xs font-semibold tracking-wider uppercase transition">Aesthetic Skin Care</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div x-show="activeTab === 'all' || activeTab === 'makeup'" x-transition class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100 group">
                <div class="grid grid-cols-2 h-64 border-b border-stone-100 overflow-hidden bg-stone-100">
                    <div class="relative overflow-hidden border-r border-white">
                        <img src="{{ asset('images/makeupbefore.png') }}" alt="Makeup Before" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <span class="absolute top-3 left-3 bg-black/50 backdrop-blur-sm text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold z-10">Before</span>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('images/makeupafter.png') }}" alt="Makeup After" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <span class="absolute top-3 left-3 bg-amber-800 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold z-10">After</span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">Makeup Artistry</span>
                    <h3 class="text-lg font-serif text-stone-900 mt-1">Premium HD Bridal Glow</h3>
                    <p class="text-stone-500 text-xs leading-relaxed mt-2">Signature soft glam look highlighting radiant skin hydration and classic bridal definition.</p>
                </div>
            </div>

            <div x-show="activeTab === 'all' || activeTab === 'hair'" x-transition class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100 group">
                <div class="grid grid-cols-2 h-64 border-b border-stone-100 overflow-hidden bg-stone-100">
                    <div class="relative overflow-hidden border-r border-white">
                        <img src="{{ asset('images/hairbefore.png') }}" alt="Hair Before" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <span class="absolute top-3 left-3 bg-black/50 backdrop-blur-sm text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold z-10">Before</span>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('images/hairafter.png') }}" alt="Hair After" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <span class="absolute top-3 left-3 bg-amber-800 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold z-10">After</span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">Hair Transformations</span>
                    <h3 class="text-lg font-serif text-stone-900 mt-1">Custom Balayage & Repair</h3>
                    <p class="text-stone-500 text-xs leading-relaxed mt-2">Intensive structure therapy accompanied by a seamless ash-blonde dimension update.</p>
                </div>
            </div>

            <div x-show="activeTab === 'all' || activeTab === 'aesthetic'" x-transition class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100 group">
                <div class="grid grid-cols-2 h-64 border-b border-stone-100 overflow-hidden bg-stone-100">
                    <div class="relative overflow-hidden border-r border-white">
                        <img src="{{ asset('images/aesthetic.png') }}" alt="Aesthetic Before" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <span class="absolute top-3 left-3 bg-black/50 backdrop-blur-sm text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold z-10">Before</span>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('images/aesthetic.png') }}" alt="Aesthetic After" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <span class="absolute top-3 left-3 bg-amber-800 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold z-10">After</span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-amber-700">Aesthetic Clinic</span>
                    <h3 class="text-lg font-serif text-stone-900 mt-1">Advanced Laser Glow Therapy</h3>
                    <p class="text-stone-500 text-xs leading-relaxed mt-2">Non-invasive deep tone balancing session showing texture evening and tone clearance.</p>
                </div>
            </div>

        </div>

        <div class="mt-16 bg-stone-50 border border-stone-200 p-6 rounded-2xl max-w-3xl mx-auto">
            <h4 class="text-xs uppercase tracking-widest font-bold text-stone-700 flex items-center gap-1.5 mb-2">
                ⚠️ Clinic Results Disclaimer
            </h4>
            <p class="text-stone-500 text-xs leading-relaxed">
                All before-and-after case files displayed across our clinic gallery are shared with the explicit, informed digital consent of our individual clients. Individual results for clinical and non-invasive aesthetic treatments vary based on unique skin conditions, anatomical types, and lifestyle factors.
            </p>
        </div>

    </section>
@endsection
