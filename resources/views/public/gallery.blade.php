@extends('layouts.app')

@section('title', 'Galeri | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <x-public-hero
        mark="Galeri"
        title="Galeri Dokumentasi Perusahaan"
        description="Kumpulan foto kegiatan pertanian, pengembangan website, dan aktivitas operasional PT Cibedug 3 Sejahtera."
    />

    <section class="section-pad bg-white">
        <div class="page-shell">
            @php
                $from = $galleries->firstItem() ?? 0;
                $to = $galleries->lastItem() ?? 0;
                $resultText = $galleries->total() > 0
                    ? "Menampilkan {$from}–{$to} dari {$galleries->total()} foto"
                    : 'Tidak ada foto galeri yang sesuai filter';
            @endphp

            <x-catalog-filter
                routeName="gallery"
                :categories="$categories"
                :resultText="$resultText"
                :filters="$filters"
            />

            <div class="mt-8 grid-cards">
                @forelse ($galleries as $gallery)
                    <article class="catalog-card flex flex-col">
                        <img class="catalog-image" src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}">
                        <div class="card-body flex-1">
                            <div class="flex items-center justify-between gap-3">
                                <span class="badge">{{ $gallery->kategori }}</span>
                                <span class="text-[11px] text-muted">{{ $gallery->created_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-[10px] font-display text-[16px] font-semibold leading-[27px] text-ink">
                                {{ $gallery->judul }}
                            </h3>
                            @if ($gallery->deskripsi)
                                <p class="mt-2 text-[12px] leading-5 text-muted">
                                    {{ $gallery->deskripsi }}
                                </p>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="card col-span-full p-10 text-center">
                        <p class="font-display text-[16px] font-semibold text-ink">Dokumentasi belum tersedia</p>
                        <p class="mt-2 text-[13px] text-muted">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        <a href="{{ route('gallery') }}" class="btn-outline mt-4">Tampilkan Semua Foto</a>
                    </div>
                @endforelse
            </div>

            <x-catalog-pagination :paginator="$galleries" />
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
