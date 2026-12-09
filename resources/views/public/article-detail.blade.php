@extends('layouts.app')

@section('title', $article->judul . ' | Artikel PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <section class="border-b border-line bg-mist py-6">
        <div class="page-shell">
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[12px] text-muted" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brand">Home</a>
                <span>/</span>
                <a href="{{ route('articles') }}" class="hover:text-brand">Artikel</a>
                <span>/</span>
                <span class="min-w-0 break-words font-semibold text-ink">{{ $article->judul }}</span>
            </nav>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="page-shell">
            <span class="badge">{{ $article->kategori }}</span>
            <h1 class="mt-4 max-w-[820px] break-words font-display text-[30px] font-bold leading-tight text-ink sm:text-[38px]">
                {{ $article->judul }}
            </h1>
            <p class="mt-3 text-[13px] text-muted">
                Dipublikasikan pada {{ $article->created_at?->translatedFormat('d F Y') }}
                & bull; Penulis: <span class="font-semibold text-forest">{{ $article->user?->name ?? 'Admin' }}</span>
            </p>

            <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                class="mt-8 h-[220px] w-full rounded-xl border border-line object-cover shadow-dialog sm:h-[340px] lg:h-[440px]">

            <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_340px]">
                <article class="space-y-4 text-[14px] leading-7 text-forest whitespace-pre-line">{{ $article->isi }}</article>

                <aside class="card h-fit p-6">
                    <h2 class="font-display text-[17px] font-semibold text-ink">Informasi Ringkas</h2>
                    <dl class="mt-4 space-y-3 border-t border-line pt-4 text-[13px]">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Kategori</dt>
                            <dd class="font-semibold text-ink">{{ $article->kategori }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Status</dt>
                            <dd><span class="badge">{{ ucfirst($article->status) }}</span></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Tanggal</dt>
                            <dd class="text-forest">{{ $article->created_at?->translatedFormat('d F Y') }}</dd>
                        </div>
                    </dl>

                    <button type="button"
                        onclick="navigator.clipboard?.writeText(window.location.href); this.textContent = 'Tautan Disalin';"
                        class="btn-primary mt-6 w-full">
                        Bagikan Artikel
                    </button>
                    <a href="{{ route('articles') }}" class="btn-outline mt-3 w-full">
                        Kembali ke Artikel
                    </a>
                </aside>
            </div>

            @if ($relatedArticles->isNotEmpty())
                <div class="mt-16 border-t border-line pt-12">
                    <h2 class="font-display text-[22px] font-bold text-ink">Artikel Lainnya</h2>
                    <div class="mt-6 grid-cards">
                        @foreach ($relatedArticles as $related)
                            <x-content-card
                                :image="$related->gambar_url"
                                :badge="$related->kategori"
                                :title="$related->judul"
                                :description="Str::limit(strip_tags($related->isi), 100)"
                                :date="$related->created_at?->translatedFormat('d F Y')"
                                :href="route('articles.show', $related->slug)"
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
