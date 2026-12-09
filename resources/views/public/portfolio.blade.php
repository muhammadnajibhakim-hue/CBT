@extends('layouts.app')

@section('title', 'Portofolio | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <x-public-hero
        mark="Portofolio"
        title="Portofolio Web dan IT"
        description="Beberapa proyek yang telah kami selesaikan untuk klien di bidang pertanian, website, dan teknologi informasi."
    />

    <section class="section-pad bg-white">
        <div class="page-shell">
            @php
                $from = $portfolios->firstItem() ?? 0;
                $to = $portfolios->lastItem() ?? 0;
                $resultText = $portfolios->total() > 0
                    ? "Menampilkan {$from}–{$to} dari {$portfolios->total()} proyek"
                    : 'Tidak ada portofolio yang sesuai filter';
            @endphp

            <x-catalog-filter
                routeName="portfolio"
                :categories="$categories"
                :resultText="$resultText"
                :filters="$filters"
                :showSort="true"
            />

            <div class="mt-8 grid-cards">
                @forelse ($portfolios as $portfolio)
                    <x-content-card
                        :image="$portfolio->gambar_url"
                        :badge="$portfolio->kategori"
                        :title="$portfolio->judul"
                        :description="Str::limit($portfolio->deskripsi, 115)"
                        :href="route('portfolio.show', $portfolio->slug)"
                        linkLabel="Lihat selengkapnya"
                    />
                @empty
                    <div class="card col-span-full p-10 text-center">
                        <p class="font-display text-[16px] font-semibold text-ink">Portofolio tidak ditemukan</p>
                        <p class="mt-2 text-[13px] text-muted">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        <a href="{{ route('portfolio') }}" class="btn-outline mt-4">Tampilkan Semua Proyek</a>
                    </div>
                @endforelse
            </div>

            <x-catalog-pagination :paginator="$portfolios" />
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
