@extends('layouts.admin')

@section('title', 'Kelola Portofolio | Admin PT Cibedug 3 Sejahtera')

@section('body')
    <x-admin-shell title="Portofolio" kicker="Manajemen Proyek">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="font-display text-[24px] font-bold text-ink">Data Portofolio</h1>
                <p class="mt-1 text-[13px] text-muted">
                    Kelola dokumentasi proyek pertanian, website, dan layanan IT yang pernah dikerjakan perusahaan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-admin-export-buttons
                    excelRoute="admin.portofolio.export.excel"
                    pdfRoute="admin.portofolio.export.pdf"
                    :query="array_filter($filters)"
                />
                <a href="{{ route('admin.portofolio.index') }}#form-portofolio" class="btn-primary h-10 px-4 text-[12px]">
                    + Tambah Portofolio
                </a>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[2fr_1fr]">
            {{-- Tabel Portofolio --}}
            <section class="card overflow-hidden">
                <form action="{{ route('admin.portofolio.index') }}" method="GET"
                    class="grid gap-3 border-b border-line p-4 sm:grid-cols-[1fr_160px_130px_auto]">
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="input h-10"
                        placeholder="Cari judul atau deskripsi proyek...">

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
                            <a href="{{ route('admin.portofolio.index') }}" class="btn-outline h-10 px-3 text-[12px]">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="bg-admin-header text-[11px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Proyek</th>
                                <th class="px-4 py-3 font-semibold">Kategori</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Diperbarui</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($portfolios as $portfolio)
                                <tr class="hover:bg-mist/50">
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $portfolio->gambar_url }}" alt="{{ $portfolio->judul }}"
                                                class="h-12 w-12 shrink-0 rounded-xl border border-line object-cover">
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-ink">{{ $portfolio->judul }}</p>
                                                <p class="mt-0.5 truncate text-xs text-muted">{{ $portfolio->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="badge">{{ $portfolio->kategori }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-admin-status-badge :status="$portfolio->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-[12px] text-muted">
                                        {{ $portfolio->updated_at?->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.portofolio.index', array_merge(array_filter($filters), ['edit' => $portfolio->id])) }}#form-portofolio"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-info-bg text-info transition-colors hover:bg-info hover:text-white"
                                                aria-label="Edit {{ $portfolio->judul }}" title="Edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"></path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.portofolio.destroy', $portfolio) }}" method="POST"
                                                data-confirm-delete="portofolio {{ $portfolio->judul }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-danger-bg text-danger transition-colors hover:bg-danger hover:text-white"
                                                    aria-label="Hapus portofolio {{ $portfolio->judul }}" title="Hapus">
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
                                                <rect x="3" y="7" width="18" height="13" rx="2" stroke-width="1.8"></rect>
                                                <path stroke-linecap="round" stroke-width="1.8" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 5h18"></path>
                                            </svg>
                                        </span>
                                        <p class="mt-3 text-sm font-semibold text-ink">Belum ada data</p>
                                        <p class="mt-1 text-xs text-muted">Data portofolio belum tersedia.</p>
                                        <a href="{{ route('admin.portofolio.index') }}#form-portofolio" class="btn-primary mt-4 h-9 rounded-lg px-4 text-xs">+ Tambah Portofolio</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($portfolios->total() > 0)
                    <div class="flex flex-col gap-3 border-t border-line px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-muted">
                            Menampilkan {{ $portfolios->firstItem() ?? 0 }}-{{ $portfolios->lastItem() ?? 0 }} dari {{ $portfolios->total() }} data
                        </p>
                        @if ($portfolios->hasPages())
                            {{ $portfolios->links() }}
                        @endif
                    </div>
                @endif
            </section>

            {{-- Form Panel Kanan --}}
            <aside id="form-portofolio" class="card h-fit p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="section-kicker">{{ $editingPortfolio ? 'Edit Data' : 'Tambah Data' }}</span>
                        <h2 class="mt-1 font-display text-lg font-semibold text-ink">
                            {{ $editingPortfolio ? 'Edit Portofolio' : 'Portofolio' }}
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-muted">
                            {{ $editingPortfolio ? 'Perbarui informasi proyek.' : 'Tambahkan proyek ke etalase portofolio.' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.portofolio.index') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-muted transition-colors hover:bg-mist hover:text-ink" aria-label="Tutup form portofolio">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"></path>
                        </svg>
                    </a>
                </div>

                <form action="{{ $editingPortfolio ? route('admin.portofolio.update', $editingPortfolio) : route('admin.portofolio.store') }}"
                    method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    @if ($editingPortfolio)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="judul" class="field-label">Judul Proyek</label>
                        <input id="judul" name="judul" type="text"
                            value="{{ old('judul', $editingPortfolio?->judul) }}"
                            class="input @error('judul') border-danger @enderror"
                            placeholder="Contoh: Website Toko Pertanian" required>
                        <x-admin-field-error name="judul" />
                    </div>

                    <div>
                        <label for="kategori" class="field-label">Kategori</label>
                        <select id="kategori" name="kategori" class="input @error('kategori') border-danger @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories->merge(collect(['Pertanian', 'Website', 'IT Services']))->unique()->sort() as $category)
                                <option value="{{ $category }}" @selected(old('kategori', $editingPortfolio?->kategori) === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                        <x-admin-field-error name="kategori" />
                    </div>

                    <div>
                        <label for="link" class="field-label">Tautan Proyek (Opsional)</label>
                        <input id="link" name="link" type="url"
                            value="{{ old('link', $editingPortfolio?->link) }}"
                            class="input @error('link') border-danger @enderror"
                            placeholder="https://contoh-proyek.co.id">
                        <x-admin-field-error name="link" />
                    </div>

                    <div>
                        <label for="deskripsi" class="field-label">Deskripsi Proyek</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                            class="input h-auto py-2.5 @error('deskripsi') border-danger @enderror"
                            placeholder="Jelaskan lingkup pekerjaan, teknologi, dan hasil proyek..." required>{{ old('deskripsi', $editingPortfolio?->deskripsi) }}</textarea>
                        <x-admin-field-error name="deskripsi" />
                    </div>

                    <x-admin-image-upload id="gambar" label="Gambar Proyek" preview-id="portofolio-preview"
                        :preview-url="$editingPortfolio?->gambar_url" />

                    <x-admin-status-toggle id="status" label="Status publikasi"
                        description="Aktifkan agar portofolio tampil di situs."
                        :value="old('status', $editingPortfolio?->status ?? 'publish')"
                        active-value="publish" inactive-value="draft"
                        active-label="Publish" inactive-label="Draf" />

                    <div class="flex items-center gap-2 pt-2">
                        <a href="{{ route('admin.portofolio.index') }}" class="btn-outline h-11 flex-1 text-sm">Batal</a>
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
