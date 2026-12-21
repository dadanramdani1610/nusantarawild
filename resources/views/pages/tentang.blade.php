@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<x-page-header title="Tentang Kami" sub="Mengenal NusantaraWild lebih dekat" image="images/destinasi/lembah-harau.jpg" />

<div class="bg-brand-600 py-3 text-center text-sm text-white">
    <i class="bi bi-heart-fill mr-1"></i>
    @auth Halo, {{ auth()->user()->nama }}! Terima kasih telah menjadi bagian dari komunitas kami.
    @else Bergabunglah dengan komunitas kami dan mulai petualangan Anda!
        <a href="{{ route('register') }}" class="ml-2 rounded-lg bg-white px-3 py-1 text-xs font-semibold text-brand-700">Daftar Sekarang</a>
    @endauth
</div>

<section class="section">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div>
            <span class="section-badge">Siapa Kami</span>
            <h2 class="section-title mt-3">Platform Wisata Alam Terpercaya Indonesia</h2>
            <p class="mt-4 leading-relaxed text-gray-600"><strong>NusantaraWild</strong> adalah platform digital yang didedikasikan untuk memperkenalkan dan mempromosikan keindahan wisata alam Indonesia. Didirikan sejak tahun {{ $tahunBerdiri }}, kami telah {{ $usia }} tahun melayani wisatawan dari seluruh penjuru negeri.</p>
            <p class="mt-3 leading-relaxed text-gray-600">Dengan tim yang berdedikasi, kami berkomitmen memberikan informasi yang akurat, lengkap, dan terbaru tentang destinasi wisata alam di 34 provinsi Indonesia.</p>
            <div class="mt-6 flex gap-3">
                <a href="{{ route('destinasi.index') }}" class="btn-green"><i class="bi bi-compass"></i> Jelajahi Destinasi</a>
                <a href="{{ route('kontak') }}" class="btn-outline"><i class="bi bi-envelope"></i> Hubungi Kami</a>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <img src="{{ asset('images/destinasi/bromo.jpg') }}" alt="Gunung Bromo" class="col-span-2 h-56 w-full rounded-2xl object-cover shadow-md" loading="lazy">
            <img src="{{ asset('images/destinasi/lembah-harau.jpg') }}" alt="Lembah Harau" class="h-40 w-full rounded-2xl object-cover shadow-md" loading="lazy">
            <img src="{{ asset('images/destinasi/raja-ampat.jpg') }}" alt="Raja Ampat" class="h-40 w-full rounded-2xl object-cover shadow-md" loading="lazy">
        </div>
    </div>
</section>

<section class="bg-gradient-to-br from-brand-700 to-brand-900 py-14 text-white">
    <dl class="mx-auto grid max-w-5xl grid-cols-2 gap-8 px-4 text-center md:grid-cols-4">
        @foreach ([[$totalDestinasi, 'Destinasi Terdaftar'], [$totalPengguna, 'Pengguna Terdaftar'], ['34', 'Provinsi Tercakup'], [$usia . ' th', 'Tahun Berpengalaman']] as [$angka, $label])
            <div><dd class="font-display text-4xl font-black">{{ $angka }}</dd><dt class="mt-1 text-sm text-white/75">{{ $label }}</dt></div>
        @endforeach
    </dl>
</section>

<section class="section">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div>
            <span class="section-badge">Visi & Misi</span>
            <h2 class="section-title mt-3">Visi & Misi</h2>
            <div class="mt-5 rounded-2xl bg-brand-50 p-6">
                <h3 class="font-sans text-base font-bold"><i class="bi bi-eye-fill mr-2 text-brand-600"></i>Visi</h3>
                <p class="mt-2 text-gray-600">Menjadi platform wisata alam nomor satu di Indonesia yang menginspirasi masyarakat untuk mencintai dan melestarikan alam Nusantara.</p>
            </div>
        </div>
        <div>
            <h2 class="section-title">Yang Kami Perjuangkan</h2>
            <ol class="mt-5 space-y-4">
                @foreach ($misi as $i => $m)
                    <li class="flex gap-4"><span class="font-display text-3xl font-black leading-none text-brand-100">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><p class="text-gray-700">{{ $m }}</p></li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

@if ($tim->isNotEmpty())
<section class="section bg-gray-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="section-title text-center">Orang-Orang di Balik NusantaraWild</h2>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($tim as $s) @include('pages._staf-card', ['s' => $s]) @endforeach
        </div>
    </div>
</section>
@endif
@endsection
