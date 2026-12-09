@extends('layouts.admin')

@section('title', 'Dashboard Admin | PT Cibedug 3 Sejahtera')

@section('body')
    <x-admin-shell title="Dashboard" kicker="Ringkasan Sistem">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <span class="section-kicker">Ringkasan</span>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                    Selamat datang, Administrator
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-muted">
                    Pantau status konten dan kelola pembaruan situs dari sini.
                </p>
            </div>
            <a href="{{ route('admin.produk.index') }}#form-produk" class="btn-primary h-11 shrink-0 rounded-xl px-5">
                <span class="text-lg leading-none">+</span>
                Tambah Konten
            </a>
        </div>

        <div class="mt-7 grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">
            <article class="card p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-success-bg text-brand-dark">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Zm0 9 8.5-4.5M12 12 3.5 7.5M12 12v9"></path>
                        </svg>
                    </div>
                    <span class="inline-flex rounded-full bg-success-bg px-2.5 py-1 text-[11px] font-semibold text-brand-dark">
                        {{ $stats['produk']['aktif'] }} Data aktif
                    </span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Total Produk</p>
                <p class="mt-1 font-display text-3xl font-bold text-ink">{{ number_format($stats['produk']['total']) }}</p>
                <a href="{{ route('admin.produk.index') }}" class="card-link mt-4">Kelola produk <span aria-hidden="true">→</span></a>
            </article>

            <article class="card p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-info-bg text-info">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"></path>
                        </svg>
                    </div>
                    <span class="inline-flex rounded-full bg-info-bg px-2.5 py-1 text-[11px] font-semibold text-info">
                        {{ $stats['layanan']['aktif'] }} Data aktif
                    </span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Total Layanan</p>
                <p class="mt-1 font-display text-3xl font-bold text-ink">{{ number_format($stats['layanan']['total']) }}</p>
                <a href="{{ route('admin.layanan.index') }}" class="card-link mt-4">Kelola layanan <span aria-hidden="true">→</span></a>
            </article>

            <article class="card p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="7" width="18" height="13" rx="2" stroke-width="1.8"></rect>
                            <path stroke-linecap="round" stroke-width="1.8" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 5h18"></path>
                        </svg>
                    </div>
                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-800">
                        {{ $stats['portofolio']['publish'] }} Data aktif
                    </span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Total Portofolio</p>
                <p class="mt-1 font-display text-3xl font-bold text-ink">{{ number_format($stats['portofolio']['total']) }}</p>
                <a href="{{ route('admin.portofolio.index') }}" class="card-link mt-4">Kelola portofolio <span aria-hidden="true">→</span></a>
            </article>

            <article class="card p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3.5h8l4 4V20a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V5.5a2 2 0 0 1 2-2Zm8 0v5h5m-11 5h8m-8 3.5h8"></path>
                        </svg>
                    </div>
                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700">
                        {{ $stats['artikel']['publish'] }} Data aktif
                    </span>
                </div>
                <p class="mt-5 text-sm font-medium text-muted">Total Artikel</p>
                <p class="mt-1 font-display text-3xl font-bold text-ink">{{ number_format($stats['artikel']['total']) }}</p>
                <a href="{{ route('admin.artikel.index') }}" class="card-link mt-4">Kelola artikel <span aria-hidden="true">→</span></a>
            </article>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-12">
            <section class="card overflow-hidden xl:col-span-8">
                <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-ink">Aktivitas Terbaru</h2>
                        <p class="mt-1 text-xs text-muted">Perubahan konten dan pesan masuk yang tercatat di sistem.</p>
                    </div>
                    <a href="{{ route('admin.dashboard', $showAllActivities ? [] : ['aktivitas' => 'semua']) }}"
                        class="shrink-0 text-xs font-semibold text-brand hover:text-brand-dark">
                        {{ $showAllActivities ? 'Lihat terbaru' : 'Lihat semua' }}
                    </a>
                </div>

                <div class="divide-y divide-line px-5 sm:px-6">
                    @forelse ($recentActivities as $activity)
                        <div class="flex items-start justify-between gap-4 py-4">
                            <div class="flex min-w-0 items-start gap-3">
                                <span @class([
                                    'mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full',
                                    'bg-danger' => $activity->aksi === 'deleted',
                                    'bg-info' => $activity->aksi === 'exported',
                                    'bg-sidebar-active' => ! in_array($activity->aksi, ['deleted', 'exported'], true),
                                ])></span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $activity->keterangan }}</p>
                                    <p class="mt-1 text-xs text-muted">
                                        {{ $activity->modul }}
                                        @if ($activity->user)
                                            <span aria-hidden="true">·</span> {{ $activity->user->name }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <time class="shrink-0 pt-0.5 text-right text-xs text-muted">
                                {{ $activity->created_at?->diffForHumans() }}
                            </time>
                        </div>
                    @empty
                        <div class="py-12 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-mist text-muted">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l2.5 2.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                            </span>
                            <p class="mt-3 text-sm font-semibold text-ink">Belum ada aktivitas</p>
                            <p class="mt-1 text-xs text-muted">Aktivitas admin akan tampil di sini.</p>
                        </div>
                    @endforelse
                </div>

                @if ($showAllActivities)
                    <div class="border-t border-line px-5 py-3 sm:px-6">
                        {{ $recentActivities->links() }}
                    </div>
                @endif
            </section>

            <div class="space-y-6 xl:col-span-4">
                <section class="card p-5 sm:p-6">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-ink">Ringkasan Status Data</h2>
                        <p class="mt-1 text-xs text-muted">Status publikasi seluruh konten.</p>
                    </div>

                    <div class="mt-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2.5 text-sm text-forest">
                                <span class="h-2.5 w-2.5 rounded-full bg-brand"></span> Aktif
                            </span>
                            <span class="text-sm font-semibold text-ink">{{ number_format($statusSummary['aktif']) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2.5 text-sm text-forest">
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> Nonaktif
                            </span>
                            <span class="text-sm font-semibold text-ink">{{ number_format($statusSummary['nonaktif']) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2.5 text-sm text-forest">
                                <span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span> Draf
                            </span>
                            <span class="text-sm font-semibold text-ink">{{ number_format($statusSummary['draft']) }}</span>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-line pt-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-muted">Kategori Produk</p>
                        <div class="mt-3 space-y-2">
                            @forelse ($categorySummary as $category)
                                <div class="flex items-center justify-between gap-3 text-xs">
                                    <span class="truncate text-forest">{{ $category->nama }}</span>
                                    <span class="shrink-0 font-semibold text-ink">{{ $category->jumlah_produk }} produk</span>
                                </div>
                            @empty
                                <p class="text-xs text-muted">Belum ada kategori produk.</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl bg-sidebar p-5 text-white shadow-dialog sm:p-6">
                    <h2 class="font-display text-lg font-semibold">Aksi Cepat</h2>
                    <p class="mt-1 text-xs text-white/65">Kelola konten situs dengan cepat.</p>
                    <div class="mt-5 space-y-2.5">
                        <a href="{{ route('admin.produk.index') }}#form-produk"
                            class="flex h-11 items-center gap-3 rounded-xl bg-sidebar-active px-4 text-sm font-semibold text-white transition-colors hover:bg-brand">
                            <span class="text-lg leading-none">+</span> Tambah produk
                        </a>
                        <a href="{{ route('admin.artikel.index') }}#form-artikel"
                            class="flex h-11 items-center gap-3 rounded-xl bg-sidebar-active px-4 text-sm font-semibold text-white transition-colors hover:bg-brand">
                            <span class="text-lg leading-none">+</span> Tulis artikel
                        </a>
                        <a href="{{ route('admin.galeri.index') }}#form-galeri"
                            class="flex h-11 items-center gap-3 rounded-xl bg-sidebar-active px-4 text-sm font-semibold text-white transition-colors hover:bg-brand">
                            <span class="text-lg leading-none">+</span> Unggah galeri
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </x-admin-shell>
@endsection
