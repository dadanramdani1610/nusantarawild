@extends('layouts.admin')
@section('title', 'Staf')
@section('heading', 'Kelola Staf')

@section('content')
<div class="mb-5 flex justify-end"><a href="{{ route('admin.staf.create') }}" class="btn-green"><i class="bi bi-plus-lg"></i> Tambah Staf</a></div>
<div class="card overflow-hidden"><div class="overflow-x-auto">
    <table class="table-admin w-full">
        <thead><tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Kontak</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $s)
            <tr>
                <td>
                    @if ($s->foto_url)<img src="{{ $s->foto_url }}" alt="" class="h-11 w-11 rounded-full object-cover">
                    @else<span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-100 font-bold text-brand-700">{{ $s->inisial }}</span>@endif
                </td>
                <td class="font-semibold text-gray-900">{{ $s->nama_staf }}</td>
                <td>{{ $s->jabatan }}</td>
                <td class="text-xs text-gray-500">{{ $s->email ?: '-' }}<br>{{ $s->no_hp ?: '' }}</td>
                <td class="whitespace-nowrap text-right">
                    <a href="{{ route('admin.staf.edit', $s) }}" class="btn-sm inline-flex rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100"><i class="bi bi-pencil"></i> Edit</a>
                    <x-hapus :action="route('admin.staf.destroy', $s)" :pesan="'Hapus staf ' . $s->nama_staf . '?'" />
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-10 text-center text-gray-400">Belum ada staf.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
