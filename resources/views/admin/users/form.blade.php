@extends('layouts.admin')
@php $edit = $item->exists; @endphp
@section('title', $edit ? 'Edit User' : 'Tambah User')
@section('heading', $edit ? 'Edit User' : 'Tambah User')

@section('content')
<form method="POST" class="card max-w-2xl p-6 sm:p-8" action="{{ $edit ? route('admin.users.update', $item) : route('admin.users.store') }}">
    @csrf @if ($edit) @method('PUT') @endif
    <x-form-errors />
    <div class="grid gap-5 sm:grid-cols-2">
        <div><label class="label" for="nama">Nama</label><input id="nama" name="nama" value="{{ old('nama', $item->nama) }}" class="input" required></div>
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" class="input" required></div>
        <div><label class="label" for="no_hp">No. HP</label><input id="no_hp" name="no_hp" value="{{ old('no_hp', $item->no_hp) }}" class="input"></div>
        <div>
            <label class="label" for="provinsi">Provinsi</label>
            <select id="provinsi" name="provinsi" class="input">
                <option value="">-- Pilih --</option>
                @foreach ($provinsi as $p)<option @selected(old('provinsi', $item->provinsi) === $p)>{{ $p }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="label" for="password">Password {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input id="password" type="password" name="password" class="input" minlength="6" autocomplete="new-password" {{ $edit ? '' : 'required' }}>
        </div>
        <div>
            <label class="label" for="role">Role</label>
            <select id="role" name="role" class="input" required @disabled($edit && $item->id === auth()->id())>
                @foreach (['user', 'admin'] as $r)<option value="{{ $r }}" @selected(old('role', $item->role) === $r)>{{ ucfirst($r) }}</option>@endforeach
            </select>
            @if ($edit && $item->id === auth()->id())<input type="hidden" name="role" value="admin"><p class="mt-1 text-xs text-gray-400">Role akun sendiri tidak bisa diubah.</p>@endif
        </div>
    </div>
    <div class="mt-7 flex gap-3">
        <button class="btn-green"><i class="bi bi-check-lg"></i> Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="btn-ghost border border-gray-200">Batal</a>
    </div>
</form>
@endsection
