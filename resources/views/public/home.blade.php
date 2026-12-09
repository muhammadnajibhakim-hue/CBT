@extends('layouts.app')

@section('title', 'Beranda | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <section class="bg-white">
        <div class="home-hero-inner">
            <div>
                <span class="badge">Perusahaan Pertanian &amp; Teknologi</span>

                <h1 class="home-hero-title mt-8 xl:mt-[42px]">
                    Berkualitas,<br>
                    Modern &amp;<br>
                    Berkembang
                </h1>

                <p class="home-hero-desc">
                    PT Cibedug 3 Sejahtera adalah mitra terpercaya dalam distribusi hasil pertanian,
                    pengembangan website, dan layanan teknologi informasi untuk kebutuhan bisnis Anda.
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-[12px]">
                    <a href="{{ route('services') }}" class="btn-primary w-full px-0 sm:w-[173px]">
                        Jelajahi Layanan
                        <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </a>
                    <a href="{{ route('products') }}" class="btn-outline w-full px-0 sm:w-[142px]">
                        Lihat Produk
                    </a>
                </div>
            </div>

            <img class="h-[260px] w-full rounded-[24px] object-cover shadow-photo sm:h-[360px] lg:h-[420px] xl:h-[500px]"
                src="{{ asset('https://i.pinimg.com/736x/bc/a2/c1/bca2c130d8f22ebffe779885749e9f44.jpg') }}"
                alt="PT Cibedug 3 Sejahtera">
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="page-shell">
            <x-section-heading
                kicker="Bidang Usaha"
                title="Tiga kompetensi dalam satu mitra"
                description="Tiga bidang usaha yang kami jalankan untuk menghadirkan nilai tambah bagi pelanggan dan mitra kami."
                centered
            />

            <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @php
                    $businessAreas = [
                        [
                            'icon' => 'wheat',
                            'title' => 'Distributor Hasil Pertanian',
                            'summary' => 'Hasil pertanian berkualitas dari petani lokal untuk berbagai kebutuhan usaha.',
                        ],
                        [
                            'icon' => 'code',
                            'title' => 'Pengembangan Website',
                            'summary' => 'Website profesional, modern, dan responsif untuk kebutuhan bisnis Anda.',
                        ],
                        [
                            'icon' => 'server-cog',
                            'title' => 'Layanan Teknologi Informasi',
                            'summary' => 'Konsultasi, sistem, dan dukungan IT yang dapat diandalkan setiap hari.',
                        ],
                    ];
                @endphp

                @foreach ($businessAreas as $area)
                    <article class="business-card">
                        <svg class="h-[26px] w-[26px] text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            @switch($area['icon'])
                                @case('wheat')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21V8m0 7c-3 0-5-2-5-5 3 0 5 2 5 5Zm0-4c3 0 5-2 5-5-3 0-5 2-5 5Zm0 8c-3 0-5-2-5-5 3 0 5 2 5 5Zm0-4c3 0 5-2 5-5-3 0-5 2-5 5Z"></path>
                                    @break
                                @case('code')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m8 7-5 5 5 5m8-10 5 5-5 5m-3-13-2 16"></path>
                                    @break
                                @case('server-cog')
                                    <rect x="3" y="4" width="13" height="7" rx="1.5" stroke-width="1.8"></rect>
                                    <rect x="3" y="14" width="13" height="7" rx="1.5" stroke-width="1.8"></rect>
                                    <path stroke-linecap="round" stroke-width="1.8" d="M6 7.5h.01M6 17.5h.01"></path>
                                    <circle cx="18.5" cy="15.5" r="2.5" stroke-width="1.8"></circle>
                                    <path stroke-linecap="round" stroke-width="1.8" d="M18.5 11.5v1m0 6v1m4-4h-1m-6 0h-1m6.33-2.83-.7.7m-4.24 4.24-.7.7m5.64 0-.7-.7m-4.24-4.24-.7-.7"></path>
                                    @break
                            @endswitch
                        </svg>
                        <h3 class="mt-4 font-display text-[18px] font-semibold leading-[29px] text-ink">
                            {{ $area['title'] }}
                        </h3>
                        <p class="mt-2 text-[12px] leading-5 text-muted">
                            {{ $area['summary'] }}
                        </p>
                        <a href="{{ route('services') }}" class="card-link mt-auto pt-6">
                            Pelajari layanan
                            <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"></path>
                            </svg>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-pad bg-mist">
        <div class="page-shell">
            <x-section-heading
                kicker="Layanan Kami"
                title="Solusi Unggulan untuk Bisnis Anda"
                description="Kami menghadirkan layanan yang dirancang untuk menjawab kebutuhan nyata di lapangan."
            />

            <div class="mt-8 grid-cards">
                @forelse ($services as $service)
                    <x-content-card
                        :image="$service->gambar_url"
                        :badge="$service->kategori"
                        :title="$service->nama"
                        :description="Str::limit($service->deskripsi, 110)"
                        :href="route('services')"
                        linkLabel="Lihat layanan"
                    />
                @empty
                    <p class="text-[13px] text-muted">Layanan perusahaan sedang diperbarui.</p>
                @endforelse
            </div>

            <div class="mt-8">
                <a href="{{ route('services') }}" class="btn-outline w-full px-0 sm:w-[172px]">
                    Semua layanan
                </a>
            </div>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="page-shell">
            <x-section-heading
                kicker="Portofolio"
                title="Proyek yang Telah Kami Kerjakan"
                description="Setiap proyek menjadi bukti komitmen kami dalam menghasilkan pekerjaan yang berkualitas."
            />

            <div class="mt-8 grid-cards">
                @forelse ($portfolios as $portfolio)
                    <x-content-card
                        :image="$portfolio->gambar_url"
                        :badge="$portfolio->kategori"
                        :title="$portfolio->judul"
                        :description="Str::limit($portfolio->deskripsi, 110)"
                        :href="route('portfolio.show', $portfolio->slug)"
                        linkLabel="Lihat proyek"
                    />
                @empty
                    <p class="text-[13px] text-muted">Portofolio proyek sedang diperbarui.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-pad bg-mist">
        <div class="page-shell">
            <x-section-heading
                kicker="Artikel Terkini"
                title="Cerita dan Informasi dari Kami"
                description="Wawasan seputar pertanian, website, dan teknologi informasi yang kami bagikan untuk Anda."
            />

            <div class="mt-8 grid-cards">
                @forelse ($articles as $article)
                    <x-content-card
                        :image="$article->gambar_url"
                        :badge="$article->kategori"
                        :title="$article->judul"
                        :description="Str::limit(strip_tags($article->isi), 110)"
                        :date="$article->created_at?->translatedFormat('d F Y')"
                        :href="route('articles.show', $article->slug)"
                        linkLabel="Baca artikel"
                    />
                @empty
                    <p class="text-[13px] text-muted">Belum ada artikel yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($galleries->isNotEmpty())
        <section class="section-pad bg-white">
            <div class="page-shell">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <x-section-heading
                        kicker="Galeri Dokumentasi"
                        title="Aktivitas Lapangan & Teknologi"
                        description="Cuplikan dokumentasi kegiatan pertanian, distribusi, dan tim teknologi kami."
                    />
                    <a href="{{ route('gallery') }}" class="btn-outline shrink-0">
                        Lihat Semua Galeri
                    </a>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($galleries as $gallery)
                        <article class="catalog-card">
                            <img class="h-[180px] w-full object-cover" src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}">
                            <div class="p-4">
                                <span class="badge">{{ $gallery->kategori }}</span>
                                <h3 class="mt-2 font-display text-[14px] font-semibold text-ink">{{ $gallery->judul }}</h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section-pad {{ $galleries->isNotEmpty() ? 'bg-mist' : 'bg-white' }}">
        <div class="page-shell">
            <x-contact-cta
                title="Siap Memulai Bersama Kami?"
                description="Hubungi tim kami untuk konsultasi gratis tentang kebutuhan pertanian dan teknologi informasi bisnis Anda."
                label="Hubungi Kami Sekarang"
            />
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
