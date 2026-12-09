@extends('layouts.app')

@section('title', 'Produk | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <x-public-hero
        mark="Produk"
        title="Katalog Hasil Pertanian &amp; Solusi"
        description="Temukan berbagai produk pertanian dan solusi teknologi yang kami siapkan dengan standar kualitas terbaik."
    />

    <section class="section-pad bg-white">
        <div class="page-shell">
            @php
                $from = $products->firstItem() ?? 0;
                $to = $products->lastItem() ?? 0;
                $resultText = $products->total() > 0
                    ? "Menampilkan {$from}–{$to} dari {$products->total()} produk"
                    : 'Tidak ada produk yang sesuai filter';
            @endphp

            <x-catalog-filter
                routeName="products"
                :categories="$categories"
                :resultText="$resultText"
                :filters="$filters"
            />

            <div class="mt-8 grid-cards">
                @forelse ($products as $product)
                    <x-content-card
                        :image="$product->gambar_url"
                        :badge="$product->kategori?->nama ?? 'Produk'"
                        :title="$product->nama"
                        :description="Str::limit($product->deskripsi, 115)"
                        :href="route('products.show', $product->slug)"
                        linkLabel="Lihat selengkapnya"
                    />
                @empty
                    <div class="card col-span-full p-10 text-center">
                        <p class="font-display text-[16px] font-semibold text-ink">Produk tidak ditemukan</p>
                        <p class="mt-2 text-[13px] text-muted">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        <a href="{{ route('products') }}" class="btn-outline mt-4">Tampilkan Semua Produk</a>
                    </div>
                @endforelse
            </div>

            <x-catalog-pagination :paginator="$products" />
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
