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

{{--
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
@endsection --}}



@extends('layouts.app')
@section('title', 'Our Founder’s Message & Vision | Luxury Studio')

@section('content')

    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-5 space-y-4">
                <div class="bg-stone-200 h-[550px] rounded-3xl overflow-hidden shadow-xs relative group border border-stone-200">
                    <img src="{{ asset('images/founder.jpg') }}" alt="Founder Portrait" class="w-full h-full object-cover group-hover:scale-102 transition duration-700">
                    <div class="absolute bottom-6 left-6 bg-stone-900/90 backdrop-blur-md text-white text-[10px] tracking-widest uppercase px-4 py-2 rounded-full font-semibold shadow-xs">
                        Founder & Creative Director
                    </div>
                </div>
                <p class="text-stone-400 font-serif italic text-xs text-center tracking-wide">
                    "Empowering individuals through the precise art of aesthetic transformation."
                </p>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <span class="text-[10px] font-bold tracking-widest text-amber-700 uppercase bg-amber-50 px-3 py-1 rounded-full inline-block">Founder’s Message</span>
                <h1 class="text-4xl md:text-5xl font-serif text-stone-900 leading-tight">A Message from Our Founder</h1>
                <div class="w-16 h-0.5 bg-amber-700 my-4"></div>

                <p class="text-stone-800 font-medium leading-relaxed text-base">
                    The founder of this beauty and wellness brand began her journey with a deep passion for makeup artistry, transformation and client care. Over the years, this passion grew into a professional vision: to create a premium destination where clients can experience beauty, confidence and comfort in one place.
                </p>

                <div class="space-y-4 text-stone-600 text-sm md:text-base leading-relaxed font-light">
                    <p>
                        Welcome to our sanctuary. My professional foundational benchmarks started purely from freelancing, where working one-on-one with clients taught me the supreme importance of tailored client care. I quickly realized that true styling is about building deep layers of trust.
                    </p>
                    <p>
                        Every year, our operations remain focused on extreme quality controls, total structural hygiene, and continuous skill improvement. We don't just provide standard treatments—we curate safe, customized, and premium experiences designed around your distinct personal wellness goals.
                    </p>
                </div>

                <div class="pt-4 border-t border-stone-200 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-stone-50 p-4 rounded-xl border border-stone-200 flex gap-3">
                        <span class="text-amber-800 text-base"></span>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-900">Bespoke Spaces</h4>
                            <p class="text-xs text-stone-500 mt-1 font-light">To create a premium beauty and wellness destination.</p>
                        </div>
                    </div>
                    <div class="bg-stone-50 p-4 rounded-xl border border-stone-200 flex gap-3">
                        <span class="text-amber-800 text-base"></span>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-900">Unified Excellence</h4>
                            <p class="text-xs text-stone-500 mt-1 font-light">To combine salon expertise with aesthetic care seamlessly.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row items-center gap-4">
                    <a href="/founder-history" class="w-full sm:w-auto text-center inline-block bg-stone-900 text-white text-xs uppercase font-semibold tracking-widest px-6 py-4 rounded-xl hover:bg-stone-800 transition shadow-sm">
                        Read the Complete Journey
                    </a>
                    <a href="/contact" class="w-full sm:w-auto text-center inline-block bg-amber-800 text-white text-xs uppercase font-semibold tracking-widest px-6 py-4 rounded-xl hover:bg-amber-900 transition shadow-sm">
                        Book With Our Experts
                    </a>
                </div>
            </div>

        </div>
    </section>

@endsection
