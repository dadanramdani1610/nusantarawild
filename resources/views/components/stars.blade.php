@props(['rating' => 0])
@php $full = floor($rating); $half = ($rating - $full) >= 0.5; @endphp
<span class="inline-flex items-center gap-0.5 text-amber-400" aria-label="Rating {{ $rating }} dari 5">
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $full) <i class="bi bi-star-fill"></i>
        @elseif ($i === $full + 1 && $half) <i class="bi bi-star-half"></i>
        @else <i class="bi bi-star"></i>
        @endif
    @endfor
</span>
