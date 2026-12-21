@props(['title', 'sub' => null, 'image' => 'images/site/hero.jpg'])
<section class="relative isolate overflow-hidden bg-forest py-20 text-center text-white sm:py-24">
    <img src="{{ asset($image) }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-black/70 to-brand-900/60"></div>
    <div class="mx-auto max-w-3xl px-4">
        <h1 class="animate-fade-up text-4xl font-bold sm:text-5xl">{{ $title }}</h1>
        @if ($sub)<p class="mt-3 text-lg text-white/80">{{ $sub }}</p>@endif
    </div>
</section>
