@extends('layouts.admin')
@section('title', 'Booking')
@section('heading', 'Kelola Booking')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-2">
        @foreach (['' => 'Semua'] + array_combine(\App\Models\Booking::STATUS, \App\Models\Booking::STATUS) as $val => $label)
            <a href="{{ route('admin.booking.index', array_filter(['status' => $val, 'cari' => request('cari')])) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-medium {{ $status === (string) $val ? 'border-brand-600 bg-brand-600 text-white' : 'border-gray-200 bg-white text-gray-600 hover:border-brand-600' }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="flex flex-wrap gap-2">
        <form method="GET" class="flex gap-2">
            @if ($status !== '')<input type="hidden" name="status" value="{{ $status }}">@endif
            <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Kode / nama / email..." class="input w-56">
        </form>
        <a href="{{ route('admin.booking.export', array_filter(['status' => $status, 'cari' => request('cari')])) }}" class="btn-outline"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
        <a href="{{ route('admin.booking.create') }}" class="btn-green"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-admin w-full">
            <thead><tr><th>Kode</th><th>Pemesan</th><th>Destinasi</th><th>Kunjungan</th><th>Orang</th><th>Total</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($items as $b)
                <tr>
                    <td class="font-mono text-xs">{{ $b->kode_booking }}</td>
                    <td><p class="font-semibold text-gray-900">{{ $b->nama_pemesan }}</p><p class="text-xs text-gray-500">{{ $b->email }}</p></td>
                    <td>{{ $b->destinasi->nama }}</td>
                    <td class="whitespace-nowrap">{{ $b->tanggal_kunjungan->format('d/m/Y') }}</td>
                    <td>{{ $b->jumlah_orang }}</td>
                    <td class="whitespace-nowrap">{{ $b->total_rp }}</td>
                    <td><x-status-badge :status="$b->status" /></td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('admin.booking.edit', $b) }}" class="btn-sm inline-flex rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100"><i class="bi bi-pencil"></i> Edit</a>
                        <x-hapus :action="route('admin.booking.destroy', $b)" :pesan="'Hapus booking ' . $b->kode_booking . '?'" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="py-10 text-center text-gray-400">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $items->links('pagination.nw') }}</div>
@endsection
