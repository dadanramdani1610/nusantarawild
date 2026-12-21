@extends('layouts.admin')
@php $edit = $item->exists; @endphp
@section('title', $edit ? 'Edit Destinasi' : 'Tambah Destinasi')
@section('heading', $edit ? 'Edit Destinasi' : 'Tambah Destinasi')

@section('content')
<form method="POST" enctype="multipart/form-data" class="card max-w-3xl p-6 sm:p-8"
      action="{{ $edit ? route('admin.destinasi.update', $item) : route('admin.destinasi.store') }}">
    @csrf @if ($edit) @method('PUT') @endif
    <x-form-errors />

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2"><label class="label" for="nama">Nama Destinasi</label><input id="nama" name="nama" value="{{ old('nama', $item->nama) }}" class="input" required></div>
        <div><label class="label" for="lokasi">Lokasi</label><input id="lokasi" name="lokasi" value="{{ old('lokasi', $item->lokasi) }}" class="input" required></div>
        <div>
            <label class="label" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="input" required>
                <option value="">-- Pilih --</option>
                @foreach (\App\Models\Destinasi::KATEGORI as $k)<option @selected(old('kategori', $item->kategori) === $k)>{{ $k }}</option>@endforeach
            </select>
        </div>
        <div><label class="label" for="harga">Harga / orang (Rp)</label><input id="harga" type="number" min="0" step="1000" name="harga" value="{{ old('harga', $item->harga) }}" class="input" required></div>
        <div><label class="label" for="rating">Rating (0 - 5)</label><input id="rating" type="number" min="0" max="5" step="0.1" name="rating" value="{{ old('rating', $item->rating ?? 4.5) }}" class="input" required></div>
        <div class="sm:col-span-2"><label class="label" for="terbaik_dikunjungi">Waktu Terbaik Dikunjungi</label><input id="terbaik_dikunjungi" name="terbaik_dikunjungi" value="{{ old('terbaik_dikunjungi', $item->terbaik_dikunjungi) }}" class="input" placeholder="mis. April - Oktober"></div>
        <div class="sm:col-span-2"><label class="label" for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="5" class="input" required>{{ old('deskripsi', $item->deskripsi) }}</textarea></div>
        <div class="sm:col-span-2">
            <label class="label" for="foto">Foto {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" data-preview="#fotoPreview"
                   class="block w-full text-sm file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
            <p class="mt-1 text-xs text-gray-400">JPG / PNG / WebP, maksimal 4 MB.</p>
            <img id="fotoPreview" src="{{ $edit ? $item->foto_url : '' }}" alt="Pratinjau" class="mt-3 h-40 rounded-xl object-cover {{ $edit ? '' : 'hidden' }}">
        </div>
    </div>

    <div class="mt-7 flex gap-3">
        <button class="btn-green"><i class="bi bi-check-lg"></i> Simpan</button>
        <a href="{{ route('admin.destinasi.index') }}" class="btn-ghost border border-gray-200">Batal</a>
    </div>
</form>
@endsection
