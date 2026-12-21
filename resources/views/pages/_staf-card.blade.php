<article class="reveal card p-6 text-center transition hover:-translate-y-1 hover:shadow-lg">
    @if ($s->foto_url)
        <img src="{{ $s->foto_url }}" alt="{{ $s->nama_staf }}" class="mx-auto h-28 w-28 rounded-full object-cover ring-4 ring-brand-100" loading="lazy">
    @else
        <span class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-brand-100 font-display text-4xl font-bold text-brand-700 ring-4 ring-brand-50">{{ $s->inisial }}</span>
    @endif
    <h3 class="mt-4 font-display text-lg font-bold">{{ $s->nama_staf }}</h3>
    <p class="text-sm font-semibold text-brand-600">{{ $s->jabatan }}</p>
    @if ($s->deskripsi)<p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $s->deskripsi }}</p>@endif
    @if ($s->email)<p class="mt-3 truncate text-xs text-gray-400"><i class="bi bi-envelope"></i> {{ $s->email }}</p>@endif
</article>
