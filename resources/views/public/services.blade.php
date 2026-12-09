@extends('layouts.app')

@section('title', 'Layanan | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <x-public-hero
        mark="Layanan"
        title="Solusi lintas pertanian dan teknologi"
        description="Berbagai layanan unggulan yang dirancang untuk memenuhi kebutuhan pertanian dan teknologi informasi bisnis Anda."
        height="min-h-[317px]"
    />

    <section class="section-pad bg-white">
        <div class="page-shell">
            <x-section-heading
                kicker="Layanan Unggulan"
                title="Pilih layanan sesuai kebutuhan Anda"
                description="Kami menyediakan solusi terpadu yang dapat disesuaikan dengan kebutuhan setiap pelanggan."
            />

            <div class="mt-8 flex flex-col gap-5">
                @forelse ($services as $service)
                    <article class="service-row">
                        <img class="service-image" src="{{ $service->gambar_url }}" alt="{{ $service->nama }}">

                        <div class="service-content">
                            <span class="badge">{{ $service->kategori }}</span>
                            <h3 class="mt-[15px] font-display text-[22px] font-semibold leading-9 text-ink">
                                {{ $service->nama }}
                            </h3>
                            <p class="mt-[15px] text-[13px] leading-6 text-muted">
                                {{ $service->deskripsi }}
                            </p>
                            <a href="{{ route('contact', ['subjek' => 'Konsultasi Layanan: ' . $service->nama]) }}"
                                class="btn-outline mt-[15px] w-full px-0 sm:w-[225px]">
                                Konsultasikan Kebutuhan
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="card p-8 text-center text-[13px] text-muted">
                        Belum ada layanan aktif yang ditampilkan saat ini.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                <x-contact-cta
                    title="Mari diskusikan kebutuhan bisnis Anda"
                    description="Ceritakan kebutuhan Anda dan tim kami akan membantu menemukan solusi yang paling tepat."
                    label="Hubungi Kami"
                />
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
