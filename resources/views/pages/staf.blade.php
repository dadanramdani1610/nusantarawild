@extends('layouts.app')
@section('title', 'Staf Kami')

@section('content')
<x-page-header title="Tim Kami" sub="Orang-orang yang menjaga petualangan Anda tetap menyenangkan" />
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    @if ($staf->isEmpty())
        <p class="py-16 text-center text-gray-500">Data staf belum tersedia.</p>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($staf as $s) @include('pages._staf-card', ['s' => $s]) @endforeach
        </div>
    @endif
</section>
@endsection
