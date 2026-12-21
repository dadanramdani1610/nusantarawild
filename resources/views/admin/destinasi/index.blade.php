@extends('layouts.admin')
@section('title', 'Destinasi')
@section('heading', 'Kelola Destinasi')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / lokasi..." class="input w-64">
        <select name="kategori" class="input w-44" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Destinasi::KATEGORI as $k)<option @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach
        </select>
    </form>
    <a href="{{ route('admin.destinasi.create') }}" class="btn-green"><i class="bi bi-plus-lg"></i> Tambah Destinasi</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-admin w-full">
            <thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Rating</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($items as $d)
                <tr>
                    <td><img src="{{ $d->foto_url }}" alt="" class="h-12 w-16 rounded-lg object-cover"></td>
                    <td><p class="font-semibold text-gray-900">{{ $d->nama }}</p><p class="text-xs text-gray-500">{{ $d->lokasi }}</p></td>
                    <td><span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">{{ $d->kategori }}</span></td>
                    <td>{{ $d->harga_rp }}</td>
                    <td><i class="bi bi-star-fill text-amber-400"></i> {{ number_format($d->rating, 1) }}</td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('destinasi.show', $d) }}" target="_blank" class="btn-sm inline-flex rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-200"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.destinasi.edit', $d) }}" class="btn-sm inline-flex rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100"><i class="bi bi-pencil"></i> Edit</a>
                        <x-hapus :action="route('admin.destinasi.destroy', $d)" :pesan="'Hapus destinasi ' . $d->nama . '?'" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-10 text-center text-gray-400">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $items->links('pagination.nw') }}</div>
@endsection
