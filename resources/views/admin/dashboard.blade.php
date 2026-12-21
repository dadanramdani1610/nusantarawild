@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    @foreach ($stat as [$label, $jumlah, $ikon, $rute])
        <a href="{{ route($rute) }}" class="card flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-md">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-xl text-brand-700"><i class="bi {{ $ikon }}"></i></span>
            <div><p class="text-2xl font-bold leading-none">{{ $jumlah }}</p><p class="mt-1 text-sm text-gray-500">{{ $label }}</p></div>
        </a>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <section class="card p-6">
        <h2 class="font-sans text-base font-bold">Status Booking</h2>
        @php $totalStatus = max($perStatus->sum(), 1); $warna = ['Menunggu' => 'bg-amber-400', 'Dikonfirmasi' => 'bg-blue-500', 'Selesai' => 'bg-green-500', 'Dibatalkan' => 'bg-red-400']; @endphp
        <div class="mt-5 space-y-4">
            @foreach ($perStatus as $status => $n)
                <a href="{{ route('admin.booking.index', ['status' => $status]) }}" class="block">
                    <div class="flex justify-between text-sm"><span>{{ $status }}</span><strong>{{ $n }}</strong></div>
                    <div class="mt-1 h-2.5 overflow-hidden rounded-full bg-gray-100"><div class="h-full rounded-full {{ $warna[$status] }}" style="width: {{ round($n / $totalStatus * 100) }}%"></div></div>
                </a>
            @endforeach
        </div>
        <div class="mt-6 rounded-xl bg-brand-50 p-4">
            <p class="text-xs text-gray-500">Pendapatan (Dikonfirmasi + Selesai)</p>
            <p class="text-2xl font-bold text-brand-700">{{ \App\Support\Fmt::rupiah($pendapatan) }}</p>
        </div>
    </section>

    <section class="card overflow-hidden lg:col-span-2">
        <div class="flex items-center justify-between p-6 pb-3"><h2 class="font-sans text-base font-bold">Booking Terbaru</h2><a href="{{ route('admin.booking.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a></div>
        <div class="overflow-x-auto">
            <table class="table-admin w-full">
                <thead><tr><th>Kode</th><th>Pemesan</th><th>Destinasi</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($bookingTerbaru as $b)
                    <tr><td class="font-mono text-xs">{{ $b->kode_booking }}</td><td>{{ $b->nama_pemesan }}</td><td>{{ $b->destinasi->nama }}</td><td>{{ $b->total_rp }}</td><td><x-status-badge :status="$b->status" /></td></tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada booking.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<section class="card mt-6 overflow-hidden">
    <div class="flex items-center justify-between p-6 pb-3"><h2 class="font-sans text-base font-bold">Pesan Masuk Terbaru</h2><a href="{{ route('admin.kontak.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a></div>
    <ul class="divide-y divide-gray-100">
        @forelse ($pesanTerbaru as $p)
            <li class="flex flex-wrap items-start justify-between gap-2 px-6 py-3">
                <div><p class="text-sm font-semibold">{{ $p->subjek }} <span class="font-normal text-gray-400">— {{ $p->nama }}</span></p><p class="line-clamp-1 text-sm text-gray-500">{{ $p->pesan }}</p></div>
                <span class="text-xs text-gray-400">{{ $p->tanggal?->diffForHumans() }}</span>
            </li>
        @empty
            <li class="px-6 py-8 text-center text-gray-400">Belum ada pesan.</li>
        @endforelse
    </ul>
</section>
@endsection
