@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="btn-sm inline-flex cursor-not-allowed items-center gap-1 rounded-lg border border-gray-200 px-4 py-2 text-gray-300"><i class="bi bi-chevron-left"></i> Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-sm inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:border-brand-600 hover:text-brand-700"><i class="bi bi-chevron-left"></i> Sebelumnya</a>
        @endif

        <span class="text-sm text-gray-500">Halaman <strong class="text-gray-900">{{ $paginator->currentPage() }}</strong> dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-sm inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:border-brand-600 hover:text-brand-700">Berikutnya <i class="bi bi-chevron-right"></i></a>
        @else
            <span class="btn-sm inline-flex cursor-not-allowed items-center gap-1 rounded-lg border border-gray-200 px-4 py-2 text-gray-300">Berikutnya <i class="bi bi-chevron-right"></i></span>
        @endif
    </nav>
@endif
