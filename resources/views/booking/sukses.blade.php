@extends('layouts.app')
@section('title', 'Pemesanan Berhasil')

@section('content')
<section class="mx-auto max-w-2xl px-4 py-16 text-center">
    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-brand-100 text-5xl text-brand-600"><i class="bi bi-check-circle-fill"></i></span>
    <h1 class="mt-5 text-3xl font-bold text-brand-700">Pemesanan Berhasil!</h1>
    <p class="mt-2 text-gray-500">Terima kasih, <strong class="text-gray-900">{{ $booking->nama_pemesan }}</strong>! Simpan kode booking di bawah ini.</p>

    <div class="card mt-8 overflow-hidden text-left">
        <div class="flex items-center justify-between bg-brand-700 px-6 py-4 text-white">
            <span class="font-display text-lg font-bold"><i class="bi bi-compass mr-2"></i>NusantaraWild</span>
            <span class="rounded-lg bg-white/20 px-3 py-1 font-mono text-sm tracking-wider">{{ $booking->kode_booking }}</span>
        </div>
        <dl class="divide-y divide-gray-100 px-6 text-sm">
            @foreach ([
                ['Destinasi', $booking->destinasi->nama],
                ['Lokasi', $booking->lokasi],
                ['Tanggal', \App\Support\Fmt::tanggal($booking->tanggal_kunjungan)],
                ['Jumlah Orang', $booking->jumlah_orang . ' orang'],
                ['Metode Bayar', $booking->metode_pembayaran],
                ['Status', $booking->status],
            ] as [$k, $v])
                <div class="flex justify-between gap-4 py-3"><dt class="text-gray-500">{{ $k }}</dt><dd class="text-right font-semibold">{{ $v }}</dd></div>
            @endforeach
            @if ($booking->catatan)
                <div class="flex justify-between gap-4 py-3"><dt class="text-gray-500">Catatan</dt><dd class="text-right font-semibold">{{ $booking->catatan }}</dd></div>
            @endif
        </dl>
        <div class="flex items-center justify-between bg-brand-50 px-6 py-4">
            <span class="font-bold">Total Pembayaran</span>
            <strong class="text-2xl text-brand-700">{{ $booking->total_rp }}</strong>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        @auth<a href="{{ route('booking.tiket', $booking) }}" target="_blank" class="btn-green"><i class="bi bi-ticket-perforated"></i> Cetak E-Tiket</a>@endauth
        <a href="{{ route('destinasi.index') }}" class="btn-outline"><i class="bi bi-compass"></i> Jelajahi Lagi</a>
        <a href="{{ route('home') }}" class="btn-ghost border border-gray-200"><i class="bi bi-house"></i> Beranda</a>
    </div>
    @guest
        <p class="mt-6 text-sm text-gray-500">Ingin e-tiket & riwayat booking? <a href="{{ route('register') }}" class="font-semibold text-brand-700 underline">Daftar akun</a> lalu pesan lagi saat sudah masuk.</p>
    @endguest
</section>
@endsection
