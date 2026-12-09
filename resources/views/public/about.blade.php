@extends('layouts.app')

@section('title', 'Tentang Kami | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <x-public-hero
        mark="Tentang Kami"
        title="Profil Perusahaan"
        description="Mengenal lebih dekat PT Cibedug 3 Sejahtera, mitra terpercaya di bidang pertanian dan teknologi informasi."
    />

    <section class="section-pad bg-white">
        <div class="page-shell">
            <div class="grid items-center gap-8 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] lg:gap-12 xl:grid-cols-[520px_minmax(0,1fr)] xl:gap-[52px]">
                <img class="h-[240px] w-full rounded-lg object-cover shadow-photo sm:h-[320px] xl:h-[380px]"
                    src="{{ asset('https://i.pinimg.com/236x/1f/dc/d0/1fdcd04370b58d53cdc577214f141b26.jpg') }}"
                    alt="Kegiatan PT Cibedug 3 Sejahtera">

                <div>
                    <span class="section-kicker">Tentang Kami</span>
                    <h2 class="section-title">
                        PT Cibedug 3 Sejahtera — Mitra Pertanian dan Teknologi
                    </h2>
                    <p class="section-subtitle">
                        Kami menggabungkan keahlian dalam distribusi hasil pertanian dengan inovasi teknologi
                        informasi untuk menghadirkan solusi yang nyata dan berkelanjutan bagi pelanggan serta mitra bisnis.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-mist">
        <div class="page-shell">
            <div class="mx-auto grid max-w-[1040px] items-stretch gap-5 lg:grid-cols-2">
                <article class="card flex min-h-[200px] flex-col p-6 lg:min-h-[168px] lg:p-7">
                    <span class="badge">Visi</span>
                    <p class="mt-[14px] text-[13px] leading-[20px] text-muted">
                        Menjadi perusahaan terdepan yang menghadirkan solusi terpadu di bidang pertanian
                        dan teknologi informasi untuk kesejahteraan bersama.
                    </p>
                </article>

                <article class="card flex min-h-[200px] flex-col p-6 lg:min-h-[168px] lg:p-7">
                    <span class="badge">Misi</span>
                    <p class="mt-[14px] text-[13px] leading-[20px] text-muted">
                        Menyediakan hasil pertanian berkualitas, membangun website profesional,
                        menghadirkan layanan IT yang dapat diandalkan, serta membangun kemitraan
                        yang berkelanjutan dan saling menguntungkan.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="section-pad bg-white">
        <div class="page-shell">
            <x-section-heading
                kicker="Nilai Perusahaan"
                title="Prinsip yang Kami Junjung Tinggi"
            />

            <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @php
                    $companyValues = [
                        ['title' => 'Integritas', 'description' => 'Bekerja jujur dan bertanggung jawab.'],
                        ['title' => 'Kualitas', 'description' => 'Menjaga standar terbaik di setiap pekerjaan.'],
                        ['title' => 'Inovasi', 'description' => 'Terus belajar dan beradaptasi dengan perubahan.'],
                        ['title' => 'Kolaborasi', 'description' => 'Tumbuh bersama pelanggan dan mitra.'],
                    ];
                @endphp

                @foreach ($companyValues as $value)
                    <article class="value-card">
                        <span class="flex h-5 w-5 items-center justify-center text-brand">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </span>
                        <h3 class="mt-[10px] font-display text-[16px] font-semibold leading-6 text-ink">
                            {{ $value['title'] }}
                        </h3>
                        <p class="mt-3 text-[12px] leading-5 text-muted">
                            {{ $value['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
