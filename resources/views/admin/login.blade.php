@extends('layouts.app')

@section('title', 'Admin Portal Authentication | Luxury Studio')

@section('content')
    <section class="max-w-md mx-auto px-6 py-24">
        <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-stone-200">

            <div class="text-center mb-8">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full">Secure Gateway</span>
                <h1 class="text-2xl font-serif text-stone-900 mt-3">Management Authentication</h1>
                <p class="text-stone-500 text-xs mt-1">Enter your credential matrix keys to open backend access logs.</p>
            </div>

            @if($errors->has('login_error'))
                <div class="bg-red-50 border border-red-100 text-red-700 p-4 rounded-xl mb-6 text-xs font-medium">
                    ❌ {{ $errors->first('login_error') }}
                </div>
            @endif

            <form action="/admin/login" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">User ID / Username</label>
                    <input type="text" name="username" required autocomplete="off" class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Security Password</label>
                    <input type="password" name="password" required class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-700 transition">
                </div>

                <button type="submit" class="w-full bg-stone-900 text-white font-medium py-3.5 rounded-xl hover:bg-stone-800 transition tracking-wide text-xs uppercase font-semibold">
                    Authorize Security Token ➔
                </button>
            </form>

        </div>
    </section>
@endsection
