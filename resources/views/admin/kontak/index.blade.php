@extends('layouts.admin')
@section('title', 'Pesan Masuk')
@section('heading', 'Pesan Masuk')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <input type="search" data-table-filter="#tabelKontak" placeholder="Filter di halaman ini..." class="input w-64">
    <a href="{{ route('admin.kontak.create') }}" class="btn-green"><i class="bi bi-plus-lg"></i> Tambah Pesan</a>
</div>
<div class="card overflow-hidden"><div class="overflow-x-auto">
    <table class="table-admin w-full" id="tabelKontak">
        <thead><tr><th>Tanggal</th><th>Pengirim</th><th>Kategori</th><th>Subjek & Pesan</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $k)
            <tr>
                <td class="whitespace-nowrap text-xs text-gray-500">{{ $k->tanggal?->format('d/m/Y H:i') }}</td>
                <td><p class="font-semibold text-gray-900">{{ $k->nama }}</p><p class="text-xs text-gray-500">{{ $k->email }}<br>{{ $k->no_hp }}</p></td>
                <td><span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">{{ $k->kategori }}</span></td>
                <td class="max-w-md"><p class="font-semibold text-gray-900">{{ $k->subjek }}</p><p class="line-clamp-2 text-gray-500">{{ $k->pesan }}</p></td>
                <td class="whitespace-nowrap text-right">
                    <a href="{{ route('admin.kontak.edit', $k) }}" class="btn-sm inline-flex rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100"><i class="bi bi-pencil"></i> Edit</a>
                    <x-hapus :action="route('admin.kontak.destroy', $k)" :pesan="'Hapus pesan dari ' . $k->nama . '?'" />
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-10 text-center text-gray-400">Belum ada pesan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-5">{{ $items->links('pagination.nw') }}</div>
@endsection
