@php
    $navigationItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Tentang Kami', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Layanan', 'route' => 'services', 'active' => 'services'],
        ['label' => 'Produk', 'route' => 'products', 'active' => 'products*'],
        ['label' => 'Portofolio', 'route' => 'portfolio', 'active' => 'portfolio*'],
        ['label' => 'Artikel', 'route' => 'articles', 'active' => 'articles*'],
        ['label' => 'Galeri', 'route' => 'gallery', 'active' => 'gallery'],
        ['label' => 'Kontak', 'route' => 'contact', 'active' => 'contact'],
    ];
@endphp

<nav class="sticky top-0 z-50 h-[76px] border-b border-line bg-white">
    <div class="mx-auto flex h-full w-full items-center justify-between px-5 sm:px-10 xl:px-16">
        <a href="{{ route('home') }}" aria-label="Beranda PT Cibedug 3 Sejahtera">
            <x-brand />
        </a>

        <div class="hidden items-center gap-6 xl:flex">
            @foreach ($navigationItems as $item)
                <a href="{{ route($item['route']) }}"
                    @class([
                        'nav-link',
                        'nav-link-active font-semibold' => request()->routeIs($item['active']),
                    ])>
                    {{ $item['label'] }}
                </a>
            @endforeach

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-outline h-10 px-4">Keluar</button>
            </form>
        </div>

        <button id="mobile-menu-btn" type="button" class="text-forest xl:hidden" aria-label="Buka menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-line bg-white xl:hidden">
        <div class="space-y-1 px-5 py-4">
            @foreach ($navigationItems as $item)
                <a href="{{ route($item['route']) }}"
                    @class([
                        'block rounded-lg px-3 py-2 text-[13px] font-medium text-forest hover:bg-mist',
                        'bg-mist text-brand' => request()->routeIs($item['active']),
                    ])>
                    {{ $item['label'] }}
                </a>
            @endforeach

            <form action="{{ route('logout') }}" method="POST" class="pt-2">
                @csrf
                <button type="submit" class="btn-outline w-full">Keluar</button>
            </form>
        </div>
    </div>
</nav>
