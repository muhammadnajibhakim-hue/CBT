@extends('layouts.app')

@section('title', 'Artikel | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <x-public-hero
        mark="Artikel"
        title="Artikel dan Informasi"
        description="Informasi, wawasan, dan cerita terbaru seputar pertanian, website, serta teknologi informasi dari tim kami."
    />

    <section class="section-pad bg-white">
        <div class="page-shell">
            @php
                $from = $articles->firstItem() ?? 0;
                $to = $articles->lastItem() ?? 0;
                $resultText = $articles->total() > 0
                    ? "Menampilkan {$from}–{$to} dari {$articles->total()} artikel"
                    : 'Tidak ada artikel yang sesuai filter';
            @endphp

            <x-catalog-filter
                routeName="articles"
                :categories="$categories"
                :resultText="$resultText"
                :filters="$filters"
                :showSort="true"
            />

            <div class="mt-8 grid-cards">
                @forelse ($articles as $article)
                    <x-content-card
                        :image="$article->gambar_url"
                        :badge="$article->kategori"
                        :title="$article->judul"
                        :description="Str::limit(strip_tags($article->isi), 115)"
                        :date="$article->created_at?->translatedFormat('d F Y')"
                        :href="route('articles.show', $article->slug)"
                        linkLabel="Lihat selengkapnya"
                    />
                @empty
                    <div class="card col-span-full p-10 text-center">
                        <p class="font-display text-[16px] font-semibold text-ink">Artikel tidak ditemukan</p>
                        <p class="mt-2 text-[13px] text-muted">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        <a href="{{ route('articles') }}" class="btn-outline mt-4">Tampilkan Semua Artikel</a>
                    </div>
                @endforelse
            </div>

            <x-catalog-pagination :paginator="$articles" />
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
