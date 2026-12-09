@extends('layouts.admin')

@section('title', 'Kelola Produk | Admin PT Cibedug 3 Sejahtera')

@section('body')
    <x-admin-shell title="Produk" kicker="Manajemen Katalog">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="font-display text-[24px] font-bold text-ink">Data Produk</h1>
                <p class="mt-1 text-[13px] text-muted">
                    Kelola katalog produk hasil pertanian dan solusi teknologi yang tampil pada halaman publik.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-admin-export-buttons
                    excelRoute="admin.produk.export.excel"
                    pdfRoute="admin.produk.export.pdf"
                    :query="array_filter($filters)"
                />
                <a href="{{ route('admin.produk.index') }}#form-produk" class="btn-primary h-10 px-4 text-[12px]">
                    + Tambah Produk
                </a>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[2fr_1fr]">
            {{-- Tabel Produk --}}
            <section class="card overflow-hidden">
                <form action="{{ route('admin.produk.index') }}" method="GET"
                    class="grid gap-3 border-b border-line p-4 sm:grid-cols-[1fr_170px_130px_auto]">
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="input h-10"
                        placeholder="Cari nama atau deskripsi produk...">

                    <select name="kategori_id" class="input h-10">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($filters['kategori_id'] === $category->id)>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="input h-10">
                        <option value="">Semua status</option>
                        <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary h-10 px-4 text-[12px]">Filter</button>
                        @if ($filters['q'] !== '' || $filters['kategori_id'] > 0 || $filters['status'] !== '')
                            <a href="{{ route('admin.produk.index') }}" class="btn-outline h-10 px-3 text-[12px]">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="bg-admin-header text-[11px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Produk</th>
                                <th class="px-4 py-3 font-semibold">Kategori</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Diperbarui</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($products as $product)
                                <tr class="hover:bg-mist/50">
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $product->gambar_url }}" alt="{{ $product->nama }}"
                                                class="h-12 w-12 shrink-0 rounded-xl border border-line object-cover">
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-ink">{{ $product->nama }}</p>
                                                <p class="mt-0.5 truncate text-xs text-muted">{{ $product->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="badge">{{ $product->kategori?->nama ?? '-' }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-admin-status-badge :status="$product->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-[12px] text-muted">
                                        {{ $product->updated_at?->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.produk.index', array_merge(array_filter($filters), ['edit' => $product->id])) }}#form-produk"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-info-bg text-info transition-colors hover:bg-info hover:text-white"
                                                aria-label="Edit {{ $product->nama }}" title="Edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"></path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.produk.destroy', $product) }}" method="POST"
                                                data-confirm-delete="produk {{ $product->nama }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-danger-bg text-danger transition-colors hover:bg-danger hover:text-white"
                                                    aria-label="Hapus produk {{ $product->nama }}" title="Hapus">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center">
                                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-mist text-muted">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Zm0 9 8.5-4.5M12 12 3.5 7.5M12 12v9"></path>
                                            </svg>
                                        </span>
                                        <p class="mt-3 text-sm font-semibold text-ink">Belum ada data</p>
                                        <p class="mt-1 text-xs text-muted">Data produk belum tersedia.</p>
                                        <a href="{{ route('admin.produk.index') }}#form-produk" class="btn-primary mt-4 h-9 rounded-lg px-4 text-xs">+ Tambah Produk</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($products->total() > 0)
                    <div class="flex flex-col gap-3 border-t border-line px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-muted">
                            Menampilkan {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} data
                        </p>
                        @if ($products->hasPages())
                            {{ $products->links() }}
                        @endif
                    </div>
                @endif
            </section>

            {{-- Form Panel Kanan --}}
            <aside id="form-produk" class="card h-fit p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="section-kicker">{{ $editingProduct ? 'Edit Data' : 'Tambah Data' }}</span>
                        <h2 class="mt-1 font-display text-lg font-semibold text-ink">
                            {{ $editingProduct ? 'Edit Produk' : 'Produk' }}
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-muted">
                            {{ $editingProduct ? 'Perbarui informasi produk dan gambar.' : 'Tambahkan produk untuk ditampilkan di situs.' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.produk.index') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-muted transition-colors hover:bg-mist hover:text-ink" aria-label="Tutup form produk">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"></path>
                        </svg>
                    </a>
                </div>

                <form action="{{ $editingProduct ? route('admin.produk.update', $editingProduct) : route('admin.produk.store') }}"
                    method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    @if ($editingProduct)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="nama" class="field-label">Nama Produk</label>
                        <input id="nama" name="nama" type="text"
                            value="{{ old('nama', $editingProduct?->nama) }}"
                            class="input @error('nama') border-danger @enderror"
                            placeholder="Contoh: Beras Premium" required>
                        <x-admin-field-error name="nama" />
                    </div>

                    <div>
                        <label for="kategori_id" class="field-label">Kategori Produk</label>
                        <select id="kategori_id" name="kategori_id" class="input @error('kategori_id') border-danger @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string) old('kategori_id', $editingProduct?->kategori_id) === (string) $category->id)>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                        <x-admin-field-error name="kategori_id" />
                    </div>

                    <div>
                        <label for="deskripsi" class="field-label">Deskripsi Produk</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                            class="input h-auto py-2.5 @error('deskripsi') border-danger @enderror"
                            placeholder="Tulis spesifikasi dan keunggulan produk..." required>{{ old('deskripsi', $editingProduct?->deskripsi) }}</textarea>
                        <x-admin-field-error name="deskripsi" />
                    </div>

                    <x-admin-image-upload id="gambar" label="Gambar Produk" preview-id="produk-preview"
                        :preview-url="$editingProduct?->gambar_url" />

                    <x-admin-status-toggle id="status" label="Status publikasi"
                        description="Aktifkan agar produk tampil di situs."
                        :value="old('status', $editingProduct?->status ?? 'aktif')"
                        active-value="aktif" inactive-value="nonaktif"
                        active-label="Aktif" inactive-label="Nonaktif" />

                    <div class="flex items-center gap-2 pt-2">
                        <a href="{{ route('admin.produk.index') }}" class="btn-outline h-11 flex-1 text-sm">Batal</a>
                        <button type="submit" class="btn-primary h-11 flex-1 text-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h12l3 3v13H4V5a1 1 0 0 1 1-1Zm3 0v5h8V4m-8 16v-7h8v7"></path>
                            </svg>
                            Simpan Data
                        </button>
                    </div>
                </form>
            </aside>
        </div>
    </x-admin-shell>
@endsection
