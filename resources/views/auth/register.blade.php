@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<section class="grid min-h-[calc(100svh-4rem)] lg:grid-cols-2">
    @include('auth._side')
    <div class="flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <h1 class="text-3xl font-bold">Buat Akun</h1>
            <p class="mt-2 text-gray-500">Gratis, dan hanya butuh satu menit.</p>

            <form method="POST" action="{{ route('register.proses') }}" class="mt-8 space-y-4" novalidate>
                @csrf
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        <ul class="list-disc space-y-0.5 pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <div>
                    <label for="nama" class="label">Nama Lengkap</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" class="input" required autocomplete="name">
                </div>
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autocomplete="email">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="no_hp" class="label">No. Telepon</label>
                        <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" class="input" placeholder="08xxxxxxxxxx" inputmode="numeric" required>
                    </div>
                    <div>
                        <label for="provinsi" class="label">Provinsi Asal</label>
                        <select id="provinsi" name="provinsi" class="input" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($provinsi as $p)<option value="{{ $p }}" @selected(old('provinsi') === $p)>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label">Password</label>
                        <input id="password" type="password" name="password" class="input" minlength="6" required autocomplete="new-password">
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Konfirmasi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password">
                    </div>
                </div>
                <label class="flex items-start gap-2 text-sm text-gray-600"><input type="checkbox" name="setuju" value="1" class="mt-0.5 rounded border-gray-300 text-brand-600 focus:ring-brand-600" @checked(old('setuju'))> Saya menyetujui syarat dan ketentuan NusantaraWild.</label>
                <button class="btn-green w-full py-3">Daftar</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">Masuk</a></p>
        </div>
    </div>
</section>
@endsection
