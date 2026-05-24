{{-- @extends('layouts.app')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Meet Our Experts</h1>
            <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">A dedicated team of certified beauty and aesthetic professionals.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach($team as $member)
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100 group hover:shadow-md transition duration-300">

                    <div class="bg-stone-200 h-72 w-full flex items-center justify-center relative overflow-hidden">
                        <span class="text-5xl opacity-30 group-hover:scale-105 transition duration-500">✨</span>
                        <div class="absolute bottom-4 left-4 bg-amber-800 text-white text-xs px-3 py-1.5 rounded-full font-medium tracking-wider uppercase">
                            {{ $member->role }}
                        </div>
                    </div>

                    <div class="p-8">
                        <h2 class="text-2xl font-serif text-stone-900 mb-2">{{ $member->name }}</h2>
                        <p class="text-stone-600 text-sm leading-relaxed mb-6">
                            {{ $member->bio }}
                        </p>
                        <div class="border-t border-stone-100 pt-4">
                            <a href="/contact" class="text-xs font-semibold uppercase tracking-widest text-amber-700 hover:text-amber-900 transition">
                                Book consultation with {{ explode(' ', $member->name)[0] }} ➔
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </section>
@endsection --}}


@extends('layouts.app')

@section('content')
    <section class="bg-stone-100 py-16 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl font-serif text-stone-900 tracking-wide">Meet Our Experts</h1>
            <p class="text-stone-600 mt-3 text-sm tracking-wide uppercase">A dedicated team of certified beauty and aesthetic professionals.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach($team as $member)
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-stone-100 group hover:shadow-md transition duration-300">

                    <div class="h-72 w-full relative overflow-hidden bg-stone-100">
                        @php
                            // Match database name string to specific image file names
                            $imageFile = 'sara.jpg'; // fallback default

                            if (str_contains(strtolower($member->name), 'amna')) {
                                $imageFile = 'amna.jpg';
                            } elseif (str_contains(strtolower($member->name), 'sara')) {
                                $imageFile = 'sara.jpg';
                            } elseif (str_contains(strtolower($member->name), 'zainab')) {
                                $imageFile = 'zainab.jpg';
                            }
                        @endphp

                        <img src="{{ asset('images/' . $imageFile) }}"
                             alt="{{ $member->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700">

                        <div class="absolute bottom-4 left-4 bg-amber-800 text-white text-xs px-3 py-1.5 rounded-full font-medium tracking-wider uppercase shadow-sm z-10">
                            {{ $member->role }}
                        </div>
                    </div>

                    <div class="p-8">
                        <h2 class="text-2xl font-serif text-stone-900 mb-2">{{ $member->name }}</h2>
                        <p class="text-stone-600 text-sm leading-relaxed mb-6">
                            {{ $member->bio }}
                        </p>
                        <div class="border-t border-stone-100 pt-4">
                            <a href="/contact" class="text-xs font-semibold uppercase tracking-widest text-amber-700 hover:text-amber-900 transition">
                                Book consultation with {{ explode(' ', $member->name)[0] }} ➔
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </section>
@endsection
