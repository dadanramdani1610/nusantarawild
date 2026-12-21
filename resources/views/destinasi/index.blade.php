@extends('layouts.app')
@section('title', 'Destinasi Wisata')

@section('content')
<x-page-header title="Destinasi Wisata Alam" sub="Temukan keindahan alam Indonesia yang menakjubkan" />

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <form action="{{ route('destinasi.index') }}" method="GET" class="card grid gap-4 p-5 md:grid-cols-[1fr_16rem_auto] md:items-end">
        <div>
            <label for="cari" class="label">Cari Destinasi</label>
            <div class="relative">
                <i class="bi bi-search pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-brand-600"></i>
                <input id="cari" type="text" name="cari" value="{{ $cari }}" placeholder="Nama atau lokasi..." class="input pl-11">
            </div>
        </div>
        <div>
            <label for="kategori" class="label">Kategori</label>
            <select id="kategori" name="kategori" class="input">
                <option value="">Semua Kategori</option>
                @foreach (\App\Models\Destinasi::KATEGORI as $opt)
                    <option value="{{ $opt }}" @selected($kategori === $opt)>{{ $opt }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn-green md:px-8">Filter</button>
    </form>

    @if (count($riwayat))
        <div class="mt-5 flex flex-wrap items-center gap-2 text-sm">
            <span class="text-gray-500"><i class="bi bi-clock-history"></i> Riwayat:</span>
            @foreach ($riwayat as $r)
                <a href="{{ route('destinasi.index', ['cari' => $r]) }}" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-xs text-gray-700 hover:border-brand-600 hover:text-brand-700">{{ $r }}</a>
            @endforeach
        </div>
    @endif

    @if ($cari !== '' || $kategori !== '')
        <p class="mt-6 text-gray-500">Menampilkan <strong class="text-gray-900">{{ $destinasi->total() }}</strong> destinasi
            @if ($cari !== '') untuk "<strong class="text-gray-900">{{ $cari }}</strong>" @endif
            @if ($kategori !== '') kategori <strong class="text-gray-900">{{ $kategori }}</strong> @endif
        </p>
    @endif

    @if ($destinasi->isEmpty())
        <div class="py-24 text-center">
            <i class="bi bi-search text-6xl text-gray-300"></i>
            <h2 class="mt-4 font-display text-xl text-gray-500">Destinasi tidak ditemukan</h2>
            <a href="{{ route('destinasi.index') }}" class="btn-green mt-5">Lihat Semua</a>
        </div>
    @else
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($destinasi as $dest)
                <x-dest-card :dest="$dest" mode="list" />
            @endforeach
        </div>
        <div class="mt-10">{{ $destinasi->links('pagination.nw') }}</div>
    @endif
</section>
@endsection
