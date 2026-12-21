@extends('layouts.app')
@section('title', 'Pesan Wisata')

@section('content')
<x-page-header title="Pemesanan Wisata" sub="Lengkapi data di bawah untuk memesan tiket wisata" />

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-[1fr_22rem]">
        <form action="{{ route('booking.store') }}" method="POST" id="formBooking" class="card p-6 sm:p-8" novalidate>
            @csrf
            <h2 class="flex items-center gap-2 text-xl font-bold"><i class="bi bi-calendar-check text-brand-600"></i> Isi Data Pemesanan</h2>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="id_destinasi" class="label">Destinasi <span class="text-red-500">*</span></label>
                    <select id="id_destinasi" name="id_destinasi" class="input" required>
                        <option value="">-- Pilih destinasi --</option>
                        @foreach ($semuaDestinasi as $d)
                            <option value="{{ $d->id }}" @selected(old('id_destinasi', $dest?->id) == $d->id)>{{ $d->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="nama_pemesan" class="label">Nama Pemesan <span class="text-red-500">*</span></label>
                    <input id="nama_pemesan" type="text" name="nama_pemesan" class="input" placeholder="Nama lengkap" value="{{ old('nama_pemesan', auth()->user()->nama ?? '') }}" required>
                </div>
                <div>
                    <label for="email" class="label">Email <span class="text-red-500">*</span></label>
                    <input id="email" type="email" name="email" class="input" placeholder="nama@email.com" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                </div>
                <div>
                    <label for="tanggal_kunjungan" class="label">Tanggal Kunjungan <span class="text-red-500">*</span></label>
                    <input id="tanggal_kunjungan" type="date" name="tanggal_kunjungan" class="input" min="{{ now()->toDateString() }}" value="{{ old('tanggal_kunjungan') }}" required>
                </div>
                <div>
                    <label for="jumlahOrang" class="label">Jumlah Orang <span class="text-red-500">*</span></label>
                    <input id="jumlahOrang" type="number" name="jumlah_orang" class="input" min="1" max="50" value="{{ old('jumlah_orang', 1) }}" required>
                </div>

                <fieldset class="sm:col-span-2">
                    <legend class="label">Metode Pembayaran <span class="text-red-500">*</span></legend>
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                        @foreach (\App\Models\Booking::METODE as $i => $m)
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="{{ $m }}" class="peer sr-only" @checked(old('metode_pembayaran', \App\Models\Booking::METODE[0]) === $m)>
                                <span class="flex items-center justify-center gap-2 rounded-xl border-2 border-gray-200 px-3 py-3 text-center text-sm font-medium text-gray-600 transition peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:text-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-600">
                                    <i class="bi bi-credit-card"></i>{{ $m }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="sm:col-span-2">
                    <label for="catatan" class="label">Catatan Khusus</label>
                    <textarea id="catatan" name="catatan" rows="3" class="input" placeholder="Misalnya: alergi makanan, kebutuhan khusus, dll.">{{ old('catatan') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn-green mt-7 w-full py-3.5 text-base"><i class="bi bi-check-circle"></i> Konfirmasi Pemesanan</button>
        </form>

        {{-- Ringkasan: diisi ulang oleh JS saat destinasi/jumlah berubah --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="card overflow-hidden" id="ringkasan">
                <img id="sumFoto" src="{{ $dest?->foto_url ?? asset('images/site/placeholder.svg') }}" alt="" class="h-44 w-full object-cover">
                <div class="space-y-3 p-5">
                    <h3 id="sumNama" class="text-xl font-bold">{{ $dest?->nama ?? 'Belum memilih destinasi' }}</h3>
                    <p class="text-sm text-gray-500"><i class="bi bi-geo-alt-fill text-red-500"></i> <span id="sumLokasi">{{ $dest?->lokasi ?? '-' }}</span></p>
                    <hr class="border-gray-100">
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Harga/orang</span><strong id="sumHarga">{{ $dest?->harga_rp ?? '-' }}</strong></div>
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Jumlah orang</span><strong id="sumJumlah">1</strong></div>
                    <hr class="border-gray-100">
                    <div class="flex items-center justify-between"><span class="font-bold">Total</span><strong id="sumTotal" class="text-xl text-brand-700">{{ $dest?->harga_rp ?? 'Rp 0' }}</strong></div>
                </div>
            </div>
        </aside>
    </div>
</section>

{{-- Data harga destinasi untuk hitung total di sisi browser (server tetap menghitung ulang) --}}
<script type="application/json" id="dataDestinasi">@json($dataHarga)</script>
@endsection
