@extends('layouts.admin')
@section('title', 'Users')
@section('heading', 'Kelola User')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET"><input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / email..." class="input w-64"></form>
    <a href="{{ route('admin.users.create') }}" class="btn-green"><i class="bi bi-plus-lg"></i> Tambah User</a>
</div>
<div class="card overflow-hidden"><div class="overflow-x-auto">
    <table class="table-admin w-full">
        <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Provinsi</th><th>Role</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $u)
            <tr>
                <td class="font-semibold text-gray-900">{{ $u->nama }}</td>
                <td>{{ $u->email }}</td><td>{{ $u->no_hp ?: '-' }}</td><td>{{ $u->provinsi ?: '-' }}</td>
                <td><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $u->role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-700' }}">{{ $u->role }}</span></td>
                <td class="whitespace-nowrap text-right">
                    <a href="{{ route('admin.users.edit', $u) }}" class="btn-sm inline-flex rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100"><i class="bi bi-pencil"></i> Edit</a>
                    @if ($u->id !== auth()->id())<x-hapus :action="route('admin.users.destroy', $u)" :pesan="'Hapus user ' . $u->nama . '?'" />@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-gray-400">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-5">{{ $items->links('pagination.nw') }}</div>
@endsection
