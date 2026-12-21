@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<section class="grid min-h-[calc(100svh-4rem)] lg:grid-cols-2">
    @include('auth._side')
    <div class="flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <h1 class="text-3xl font-bold">Selamat Datang Kembali</h1>
            <p class="mt-2 text-gray-500">Masuk untuk memesan dan melihat riwayat booking Anda.</p>

            <form method="POST" action="{{ route('login.proses') }}" class="mt-8 space-y-5" novalidate>
                @csrf
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700"><i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}</div>
                @endif
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" placeholder="nama@email.com" autocomplete="email" required autofocus>
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" class="input pr-12" autocomplete="current-password" required>
                        <button type="button" data-toggle-password="#password" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600"><input type="checkbox" name="ingat_saya" value="1" class="rounded border-gray-300 text-brand-600 focus:ring-brand-600"> Ingat saya</label>
                <button class="btn-green w-full py-3">Masuk</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:underline">Daftar gratis</a></p>
        </div>
    </div>
</section>
@endsection
