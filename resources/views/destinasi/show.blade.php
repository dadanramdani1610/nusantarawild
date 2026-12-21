@extends('layouts.app')
@section('title', $dest->nama)
@section('description', \Illuminate\Support\Str::limit($dest->deskripsi, 150))

@section('content')
<x-page-header :title="$dest->nama" :sub="$dest->lokasi" />

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-[1.4fr_1fr]">
        <img src="{{ $dest->foto_url }}" alt="{{ $dest->nama }}" class="max-h-[34rem] w-full rounded-3xl object-cover shadow-lg">

        <div class="card p-7">
            @if ($dest->rating >= 4.9)
                <span class="inline-block rounded-full bg-amber-400 px-3 py-1 text-sm font-semibold text-amber-950">🏆 Destinasi Terbaik</span>
            @elseif ($dest->rating >= 4.7)
                <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">✅ Sangat Direkomendasikan</span>
            @else
                <span class="inline-block rounded-full bg-sky-100 px-3 py-1 text-sm font-semibold text-sky-800">ℹ️ Destinasi Populer</span>
            @endif

            <h2 class="mt-4 text-3xl font-bold">{{ $dest->nama }}</h2>
            <p class="mt-1 text-gray-500"><i class="bi bi-geo-alt-fill text-red-500"></i> {{ $dest->lokasi }}</p>
            <p class="mt-3 flex items-center gap-2"><x-stars :rating="$dest->rating" /><span class="font-bold">{{ number_format($dest->rating, 1) }}/5.0</span></p>
            <p class="mt-4 leading-relaxed text-gray-600">{{ $dest->deskripsi }}</p>

            <dl class="mt-6 grid grid-cols-2 gap-3">
                @foreach ([
                    ['bi-tag-fill', 'Kategori', $dest->kategori],
                    ['bi-cash-coin', 'Harga Masuk', $dest->harga_rp],
                    ['bi-clock-fill', 'Jam Buka', '07:00 - 18:00'],
                    ['bi-calendar-check', 'Terbaik Dikunjungi', $dest->terbaik_dikunjungi ?: '-'],
                ] as [$ikon, $label, $nilai])
                    <div class="flex items-start gap-3 rounded-xl bg-brand-50 p-3">
                        <i class="bi {{ $ikon }} mt-0.5 text-brand-600"></i>
                        <div><dt class="text-xs text-gray-500">{{ $label }}</dt><dd class="text-sm font-semibold">{{ $nilai }}</dd></div>
                    </div>
                @endforeach
            </dl>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('booking.create', $dest) }}" class="btn-green flex-1"><i class="bi bi-calendar-plus"></i> Pesan Sekarang</a>
                <a href="{{ route('destinasi.index') }}" class="btn-outline" aria-label="Kembali"><i class="bi bi-arrow-left"></i></a>
            </div>
        </div>
    </div>
</section>
@endsection
