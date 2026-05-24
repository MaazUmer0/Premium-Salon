{{-- @extends('layouts.app')

@section('title', 'Admin Bookings Panel | Luxury Studio')

@section('content')
    <section class="bg-stone-900 text-white py-12 px-6 shadow-sm">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-400">Management Panel</span>
                <h1 class="text-3xl font-serif mt-1 tracking-wide">Client Appointments</h1>
            </div>
            <div class="bg-white/10 px-4 py-2 rounded-2xl backdrop-blur-sm border border-white/10 text-xs font-medium tracking-wide">
                Total Bookings: <span class="text-amber-400 font-bold text-sm ml-1">{{ $bookings->count() }}</span>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="bg-white rounded-3xl shadow-sm border border-stone-200 overflow-hidden">

            @if($bookings->isEmpty())
                <div class="text-center py-20 px-6">
                    <span class="text-4xl opacity-40">📅</span>
                    <h3 class="text-stone-800 font-serif text-lg mt-4">No appointments scheduled yet</h3>
                    <p class="text-stone-500 text-xs mt-1">When clients submit your contact form, their information matches here.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-200 text-[10px] uppercase font-bold tracking-widest text-stone-500">
                                <th class="py-4 px-6">Client Details</th>
                                <th class="py-4 px-6">Requested Service</th>
                                <th class="py-4 px-6">Appointment Date</th>
                                <th class="py-4 px-6">Special Instructions</th>
                                <th class="py-4 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-sm">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-stone-50/50 transition">

                                    <td class="py-5 px-6">
                                        <div class="font-medium text-stone-900">{{ $booking->name }}</div>
                                        <div class="text-xs text-stone-400 mt-0.5">{{ $booking->email }}</div>
                                        <div class="text-xs text-stone-500 font-mono mt-1">{{ $booking->phone }}</div>
                                    </td>

                                    <td class="py-5 px-6">
                                        <span class="inline-block bg-amber-50 text-amber-900 border border-amber-100 text-[11px] font-medium px-2.5 py-1 rounded-full uppercase tracking-wider">
                                            {{ $booking->service }}
                                        </span>
                                    </td>

                                    <td class="py-5 px-6 font-medium text-stone-700">
                                        {{ \Carbon\Carbon::parse($booking->appointment_date)->format('M d, Y') }}
                                    </td>

                                    <td class="py-5 px-6 max-w-xs">
                                        <p class="text-stone-500 text-xs leading-relaxed truncate hover:text-clip hover:whitespace-normal transition-all" title="{{ $booking->message }}">
                                            {{ $booking->message ?? '—' }}
                                        </p>
                                    </td>

                                    <td class="py-5 px-6 text-right space-x-2 whitespace-nowrap">
                                        <a href="mailto:{{ $booking->email }}?subject=Appointment Confirmation"
                                           class="inline-block border border-stone-200 bg-white hover:bg-stone-50 p-2 rounded-xl text-stone-600 transition shadow-xs"
                                           title="Email Client">
                                            ✉️
                                        </a>

                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $booking->phone);
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=Hello%20{{ urlencode($booking->name) }},%20this%20is%20Luxury%20Studio%20reaching%20out%20regarding%20your%20appointment..."
                                           target="_blank"
                                           class="inline-block bg-emerald-600 hover:bg-emerald-700 p-2 rounded-xl text-white transition shadow-xs"
                                           title="WhatsApp Client">
                                            💬
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection --}}


@extends('layouts.app')

@section('title', 'Admin Bookings Panel | Luxury Studio')

@section('content')
    <section class="bg-stone-900 text-white py-12 px-6 shadow-sm">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-[10px] uppercase font-bold tracking-widest text-amber-400">Management Panel</span>
                <h1 class="text-3xl font-serif mt-1 tracking-wide">Client Appointments</h1>
            </div>
            <div class="bg-white/10 px-4 py-2 rounded-2xl backdrop-blur-sm border border-white/10 text-xs font-medium tracking-wide">
                Total Bookings: <span class="text-amber-400 font-bold text-sm ml-1">{{ $bookings->count() }}</span>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="bg-white rounded-3xl shadow-sm border border-stone-200 overflow-hidden">

            @if($bookings->isEmpty())
                <div class="text-center py-20 px-6">
                    <span class="text-4xl opacity-40">📅</span>
                    <h3 class="text-stone-800 font-serif text-lg mt-4">No appointments scheduled yet</h3>
                    <p class="text-stone-500 text-xs mt-1">When clients submit your contact form, their information matches here.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-200 text-[10px] uppercase font-bold tracking-widest text-stone-500">
                                <th class="py-4 px-6">Client Details</th>
                                <th class="py-4 px-6">Requested Service</th>
                                <th class="py-4 px-6">Appointment Date</th>
                                <th class="py-4 px-6">Special Instructions</th>
                                <th class="py-4 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-sm">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-stone-50/50 transition">

                                    <td class="py-5 px-6">
                                        <div class="font-medium text-stone-900">{{ $booking->name }}</div>
                                        <div class="text-xs text-stone-400 mt-0.5">{{ $booking->email }}</div>
                                        <div class="text-xs text-stone-500 font-mono mt-1">{{ $booking->phone }}</div>
                                    </td>

                                    <td class="py-5 px-6">
                                        <span class="inline-block bg-amber-50 text-amber-900 border border-amber-100 text-[11px] font-medium px-2.5 py-1 rounded-full uppercase tracking-wider">
                                            {{ $booking->service }}
                                        </span>
                                    </td>

                                    <td class="py-5 px-6 font-medium text-stone-700">
                                        {{ \Carbon\Carbon::parse($booking->appointment_date)->format('M d, Y') }}
                                    </td>

                                    <td class="py-5 px-6 max-w-xs">
                                        <p class="text-stone-500 text-xs leading-relaxed truncate hover:text-clip hover:whitespace-normal transition-all" title="{{ $booking->message }}">
                                            {{ $booking->message ?? '—' }}
                                        </p>
                                    </td>

                                    <td class="py-5 px-6 text-right space-x-2 whitespace-nowrap">
                                        <a href="mailto:{{ $booking->email }}?subject=Appointment Confirmation"
                                           class="inline-block border border-stone-200 bg-white hover:bg-stone-50 p-2 rounded-xl text-stone-600 transition shadow-xs"
                                           title="Email Client">
                                            ✉️
                                        </a>

                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $booking->phone);
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=Hello%20{{ urlencode($booking->name) }},%20this%20is%20Luxury%20Studio%20reaching%20out%20regarding%20your%20appointment..."
                                           target="_blank"
                                           class="inline-block bg-emerald-600 hover:bg-emerald-700 p-2 rounded-xl text-white transition shadow-xs"
                                           title="WhatsApp Client">
                                            💬
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
