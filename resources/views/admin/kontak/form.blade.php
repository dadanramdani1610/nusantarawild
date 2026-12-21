@extends('layouts.admin')
@php $edit = $item->exists; @endphp
@section('title', $edit ? 'Edit Pesan' : 'Tambah Pesan')
@section('heading', $edit ? 'Edit Pesan' : 'Tambah Pesan')

@section('content')
<form method="POST" class="card max-w-2xl p-6 sm:p-8" action="{{ $edit ? route('admin.kontak.update', $item) : route('admin.kontak.store') }}">
    @csrf @if ($edit) @method('PUT') @endif
    <x-form-errors />
    <div class="grid gap-5 sm:grid-cols-2">
        <div><label class="label" for="nama">Nama</label><input id="nama" name="nama" value="{{ old('nama', $item->nama) }}" class="input" required></div>
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" class="input" required></div>
        <div><label class="label" for="no_hp">No. HP</label><input id="no_hp" name="no_hp" value="{{ old('no_hp', $item->no_hp) }}" class="input"></div>
        <div>
            <label class="label" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="input" required>
                @foreach (\App\Models\Kontak::KATEGORI as $k)<option @selected(old('kategori', $item->kategori) === $k)>{{ $k }}</option>@endforeach
            </select>
        </div>
        <div class="sm:col-span-2"><label class="label" for="subjek">Subjek</label><input id="subjek" name="subjek" value="{{ old('subjek', $item->subjek) }}" class="input" required></div>
        <div class="sm:col-span-2"><label class="label" for="pesan">Pesan</label><textarea id="pesan" name="pesan" rows="6" class="input" required>{{ old('pesan', $item->pesan) }}</textarea></div>
    </div>
    <div class="mt-7 flex gap-3">
        <button class="btn-green"><i class="bi bi-check-lg"></i> Simpan</button>
        <a href="{{ route('admin.kontak.index') }}" class="btn-ghost border border-gray-200">Batal</a>
    </div>
</form>
@endsection
