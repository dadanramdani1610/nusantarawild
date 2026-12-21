@extends('layouts.app')
@section('title', 'Kontak Kami')

@section('content')
<x-page-header title="Hubungi Kami" sub="Kami siap membantu perjalanan wisata Anda" />

<section class="section">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_1.4fr] lg:px-8">
        <div class="space-y-4">
            <h2 class="section-title">Informasi Kontak</h2>
            @foreach ([
                ['bi-geo-alt-fill', 'Alamat', 'Jl. Wisata Alam No.1, Jl. Radin Inten II, Pondok Kelapa, Jakarta Timur 13450'],
                ['bi-telephone-fill', 'Telepon', '+62 822 4665 9712'],
                ['bi-envelope-fill', 'Email', 'dadanramdani@gmail.com'],
                ['bi-clock-fill', 'Jam Operasi', 'Senin - Jumat: 08.00 - 17.00 WIB'],
            ] as [$ikon, $label, $nilai])
                <div class="card flex items-start gap-4 p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-lg text-brand-700"><i class="bi {{ $ikon }}"></i></span>
                    <div><p class="text-xs uppercase tracking-wider text-gray-400">{{ $label }}</p><p class="font-semibold">{{ $nilai }}</p></div>
                </div>
            @endforeach
        </div>

        <form action="{{ route('kontak.kirim') }}" method="POST" class="card space-y-5 p-6 sm:p-8" novalidate>
            @csrf
            <h2 class="text-xl font-bold">Kirim Pesan</h2>
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="nama" class="label">Nama</label><input id="nama" name="nama" value="{{ old('nama', auth()->user()->nama ?? '') }}" class="input" required></div>
                <div><label for="email" class="label">Email</label><input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="input" required></div>
                <div><label for="no_hp" class="label">No. HP</label><input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp ?? '') }}" class="input" required></div>
                <div>
                    <label for="kategori" class="label">Kategori</label>
                    <select id="kategori" name="kategori" class="input" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach (\App\Models\Kontak::KATEGORI as $k)<option @selected(old('kategori') === $k)>{{ $k }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div><label for="subjek" class="label">Subjek</label><input id="subjek" name="subjek" value="{{ old('subjek') }}" class="input" required></div>
            <div>
                <label for="pesan" class="label">Pesan <span class="font-normal text-gray-400">(min. 20 karakter)</span></label>
                <textarea id="pesan" name="pesan" rows="5" class="input" required minlength="20">{{ old('pesan') }}</textarea>
            </div>
            <button class="btn-green px-8"><i class="bi bi-send"></i> Kirim Pesan</button>
        </form>
    </div>
</section>
@endsection
