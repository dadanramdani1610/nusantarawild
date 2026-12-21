@extends('layouts.admin')
@php $edit = $item->exists; @endphp
@section('title', $edit ? 'Edit Staf' : 'Tambah Staf')
@section('heading', $edit ? 'Edit Staf' : 'Tambah Staf')

@section('content')
<form method="POST" enctype="multipart/form-data" class="card max-w-2xl p-6 sm:p-8" action="{{ $edit ? route('admin.staf.update', $item) : route('admin.staf.store') }}">
    @csrf @if ($edit) @method('PUT') @endif
    <x-form-errors />
    <div class="grid gap-5 sm:grid-cols-2">
        <div><label class="label" for="nama_staf">Nama</label><input id="nama_staf" name="nama_staf" value="{{ old('nama_staf', $item->nama_staf) }}" class="input" required></div>
        <div><label class="label" for="jabatan">Jabatan</label><input id="jabatan" name="jabatan" value="{{ old('jabatan', $item->jabatan) }}" class="input" required></div>
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" class="input"></div>
        <div><label class="label" for="no_hp">No. HP</label><input id="no_hp" name="no_hp" value="{{ old('no_hp', $item->no_hp) }}" class="input"></div>
        <div class="sm:col-span-2"><label class="label" for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="3" class="input">{{ old('deskripsi', $item->deskripsi) }}</textarea></div>
        <div class="sm:col-span-2">
            <label class="label" for="foto">Foto {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" data-preview="#fotoPreview"
                   class="block w-full text-sm file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
            <img id="fotoPreview" src="{{ $item->foto_url ?? '' }}" alt="Pratinjau" class="mt-3 h-28 w-28 rounded-full object-cover {{ $item->foto_url ? '' : 'hidden' }}">
        </div>
    </div>
    <div class="mt-7 flex gap-3">
        <button class="btn-green"><i class="bi bi-check-lg"></i> Simpan</button>
        <a href="{{ route('admin.staf.index') }}" class="btn-ghost border border-gray-200">Batal</a>
    </div>
</form>
@endsection
