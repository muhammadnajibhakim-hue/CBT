@extends('layouts.app')

@section('title', $portfolio->judul . ' | Portofolio PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <section class="border-b border-line bg-mist py-6">
        <div class="page-shell">
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[12px] text-muted" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brand">Home</a>
                <span>/</span>
                <a href="{{ route('portfolio') }}" class="hover:text-brand">Portofolio</a>
                <span>/</span>
                <span class="min-w-0 break-words font-semibold text-ink">{{ $portfolio->judul }}</span>
            </nav>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="page-shell">
            <img src="{{ $portfolio->gambar_url }}" alt="{{ $portfolio->judul }}"
                class="h-[220px] w-full rounded-xl border border-line object-cover shadow-dialog sm:h-[340px] lg:h-[440px]">

            <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_340px]">
                <div>
                    <span class="badge">{{ $portfolio->kategori }}</span>
                    <h1 class="mt-4 break-words font-display text-[30px] font-bold leading-tight text-ink sm:text-[36px]">
                        {{ $portfolio->judul }}
                    </h1>
                    <div class="mt-5 space-y-4 text-[14px] leading-7 text-muted whitespace-pre-line">{{ $portfolio->deskripsi }}</div>
                </div>

                <aside class="card h-fit p-6">
                    <h2 class="font-display text-[17px] font-semibold text-ink">Informasi Ringkas</h2>
                    <dl class="mt-4 space-y-3 border-t border-line pt-4 text-[13px]">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Kategori</dt>
                            <dd class="font-semibold text-ink">{{ $portfolio->kategori }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Status</dt>
                            <dd><span class="badge">{{ ucfirst($portfolio->status) }}</span></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Tanggal</dt>
                            <dd class="text-forest">{{ $portfolio->created_at?->translatedFormat('d F Y') }}</dd>
                        </div>
                    </dl>

                    @if ($portfolio->link)
                        <a href="{{ $portfolio->link }}" target="_blank" rel="noopener" class="btn-outline mt-5 w-full">
                            Kunjungi Tautan Proyek
                        </a>
                    @endif

                    <a href="{{ route('contact', ['subjek' => 'Pertanyaan Proyek: ' . $portfolio->judul]) }}"
                        class="btn-primary mt-3 w-full">
                        Tanyakan Informasi
                    </a>
                </aside>
            </div>

            @if ($relatedPortfolios->isNotEmpty())
                <div class="mt-16 border-t border-line pt-12">
                    <h2 class="font-display text-[22px] font-bold text-ink">Portofolio Lainnya</h2>
                    <div class="mt-6 grid-cards">
                        @foreach ($relatedPortfolios as $related)
                            <x-content-card
                                :image="$related->gambar_url"
                                :badge="$related->kategori"
                                :title="$related->judul"
                                :description="Str::limit($related->deskripsi, 100)"
                                :href="route('portfolio.show', $related->slug)"
                                linkLabel="Lihat selengkapnya"
                            />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
