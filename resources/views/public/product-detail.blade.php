@extends('layouts.app')

@section('title', $product->nama . ' | Produk PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <section class="border-b border-line bg-mist py-6">
        <div class="page-shell">
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[12px] text-muted" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brand">Home</a>
                <span>/</span>
                <a href="{{ route('products') }}" class="hover:text-brand">Produk</a>
                <span>/</span>
                <span class="min-w-0 break-words font-semibold text-ink">{{ $product->nama }}</span>
            </nav>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="page-shell">
            <img src="{{ $product->gambar_url }}" alt="{{ $product->nama }}"
                class="h-[220px] w-full rounded-xl border border-line object-cover shadow-dialog sm:h-[340px] lg:h-[440px]">

            <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_340px]">
                <div>
                    <span class="badge">{{ $product->kategori?->nama ?? 'Produk' }}</span>
                    <h1 class="mt-4 break-words font-display text-[30px] font-bold leading-tight text-ink sm:text-[36px]">
                        {{ $product->nama }}
                    </h1>
                    <div class="mt-5 space-y-4 text-[14px] leading-7 text-muted whitespace-pre-line">{{ $product->deskripsi }}</div>
                </div>

                <aside class="card h-fit p-6">
                    <h2 class="font-display text-[17px] font-semibold text-ink">Informasi Ringkas</h2>
                    <dl class="mt-4 space-y-3 border-t border-line pt-4 text-[13px]">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Kategori</dt>
                            <dd class="font-semibold text-ink">{{ $product->kategori?->nama ?? '-' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Status</dt>
                            <dd><span class="badge">{{ ucfirst($product->status) }}</span></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Diperbarui</dt>
                            <dd class="text-forest">{{ $product->updated_at?->translatedFormat('d F Y') }}</dd>
                        </div>
                    </dl>

                    <a href="{{ route('contact', ['subjek' => 'Permintaan Informasi Produk: ' . $product->nama]) }}"
                        class="btn-primary mt-6 w-full">
                        Tanyakan Informasi
                    </a>
                    <a href="{{ route('products') }}" class="btn-outline mt-3 w-full">
                        Kembali ke Katalog
                    </a>
                </aside>
            </div>

            @if ($relatedProducts->isNotEmpty())
                <div class="mt-16 border-t border-line pt-12">
                    <h2 class="font-display text-[22px] font-bold text-ink">Produk Terkait Lainnya</h2>
                    <div class="mt-6 grid-cards">
                        @foreach ($relatedProducts as $related)
                            <x-content-card
                                :image="$related->gambar_url"
                                :badge="$related->kategori?->nama ?? 'Produk'"
                                :title="$related->nama"
                                :description="Str::limit($related->deskripsi, 100)"
                                :href="route('products.show', $related->slug)"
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
