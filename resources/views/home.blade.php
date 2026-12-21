@extends('layouts.app')
@section('title', 'NusantaraWild')

@section('content')
{{-- HERO --}}
<section class="relative isolate flex min-h-[calc(100svh-4rem)] items-center overflow-hidden text-white">
    <img src="{{ asset('images/site/hero.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-black/65 via-black/35 to-brand-900/60"></div>
    <div class="mx-auto w-full max-w-4xl px-4 py-20 text-center">
        <span id="greetingBadge" data-greeting data-user="{{ auth()->check() ? auth()->user()->nama : 'Wisatawan' }}"
              class="inline-block rounded-full border border-white/30 bg-white/15 px-4 py-1.5 text-sm backdrop-blur">
            Halo, {{ auth()->check() ? auth()->user()->nama : 'Wisatawan' }}!
        </span>
        <h1 class="animate-fade-up mt-6 text-4xl font-black leading-tight sm:text-6xl">Jelajahi Keajaiban Alam Indonesia</h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-white/85">Dari Sabang sampai Merauke, destinasi menakjubkan menanti Anda.</p>

        <form action="{{ route('destinasi.index') }}" method="GET" class="mx-auto mt-8 flex max-w-xl flex-col gap-2 sm:flex-row">
            <label for="cariHero" class="sr-only">Cari destinasi</label>
            <input id="cariHero" type="text" name="cari" placeholder="Cari destinasi wisata..."
                   class="w-full flex-1 rounded-xl border-0 bg-white px-5 py-3.5 text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-4 focus:ring-brand-500/40">
            <button class="btn-green px-7 py-3.5"><i class="bi bi-search"></i> Cari</button>
        </form>

        <dl class="mx-auto mt-12 grid max-w-md grid-cols-3 divide-x divide-white/25">
            <div class="px-3"><dd class="font-display text-3xl font-bold">{{ $totalDestinasi }}</dd><dt class="text-xs uppercase tracking-wider text-white/70">Destinasi</dt></div>
            <div class="px-3"><dd class="font-display text-3xl font-bold">34</dd><dt class="text-xs uppercase tracking-wider text-white/70">Provinsi</dt></div>
            <div class="px-3"><dd class="font-display text-3xl font-bold">{{ $totalPengguna }}</dd><dt class="text-xs uppercase tracking-wider text-white/70">Pengguna</dt></div>
        </dl>
    </div>
</section>

{{-- KATEGORI --}}
<section class="section bg-gray-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="section-badge">Kategori</span>
            <h2 class="section-title mt-3">Jelajahi Berdasarkan Tipe</h2>
        </div>
        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($kategori as [$nama, $ikon, $warna])
                <a href="{{ route('destinasi.index', ['kategori' => $nama]) }}"
                   class="reveal group rounded-2xl border border-gray-100 bg-white p-6 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-2xl" style="background: {{ $warna }}20; color: {{ $warna }}"><i class="bi {{ $ikon }}"></i></span>
                    <p class="mt-3 text-sm font-semibold text-gray-800">{{ $nama }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- UNGGULAN --}}
<section class="section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="section-badge">Populer</span>
                <h2 class="section-title mt-3">Destinasi Unggulan</h2>
            </div>
            <a href="{{ route('destinasi.index') }}" class="btn-outline">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($unggulan as $dest)
                <x-dest-card :dest="$dest" mode="home" />
            @empty
                <p class="col-span-full text-center text-gray-500">Belum ada destinasi.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section class="section bg-gradient-to-br from-forest to-brand-900 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider">Keunggulan</span>
            <h2 class="mt-3 font-display text-3xl font-bold sm:text-4xl">Kenapa NusantaraWild?</h2>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['bi-shield-check', 'Terpercaya', 'Informasi destinasi akurat & terverifikasi dari sumber terpercaya'],
                ['bi-map', 'Lengkap', 'Destinasi wisata dari Sabang sampai Merauke'],
                ['bi-headset', 'Dukungan 24/7', 'Tim kami siap membantu perjalanan wisata Anda kapan saja'],
                ['bi-heart', 'Ramah Lingkungan', 'Mendukung ekowisata dan pelestarian alam Indonesia'],
            ] as [$ikon, $judul, $isi])
                <div class="reveal rounded-2xl border border-white/10 bg-white/5 p-6 text-center backdrop-blur">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand-600 text-2xl"><i class="bi {{ $ikon }}"></i></span>
                    <h3 class="mt-4 font-display text-lg font-bold">{{ $judul }}</h3>
                    <p class="mt-2 text-sm text-white/70">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="bg-gradient-to-br from-brand-600 to-brand-800 py-20 text-center text-white">
    <div class="mx-auto max-w-2xl px-4">
        <h2 class="font-display text-3xl font-bold sm:text-4xl">Siap Memulai Petualangan?</h2>
        <p class="mt-3 text-white/85">Pilih destinasi favorit Anda dan pesan tiketnya hanya dalam beberapa langkah.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @guest
                <a href="{{ route('register') }}" class="btn bg-white text-brand-800 hover:bg-brand-50">Daftar Gratis</a>
                <a href="{{ route('login') }}" class="btn border border-white/60 text-white hover:bg-white/10">Masuk</a>
            @else
                <a href="{{ route('destinasi.index') }}" class="btn bg-white text-brand-800 hover:bg-brand-50">Jelajahi Destinasi</a>
                <a href="{{ route('booking.riwayat') }}" class="btn border border-white/60 text-white hover:bg-white/10">Riwayat Booking</a>
            @endguest
        </div>
    </div>
</section>

{{-- COOKIE CONSENT + hitung kunjungan (dikelola public/js/app.js) --}}
@push('modals')
<div id="cookieConsent" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/55 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="cookieTitle">
    <div class="w-full max-w-md animate-fade-up rounded-3xl bg-white p-7 text-center shadow-2xl">
        <i class="bi bi-shield-fill-check text-5xl text-brand-600"></i>
        <h2 id="cookieTitle" class="mt-3 font-display text-xl font-bold">Persetujuan Cookie</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-600">Kami menggunakan cookie untuk meningkatkan pengalaman Anda di website ini. Dengan mengklik "Terima", Anda menyetujui kebijakan penggunaan cookie kami.</p>
        <p id="visitBadge" class="mx-auto mt-4 inline-block rounded-full border border-brand-600/25 bg-brand-50 px-4 py-1.5 text-sm text-brand-800"></p>
        <div class="mt-6 flex justify-center gap-3">
            <button type="button" data-cookie="accepted" class="btn-green px-6"><i class="bi bi-check2-circle"></i> Terima</button>
            <button type="button" data-cookie="declined" class="btn border border-red-300 px-6 text-red-600 hover:bg-red-50"><i class="bi bi-x-circle"></i> Tolak</button>
        </div>
    </div>
</div>
@endpush
@endsection
