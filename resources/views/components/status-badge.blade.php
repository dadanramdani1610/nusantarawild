@props(['status'])
@php
    $kelas = match ($status) {
        'Menunggu' => 'bg-amber-100 text-amber-800',
        'Dikonfirmasi' => 'bg-blue-100 text-blue-800',
        'Selesai' => 'bg-green-100 text-green-800',
        'Dibatalkan' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp
<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $kelas }}">{{ $status }}</span>
