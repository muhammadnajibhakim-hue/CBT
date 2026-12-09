@extends('layouts.admin')

@section('title', 'Kelola Artikel | Admin PT Cibedug 3 Sejahtera')

@section('body')
    <x-admin-shell title="Artikel" kicker="Manajemen Publikasi">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="font-display text-[24px] font-bold text-ink">Data Artikel</h1>
                <p class="mt-1 text-[13px] text-muted">
                    Tulis dan kelola berita serta artikel edukatif seputar pertanian, web, dan IT.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-admin-export-buttons
                    excelRoute="admin.artikel.export.excel"
                    pdfRoute="admin.artikel.export.pdf"
                    :query="array_filter($filters)"
                />
                <a href="{{ route('admin.artikel.index') }}#form-artikel" class="btn-primary h-10 px-4 text-[12px]">
                    + Tambah Artikel
                </a>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[2fr_1fr]">
            {{-- Tabel Artikel --}}
            <section class="card overflow-hidden">
                <form action="{{ route('admin.artikel.index') }}" method="GET"
                    class="grid gap-3 border-b border-line p-4 sm:grid-cols-[1fr_160px_130px_auto]">
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="input h-10"
                        placeholder="Cari judul atau isi artikel...">

                    <select name="kategori" class="input h-10">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($filters['kategori'] === $category)>{{ $category }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="input h-10">
                        <option value="">Semua status</option>
                        <option value="publish" @selected($filters['status'] === 'publish')>Publish</option>
                        <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary h-10 px-4 text-[12px]">Filter</button>
                        @if ($filters['q'] !== '' || $filters['kategori'] !== '' || $filters['status'] !== '')
                            <a href="{{ route('admin.artikel.index') }}" class="btn-outline h-10 px-3 text-[12px]">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="bg-admin-header text-[11px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Artikel</th>
                                <th class="px-4 py-3 font-semibold">Kategori</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Diperbarui</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($articles as $article)
                                <tr class="hover:bg-mist/50">
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                                                class="h-12 w-12 shrink-0 rounded-xl border border-line object-cover">
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-ink">{{ $article->judul }}</p>
                                                <p class="mt-0.5 truncate text-xs text-muted">{{ $article->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="badge">{{ $article->kategori }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-admin-status-badge :status="$article->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-xs text-muted">
                                        {{ $article->updated_at?->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.artikel.index', array_merge(array_filter($filters), ['edit' => $article->id])) }}#form-artikel"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-info-bg text-info transition-colors hover:bg-info hover:text-white"
                                                aria-label="Edit {{ $article->judul }}" title="Edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"></path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.artikel.destroy', $article) }}" method="POST"
                                                data-confirm-delete="artikel {{ $article->judul }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-danger-bg text-danger transition-colors hover:bg-danger hover:text-white"
                                                    aria-label="Hapus artikel {{ $article->judul }}" title="Hapus">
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
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3.5h8l4 4V20a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V5.5a2 2 0 0 1 2-2Zm8 0v5h5m-11 5h8m-8 3.5h8"></path>
                                            </svg>
                                        </span>
                                        <p class="mt-3 text-sm font-semibold text-ink">Belum ada data</p>
                                        <p class="mt-1 text-xs text-muted">Data artikel belum tersedia.</p>
                                        <a href="{{ route('admin.artikel.index') }}#form-artikel" class="btn-primary mt-4 h-9 rounded-lg px-4 text-xs">+ Tambah Artikel</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($articles->total() > 0)
                    <div class="flex flex-col gap-3 border-t border-line px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-muted">
                            Menampilkan {{ $articles->firstItem() ?? 0 }}-{{ $articles->lastItem() ?? 0 }} dari {{ $articles->total() }} data
                        </p>
                        @if ($articles->hasPages())
                            {{ $articles->links() }}
                        @endif
                    </div>
                @endif
            </section>

            {{-- Form Panel Kanan --}}
            <aside id="form-artikel" class="card h-fit p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="section-kicker">{{ $editingArticle ? 'Edit Data' : 'Tambah Data' }}</span>
                        <h2 class="mt-1 font-display text-lg font-semibold text-ink">
                            {{ $editingArticle ? 'Edit Artikel' : 'Artikel' }}
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-muted">
                            {{ $editingArticle ? 'Perbarui informasi artikel.' : 'Tulis artikel baru untuk situs.' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.artikel.index') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-muted transition-colors hover:bg-mist hover:text-ink" aria-label="Tutup form artikel">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"></path>
                        </svg>
                    </a>
                </div>

                <form action="{{ $editingArticle ? route('admin.artikel.update', $editingArticle) : route('admin.artikel.store') }}"
                    method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    @if ($editingArticle)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="judul" class="field-label">Judul Artikel</label>
                        <input id="judul" name="judul" type="text"
                            value="{{ old('judul', $editingArticle?->judul) }}"
                            class="input @error('judul') border-danger @enderror"
                            placeholder="Contoh: Tips Memilih Benih Berkualitas" required>
                        <x-admin-field-error name="judul" />
                    </div>

                    <div>
                        <label for="kategori" class="field-label">Kategori</label>
                        <select id="kategori" name="kategori" class="input @error('kategori') border-danger @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories->merge(collect(['Pertanian', 'Website', 'IT Services']))->unique()->sort() as $category)
                                <option value="{{ $category }}" @selected(old('kategori', $editingArticle?->kategori) === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                        <x-admin-field-error name="kategori" />
                    </div>

                    <div>
                        <label for="isi" class="field-label">Isi Artikel</label>
                        <textarea id="isi" name="isi" rows="6"
                            class="input h-auto py-2.5 @error('isi') border-danger @enderror"
                            placeholder="Tulis isi lengkap artikel..." required>{{ old('isi', $editingArticle?->isi) }}</textarea>
                        <x-admin-field-error name="isi" />
                    </div>

                    <x-admin-image-upload id="gambar" label="Gambar Sampul" preview-id="artikel-preview"
                        :preview-url="$editingArticle?->gambar_url" />

                    <x-admin-status-toggle id="status" label="Status publikasi"
                        description="Aktifkan agar artikel tampil di situs."
                        :value="old('status', $editingArticle?->status ?? 'publish')"
                        active-value="publish" inactive-value="draft"
                        active-label="Publish" inactive-label="Draf" />

                    <div class="flex items-center gap-2 pt-2">
                        <a href="{{ route('admin.artikel.index') }}" class="btn-outline h-11 flex-1 text-sm">Batal</a>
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
