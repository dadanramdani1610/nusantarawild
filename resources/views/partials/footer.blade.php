@php
    $linkFooter = [
        'Destinasi' => [
            ['Pantai', route('destinasi.index', ['kategori' => 'Pantai'])],
            ['Gunung', route('destinasi.index', ['kategori' => 'Gunung'])],
            ['Hutan', route('destinasi.index', ['kategori' => 'Hutan'])],
            ['Taman Nasional', route('destinasi.index', ['kategori' => 'Taman Nasional'])],
        ],
        'Perusahaan' => [
            ['Tentang Kami', route('tentang')],
            ['Staf Kami', route('staf')],
            ['Kontak', route('kontak')],
        ],
        'Akun' => [
            ['Masuk', route('login')],
            ['Daftar', route('register')],
            ['Pesan Wisata', route('booking.create')],
        ],
    ];
    $sosmed = [
        ['Instagram', 'bi-instagram', 'https://www.instagram.com/rmddann_/'],
        ['YouTube', 'bi-youtube', 'https://www.youtube.com/channel/UCrhTNpOVYZyBFEVmbxwyIpg'],
        ['TikTok', 'bi-tiktok', 'https://www.tiktok.com/@deguricafer'],
    ];
@endphp
<footer class="bg-forest text-gray-300">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-5 lg:px-8">
        <div class="lg:col-span-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-2xl font-bold text-white"><i class="bi bi-compass"></i> NusantaraWild</a>
            <p class="mt-3 max-w-sm text-sm leading-relaxed text-gray-400">Platform wisata alam Indonesia terlengkap. Temukan keindahan Nusantara dari Sabang sampai Merauke.</p>
            <p class="mt-4 flex gap-2 text-sm text-gray-400"><i class="bi bi-geo-alt-fill text-brand-500"></i> Jl. Wisata Alam No.1, Jl. Radin Inten II, Pondok Kelapa, Jakarta Timur 13450</p>
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach ($sosmed as [$nama, $ikon, $url])
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600"><i class="bi {{ $ikon }}"></i>{{ $nama }}</a>
                @endforeach
            </div>
        </div>

        @foreach ($linkFooter as $judul => $links)
            <div>
                <h3 class="font-sans text-sm font-semibold uppercase tracking-wider text-white">{{ $judul }}</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($links as [$label, $url])
                        <li><a href="{{ $url }}" class="text-gray-400 transition hover:text-brand-500">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
    <div class="border-t border-white/10">
        <p class="mx-auto max-w-7xl px-4 py-5 text-xs text-gray-500 sm:px-6 lg:px-8">&copy; {{ date('Y') }} NusantaraWild milik Dadan. Hak cipta dilindungi.</p>
    </div>
</footer>
