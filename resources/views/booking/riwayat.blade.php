@extends('layouts.app')
@section('title', 'Riwayat Booking')

@section('content')
<x-page-header title="Riwayat Booking" sub="Lihat status seluruh booking Anda" />

<section class="mx-auto max-w-5xl px-4 py-12 sm:px-6">
    @forelse ($bookings as $b)
        <article class="card reveal mb-5 flex flex-col gap-5 p-5 sm:flex-row">
            <img src="{{ $b->destinasi->foto_url }}" alt="{{ $b->destinasi->nama }}" class="h-40 w-full rounded-xl object-cover sm:h-auto sm:w-48">
            <div class="flex-1">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="font-mono text-xs tracking-wider text-gray-400">{{ $b->kode_booking }}</p>
                        <h2 class="text-xl font-bold">{{ $b->destinasi->nama }}</h2>
                    </div>
                    <x-status-badge :status="$b->status" />
                </div>
                <dl class="mt-3 grid gap-x-6 gap-y-1 text-sm text-gray-600 sm:grid-cols-2">
                    <div><i class="bi bi-calendar-event mr-1.5 text-brand-600"></i>{{ \App\Support\Fmt::tanggal($b->tanggal_kunjungan) }}</div>
                    <div><i class="bi bi-people mr-1.5 text-brand-600"></i>{{ $b->jumlah_orang }} orang</div>
                    <div><i class="bi bi-credit-card mr-1.5 text-brand-600"></i>{{ $b->metode_pembayaran }}</div>
                    <div><i class="bi bi-cash-coin mr-1.5 text-brand-600"></i><strong class="text-gray-900">{{ $b->total_rp }}</strong></div>
                </dl>
                <div class="mt-4">
                    <a href="{{ route('booking.tiket', $b) }}" target="_blank" class="btn-outline btn-sm"><i class="bi bi-printer"></i> Cetak Tiket</a>
                </div>
            </div>
        </article>
    @empty
        <div class="py-20 text-center">
            <i class="bi bi-receipt text-6xl text-gray-300"></i>
            <h2 class="mt-4 text-xl text-gray-500">Belum ada booking</h2>
            <a href="{{ route('destinasi.index') }}" class="btn-green mt-5">Jelajahi Destinasi</a>
        </div>
    @endforelse
</section>
@endsection
