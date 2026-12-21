<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket NusantaraWild — {{ $booking->kode_booking }}</title>
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
    <style>@media print { .no-print { display: none !important; } body { background: #fff !important; } }</style>
</head>
<body class="bg-gray-100 p-4 sm:p-8">
    <div class="no-print mx-auto mb-4 flex max-w-2xl justify-between">
        <a href="{{ route('booking.riwayat') }}" class="btn-ghost btn-sm">&larr; Kembali</a>
        <button type="button" data-print class="btn-green btn-sm">Cetak / Simpan PDF</button>
    </div>

    <div class="mx-auto max-w-2xl rounded-2xl border-2 border-dashed border-brand-600 bg-white p-7">
        <div class="flex items-start justify-between border-b border-gray-200 pb-4">
            <div>
                <p class="font-display text-2xl font-bold text-brand-700">NusantaraWild</p>
                <p class="text-xs uppercase tracking-widest text-gray-500">E-Tiket Wisata</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500">Kode Booking</p>
                <p class="font-mono text-xl font-bold tracking-widest">{{ $booking->kode_booking }}</p>
            </div>
        </div>

        <h1 class="mt-5 text-2xl font-bold">{{ $booking->destinasi->nama }}</h1>
        <p class="text-gray-500">{{ $booking->destinasi->lokasi }}</p>

        <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
            @foreach ([
                ['Nama Pemesan', $booking->nama_pemesan],
                ['Email', $booking->email],
                ['Tanggal Kunjungan', \App\Support\Fmt::tanggal($booking->tanggal_kunjungan, 'l, d F Y')],
                ['Jumlah Orang', $booking->jumlah_orang . ' orang'],
                ['Harga Tiket / Orang', $booking->destinasi->harga_rp],
                ['Metode Pembayaran', $booking->metode_pembayaran],
            ] as [$k, $v])
                <div><dt class="text-xs text-gray-500">{{ $k }}</dt><dd class="font-semibold">{{ $v }}</dd></div>
            @endforeach
        </dl>

        <div class="mt-6 flex items-center justify-between rounded-xl bg-brand-50 px-5 py-4">
            <div><p class="text-xs text-gray-500">Status</p><x-status-badge :status="$booking->status" /></div>
            <div class="text-right"><p class="text-xs text-gray-500">Total Pembayaran</p><p class="text-2xl font-bold text-brand-700">{{ $booking->total_rp }}</p></div>
        </div>
        <p class="mt-5 text-center text-xs text-gray-400">Tunjukkan e-tiket ini kepada petugas di lokasi. Dicetak {{ now()->format('d/m/Y H:i') }} WIB.</p>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
