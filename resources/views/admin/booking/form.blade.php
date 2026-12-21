@extends('layouts.admin')
@php $edit = $item->exists; @endphp
@section('title', $edit ? 'Edit Booking' : 'Tambah Booking')
@section('heading', $edit ? 'Edit Booking ' . $item->kode_booking : 'Tambah Booking')

@section('content')
<form method="POST" class="card max-w-3xl p-6 sm:p-8" action="{{ $edit ? route('admin.booking.update', $item) : route('admin.booking.store') }}">
    @csrf @if ($edit) @method('PUT') @endif
    <x-form-errors />
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label" for="id_user">User (opsional)</label>
            <select id="id_user" name="id_user" class="input">
                <option value="">— Tamu / tanpa akun —</option>
                @foreach ($users as $u)<option value="{{ $u->id }}" @selected(old('id_user', $item->id_user) == $u->id)>{{ $u->nama }} ({{ $u->email }})</option>@endforeach
            </select>
        </div>
        <div>
            <label class="label" for="id_destinasi">Destinasi</label>
            <select id="id_destinasi" name="id_destinasi" class="input" required>
                <option value="">-- Pilih --</option>
                @foreach ($destinasi as $d)<option value="{{ $d->id }}" @selected(old('id_destinasi', $item->id_destinasi) == $d->id)>{{ $d->nama }} — {{ \App\Support\Fmt::rupiah($d->harga) }}</option>@endforeach
            </select>
        </div>
        <div><label class="label" for="nama_pemesan">Nama Pemesan</label><input id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan', $item->nama_pemesan) }}" class="input" required></div>
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" class="input" required></div>
        <div><label class="label" for="tanggal_kunjungan">Tanggal Kunjungan</label><input id="tanggal_kunjungan" type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $item->tanggal_kunjungan?->toDateString()) }}" class="input" required></div>
        <div><label class="label" for="jumlah_orang">Jumlah Orang</label><input id="jumlah_orang" type="number" min="1" max="50" name="jumlah_orang" value="{{ old('jumlah_orang', $item->jumlah_orang) }}" class="input" required></div>
        <div>
            <label class="label" for="metode_pembayaran">Metode Pembayaran</label>
            <select id="metode_pembayaran" name="metode_pembayaran" class="input" required>
                @foreach (\App\Models\Booking::METODE as $m)<option @selected(old('metode_pembayaran', $item->metode_pembayaran) === $m)>{{ $m }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="label" for="status">Status</label>
            <select id="status" name="status" class="input" required>
                @foreach (\App\Models\Booking::STATUS as $s)<option @selected(old('status', $item->status) === $s)>{{ $s }}</option>@endforeach
            </select>
        </div>
        <div class="sm:col-span-2"><label class="label" for="catatan">Catatan</label><textarea id="catatan" name="catatan" rows="3" class="input">{{ old('catatan', $item->catatan) }}</textarea></div>
    </div>
    <p class="mt-4 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-800"><i class="bi bi-info-circle"></i> Total harga dihitung otomatis dari harga destinasi × jumlah orang.</p>
    <div class="mt-7 flex gap-3">
        <button class="btn-green"><i class="bi bi-check-lg"></i> Simpan</button>
        <a href="{{ route('admin.booking.index') }}" class="btn-ghost border border-gray-200">Batal</a>
    </div>
</form>
@endsection
