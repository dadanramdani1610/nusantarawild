@props(['dest', 'mode' => 'home'])
<article class="reveal group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
    <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
        <img src="{{ $dest->foto_url }}" alt="{{ $dest->nama }}" loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @if ($mode === 'home' && $dest->badge_rating)
            <span class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-bold {{ $dest->badge_rating[1] }}">{{ $dest->badge_rating[0] }}</span>
        @endif
        <span class="absolute right-3 top-3 rounded-full bg-black/55 px-3 py-1 text-xs font-medium text-white backdrop-blur">{{ $dest->kategori }}</span>
    </div>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-display text-lg font-bold leading-snug text-gray-900">{{ $dest->nama }}</h3>
            @if ($mode === 'list')
                <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $dest->label_harga[1] }}">{{ $dest->label_harga[0] }}</span>
            @endif
        </div>
        <p class="mt-1 flex items-center gap-1.5 text-sm text-gray-500"><i class="bi bi-geo-alt-fill text-red-500"></i>{{ $dest->lokasi }}</p>
        <p class="mt-3 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $dest->deskripsi }}</p>
        <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4">
            <div class="flex items-center gap-1.5 text-sm"><x-stars :rating="$dest->rating" /><span class="font-semibold">{{ number_format($dest->rating, 1) }}</span></div>
            <p class="font-bold text-brand-700">{{ $dest->harga_rp }}<span class="text-xs font-normal text-gray-500">/orang</span></p>
        </div>
        <a href="{{ route('destinasi.show', $dest) }}" class="btn-green mt-4 w-full"><i class="bi bi-compass"></i> {{ $mode === 'home' ? 'Jelajahi' : 'Detail' }}</a>
    </div>
</article>
