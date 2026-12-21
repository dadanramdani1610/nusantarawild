@php
    $menu = [
        ['Beranda', 'home', 'home'],
        ['Destinasi', 'destinasi.index', 'destinasi*'],
        ['Tentang', 'tentang', 'tentang'],
        ['Staf Kami', 'staf', 'staf'],
        ['Kontak', 'kontak', 'kontak'],
    ];
@endphp
<header id="mainNavbar" class="fixed inset-x-0 top-0 z-50 border-b border-gray-100 bg-white/90 backdrop-blur transition-shadow">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-xl font-bold text-brand-700">
            <i class="bi bi-compass"></i> NusantaraWild
        </a>

        <ul class="hidden items-center gap-1 lg:flex">
            @foreach ($menu as [$label, $rute, $pola])
                <li>
                    <a href="{{ route($rute) }}"
                       class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs($pola) ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
            @auth
                @if (auth()->user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-amber-600 hover:bg-amber-50"><i class="bi bi-speedometer2 mr-1"></i>Dashboard Admin</a></li>
                @endif
            @endauth
        </ul>

        <div class="hidden items-center gap-2 lg:flex">
            @auth
                <a href="{{ route('booking.riwayat') }}" class="btn-ghost btn-sm"><i class="bi bi-receipt"></i> Riwayat Booking</a>
                <div class="relative" data-dropdown>
                    <button type="button" data-dropdown-toggle class="btn-outline btn-sm"><i class="bi bi-person-circle"></i> {{ auth()->user()->nama_depan }} <i class="bi bi-chevron-down text-[10px]"></i></button>
                    <div data-dropdown-menu class="absolute right-0 mt-2 hidden w-56 rounded-xl border border-gray-100 bg-white p-2 shadow-xl">
                        <p class="truncate px-3 py-1.5 text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        @if (auth()->user()->isAdmin())
                            <p class="px-3 py-1 text-xs font-semibold text-brand-700"><i class="bi bi-shield-check"></i> Admin</p>
                        @endif
                        <hr class="my-1 border-gray-100">
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('booking.riwayat') }}" class="btn-ghost btn-sm"><i class="bi bi-receipt"></i> Riwayat Booking</a>
                <a href="{{ route('login') }}" class="btn-outline btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-green btn-sm">Daftar</a>
            @endauth
        </div>

        <button type="button" id="navToggle" class="rounded-lg p-2 text-2xl text-gray-700 lg:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileMenu">
            <i class="bi bi-list"></i>
        </button>
    </nav>

    <div id="mobileMenu" class="hidden border-t border-gray-100 bg-white px-4 pb-4 pt-2 lg:hidden">
        <ul class="space-y-1">
            @foreach ($menu as [$label, $rute, $pola])
                <li><a href="{{ route($rute) }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs($pola) ? 'bg-brand-50 text-brand-700' : 'text-gray-700' }}">{{ $label }}</a></li>
            @endforeach
            @auth
                @if (auth()->user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-amber-600">Dashboard Admin</a></li>
                @endif
            @endauth
            <li><a href="{{ route('booking.riwayat') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700">Riwayat Booking</a></li>
        </ul>
        <div class="mt-3 flex gap-2 border-t border-gray-100 pt-3">
            @auth
                <form method="POST" action="{{ route('logout') }}" class="w-full">@csrf
                    <button class="btn-outline w-full text-red-600">Keluar ({{ auth()->user()->nama_depan }})</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-outline flex-1">Masuk</a>
                <a href="{{ route('register') }}" class="btn-green flex-1">Daftar</a>
            @endauth
        </div>
    </div>
</header>
<div class="h-16"></div>
