@php
    $footerGroups = [
        [
            'title' => 'Perusahaan',
            'links' => [
                ['label' => 'Tentang Kami', 'route' => 'about'],
                ['label' => 'Layanan', 'route' => 'services'],
                ['label' => 'Portofolio', 'route' => 'portfolio'],
            ],
        ],
        [
            'title' => 'Sumber Daya',
            'links' => [
                ['label' => 'Produk', 'route' => 'products'],
                ['label' => 'Artikel', 'route' => 'articles'],
                ['label' => 'Galeri', 'route' => 'gallery'],
                ['label' => 'Kontak', 'route' => 'contact'],
            ],
        ],
    ];
@endphp

<footer class="bg-sidebar text-white">
    <div class="mx-auto w-full max-w-[1440px] px-5 py-[58px] sm:px-10 xl:px-20">
        <x-brand dark />

        <div class="mt-8 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_260px]">
            @foreach ($footerGroups as $group)
                <div class="min-w-0">
                    <h3 class="text-[12px] font-semibold leading-[15px] text-white">
                        {{ $group['title'] }}
                    </h3>
                    <p class="mt-[10px] text-[12px] leading-5 text-brand-soft">
                        @foreach ($group['links'] as $index => $link)
                            @if ($index > 0)
                                <span aria-hidden="true">&bull;</span>
                            @endif
                            <a href="{{ route($link['route']) }}" class="hover:text-white">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </p>
                </div>
            @endforeach

            <div class="min-w-0">
                <h3 class="text-[12px] font-semibold leading-[15px] text-white">Informasi</h3>
                <div class="mt-[10px] space-y-1 text-[12px] leading-5 text-brand-soft">
                    <p>Cibedug, Kabupaten Bogor, Jawa Barat</p>
                    <p>+62 802-0000-0090</p>
                    <p>info@cibedug3sejahtera</p>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-2 border-t border-white/15 pt-8 sm:flex-row sm:items-center">
            <p class="text-[11px] leading-3 text-brand-soft">
                &copy; {{ date('Y') }} PT Cibedug 3 Sejahtera. Hak cipta dilindungi.
            </p>
            <a href="{{ route('login') }}" class="text-[11px] text-brand-soft hover:text-white">
                Portal Admin
            </a>
        </div>
    </div>
</footer>
