{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Premium Beauty Salon, Spa & Aesthetic Clinic')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#FAF9F6] text-gray-800 antialiased">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <img src="{{ asset('images/Gemini_Generated_Image_ydhr2nydhr2nydhr.png') }}" class="h-10 w-auto" alt="Salon Logo">

        <nav class="hidden md:flex space-x-8 font-medium text-sm tracking-wide">
            <a href="/" class="hover:text-amber-600 transition">Home</a>
            <a href="/services" class="hover:text-amber-600 transition">Services</a>
            <a href="/team" class="hover:text-amber-600 transition">Team</a>
            <a href="/founder" class="hover:text-amber-600 transition">Founder Story</a>
            <a href="/founder-history" class="hover:text-amber-600 transition">Our History</a>
            <a href="/work" class="hover:text-amber-600 transition">Work</a> <a href="/contact" class="hover:text-amber-600 transition">Contact</a>
        </nav>
            <div>
                <a href="/contact" class="bg-amber-800 text-white px-5 py-2.5 rounded-full text-sm font-semibold tracking-wide hover:bg-amber-900 transition">
                    Book Now
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-stone-900 text-stone-400 py-12 mt-20 text-sm">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-white text-lg font-serif mb-4">Premium Beauty & Aesthetic Studio</h3>
                <p class="leading-relaxed text-stone-400">Professional salon, spa, skincare, and aesthetic services delivered with absolute quality, hygiene, and client care.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="/" class="hover:text-white">Home</a></li>
                    <li><a href="/services" class="hover:text-white">Services</a></li>
                    <li><a href="/contact" class="hover:text-white">Book Appointment</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Connect</h4>
                <p>Phone: +92 311 67073294</p>
                <p class="mt-2">Timings: Mon - Sun (11:00 AM - 9:00 PM)</p>
            </div>
        </div>
    </footer>
<a href="https://wa.me/923116707294?text=Hi,%20I've%20visited%20your%20website%20and%20want%20to%20book%20an%20appointment."
   target="_blank"
   class="fixed bottom-6 right-6 bg-[#25D366] text-white p-4 rounded-full shadow-lg z-50 hover:bg-[#20ba5a] transition duration-300 flex items-center justify-center group">
    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397 0 11.93 0c3.165.001 6.14 1.233 8.377 3.469 2.237 2.235 3.469 5.211 3.469 8.378 0 6.582-5.337 11.93-11.87 11.93-2.01 0-3.987-.511-5.741-1.486L0 24zm6.59-4.846c1.66.988 3.311 1.474 5.343 1.475 5.394 0 9.782-4.387 9.782-9.782 0-2.592-1.01-5.028-2.845-6.863C17.034 2.149 14.599 1.14 12.01 1.14c-5.395 0-9.782 4.387-9.782 9.782 0 2.052.524 3.763 1.54 5.432l-.985 3.593 3.684-.966z"/>
    </svg>
    <span class="max-w-0 overflow-hidden group-hover:max-w-xs group-hover:ml-2 font-medium text-xs tracking-wider uppercase transition-all duration-300 ease-out">Chat With Us</span>
</a>
</body>
</html> --}}


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Premium Beauty Salon, Spa & Aesthetic Clinic')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#FAF9F6] text-gray-800 antialiased">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/">
                <img src="{{ asset('images/Gemini_Generated_Image_ydhr2nydhr2nydhr.png') }}" class="h-10 w-auto" alt="Salon Logo">
            </a>

            <nav class="hidden md:flex space-x-8 font-medium text-sm tracking-wide">
                <a href="/" class="hover:text-amber-600 transition">Home</a>
                <a href="/services" class="hover:text-amber-600 transition">Services</a>
                <a href="/team" class="hover:text-amber-600 transition">Team</a>
                <a href="/founder" class="hover:text-amber-600 transition">Founder Story</a>
                <a href="/founder-history" class="hover:text-amber-600 transition">Our History</a>
                <a href="/work" class="hover:text-amber-600 transition">Work</a>
                <a href="/contact" class="hover:text-amber-600 transition">Contact</a>
            </nav>

            <div class="flex items-center gap-4">
                @if(session('admin_authenticated') === true)
                    <a href="/admin/appointments" class="text-stone-600 hover:text-stone-900 text-xs font-semibold uppercase tracking-wider">
                        Dashboard
                    </a>
                    <a href="#"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider transition">
                        Logout
                    </a>
                    <form id="logout-form" action="/admin/logout" method="POST" class="hidden">
                        @csrf
                    </form>
                @else
                    <a href="/admin/login" class="text-stone-500 hover:text-stone-900 text-xs font-semibold uppercase tracking-wider transition">
                        Admin Portal 👤
                    </a>
                @endif

                <a href="/contact" class="bg-amber-800 text-white px-5 py-2.5 rounded-full text-sm font-semibold tracking-wide hover:bg-amber-900 transition">
                    Book Now
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-stone-900 text-stone-400 py-12 mt-20 text-sm">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-white text-lg font-serif mb-4">Premium Beauty & Aesthetic Studio</h3>
                <p class="leading-relaxed text-stone-400">Professional salon, spa, skincare, and aesthetic services delivered with absolute quality, hygiene, and client care.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="/" class="hover:text-white">Home</a></li>
                    <li><a href="/services" class="hover:text-white">Services</a></li>
                    <li><a href="/contact" class="hover:text-white">Book Appointment</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4">Connect</h4>
                <p>Phone: +92 311 67073294</p>
                <p class="mt-2">Timings: Mon - Sun (11:00 AM - 9:00 PM)</p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/923116707294?text=Hi,%20I've%20visited%20your%20website%20and%20want%20to%20book%20an%20appointment."
       target="_blank"
       class="fixed bottom-6 right-6 bg-[#25D366] text-white p-4 rounded-full shadow-lg z-50 hover:bg-[#20ba5a] transition duration-300 flex items-center justify-center group">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397 0 11.93 0c3.165.001 6.14 1.233 8.377 3.469 2.237 2.235 3.469 5.211 3.469 8.378 0 6.582-5.337 11.93-11.87 11.93-2.01 0-3.987-.511-5.741-1.486L0 24zm6.59-4.846c1.66.988 3.311 1.474 5.343 1.475 5.394 0 9.782-4.387 9.782-9.782 0-2.592-1.01-5.028-2.845-6.863C17.034 2.149 14.599 1.14 12.01 1.14c-5.395 0-9.782 4.387-9.782 9.782 0 2.052.524 3.763 1.54 5.432l-.985 3.593 3.684-.966z"/>
        </svg>
        <span class="max-w-0 overflow-hidden group-hover:max-w-xs group-hover:ml-2 font-medium text-xs tracking-wider uppercase transition-all duration-300 ease-out">Chat With Us</span>
    </a>
</body>
</html>

