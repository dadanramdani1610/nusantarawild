<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — NusantaraWild Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body class="bg-gray-50">
@php
    $nav = [
        ['Dashboard', 'admin.dashboard', 'bi-speedometer2', 'admin.dashboard'],
        ['Destinasi', 'admin.destinasi.index', 'bi-geo-alt', 'admin.destinasi.*'],
        ['Booking', 'admin.booking.index', 'bi-receipt', 'admin.booking.*'],
        ['Users', 'admin.users.index', 'bi-people', 'admin.users.*'],
        ['Staf', 'admin.staf.index', 'bi-person-badge', 'admin.staf.*'],
        ['Pesan Masuk', 'admin.kontak.index', 'bi-envelope', 'admin.kontak.*'],
    ];
@endphp

<div id="sidebarBackdrop" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>
<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full overflow-y-auto bg-forest text-gray-300 transition-transform lg:translate-x-0">
    <a href="{{ route('admin.dashboard') }}" class="flex h-16 items-center gap-2 px-6 font-display text-xl font-bold text-white"><i class="bi bi-compass"></i> NusantaraWild</a>
    <p class="px-6 pb-2 text-[11px] font-semibold uppercase tracking-widest text-gray-500">Menu Admin</p>
    <nav class="space-y-1 px-3">
        @foreach ($nav as [$label, $rute, $ikon, $pola])
            <a href="{{ route($rute) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs($pola) ? 'bg-brand-600 text-white' : 'hover:bg-white/10' }}">
                <i class="bi {{ $ikon }} text-base"></i>{{ $label }}
            </a>
        @endforeach
    </nav>
    <div class="mt-6 space-y-1 border-t border-white/10 px-3 pt-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm hover:bg-white/10"><i class="bi bi-box-arrow-up-right"></i>Lihat Website</a>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-red-300 hover:bg-red-500/10"><i class="bi bi-box-arrow-right"></i>Keluar</button>
        </form>
    </div>
</aside>

<div class="lg:pl-64">
    <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-gray-200 bg-white/90 px-4 backdrop-blur sm:px-8">
        <div class="flex items-center gap-3">
            <button type="button" id="sidebarToggle" class="rounded-lg p-2 text-2xl text-gray-700 lg:hidden" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <h1 class="font-sans text-lg font-bold">@yield('heading', 'Dashboard')</h1>
        </div>
        <p class="hidden text-sm text-gray-500 sm:block"><i class="bi bi-shield-check text-brand-600"></i> {{ auth()->user()->nama }}</p>
    </header>

    @include('partials.flash')

    <main class="p-4 sm:p-8">@yield('content')</main>
</div>

@include('partials.confirm-dialog')
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
