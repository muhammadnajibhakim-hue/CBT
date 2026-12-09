@extends('layouts.admin')

@section('title', 'Kelola Layanan | Admin PT Cibedug 3 Sejahtera')

@section('body')
    <x-admin-shell title="Layanan" kicker="Manajemen Layanan">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="font-display text-[24px] font-bold text-ink">Data Layanan</h1>
                <p class="mt-1 text-[13px] text-muted">
                    Kelola layanan Distributor Hasil Pertanian, Web Development, dan IT Services perusahaan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-admin-export-buttons
                    excelRoute="admin.layanan.export.excel"
                    pdfRoute="admin.layanan.export.pdf"
                    :query="array_filter($filters)"
                />
                <a href="{{ route('admin.layanan.index') }}#form-layanan" class="btn-primary h-10 px-4 text-[12px]">
                    + Tambah Layanan
                </a>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[2fr_1fr]">
            {{-- Tabel Layanan --}}
            <section class="card overflow-hidden">
                <form action="{{ route('admin.layanan.index') }}" method="GET"
                    class="grid gap-3 border-b border-line p-4 sm:grid-cols-[1fr_160px_130px_auto]">
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="input h-10"
                        placeholder="Cari nama atau deskripsi layanan...">

                    <select name="kategori" class="input h-10">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($filters['kategori'] === $category)>{{ $category }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="input h-10">
                        <option value="">Semua status</option>
                        <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary h-10 px-4 text-[12px]">Filter</button>
                        @if ($filters['q'] !== '' || $filters['kategori'] !== '' || $filters['status'] !== '')
                            <a href="{{ route('admin.layanan.index') }}" class="btn-outline h-10 px-3 text-[12px]">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="bg-admin-header text-[11px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Layanan</th>
                                <th class="px-4 py-3 font-semibold">Kategori</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Diperbarui</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($services as $service)
                                <tr class="hover:bg-mist/50">
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $service->gambar_url }}" alt="{{ $service->nama }}"
                                                class="h-12 w-12 shrink-0 rounded-xl border border-line object-cover">
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-ink">{{ $service->nama }}</p>
                                                <p class="mt-0.5 line-clamp-1 text-[11px] text-muted">{{ $service->deskripsi }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="badge">{{ $service->kategori }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-admin-status-badge :status="$service->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-xs text-muted">
                                        {{ $service->updated_at?->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.layanan.index', array_merge(array_filter($filters), ['edit' => $service->id])) }}#form-layanan"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-info-bg text-info transition-colors hover:bg-info hover:text-white"
                                                aria-label="Edit {{ $service->nama }}" title="Edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"></path>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.layanan.destroy', $service) }}" method="POST"
                                                data-confirm-delete="layanan {{ $service->nama }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-danger-bg text-danger transition-colors hover:bg-danger hover:text-white"
                                                    aria-label="Hapus layanan {{ $service->nama }}" title="Hapus">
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
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"></path>
                                            </svg>
                                        </span>
                                        <p class="mt-3 text-sm font-semibold text-ink">Belum ada data</p>
                                        <p class="mt-1 text-xs text-muted">Data layanan belum tersedia.</p>
                                        <a href="{{ route('admin.layanan.index') }}#form-layanan" class="btn-primary mt-4 h-9 rounded-lg px-4 text-xs">+ Tambah Layanan</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($services->total() > 0)
                    <div class="flex flex-col gap-3 border-t border-line px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-muted">
                            Menampilkan {{ $services->firstItem() ?? 0 }}-{{ $services->lastItem() ?? 0 }} dari {{ $services->total() }} data
                        </p>
                        @if ($services->hasPages())
                            {{ $services->links() }}
                        @endif
                    </div>
                @endif
            </section>

            {{-- Form Panel Kanan --}}
            <aside id="form-layanan" class="card h-fit p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="section-kicker">{{ $editingService ? 'Edit Data' : 'Tambah Data' }}</span>
                        <h2 class="mt-1 font-display text-lg font-semibold text-ink">
                            {{ $editingService ? 'Edit Layanan' : 'Layanan' }}
                        </h2>
                        <p class="mt-1 text-xs leading-5 text-muted">
                            {{ $editingService ? 'Perbarui informasi layanan.' : 'Tambahkan layanan perusahaan.' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.layanan.index') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-muted transition-colors hover:bg-mist hover:text-ink" aria-label="Tutup form layanan">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"></path>
                        </svg>
                    </a>
                </div>

                <form action="{{ $editingService ? route('admin.layanan.update', $editingService) : route('admin.layanan.store') }}"
                    method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    @if ($editingService)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="nama" class="field-label">Nama Layanan</label>
                        <input id="nama" name="nama" type="text"
                            value="{{ old('nama', $editingService?->nama) }}"
                            class="input @error('nama') border-danger @enderror"
                            placeholder="Contoh: Web Development" required>
                        <x-admin-field-error name="nama" />
                    </div>

                    <div>
                        <label for="kategori" class="field-label">Jenis Layanan</label>
                        <select id="kategori" name="kategori" class="input @error('kategori') border-danger @enderror" required>
                            <option value="">Pilih jenis layanan</option>
                            @foreach ($categories->merge(collect(['Pertanian', 'Web Development', 'IT Services']))->unique()->sort() as $category)
                                <option value="{{ $category }}" @selected(old('kategori', $editingService?->kategori) === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                        <x-admin-field-error name="kategori" />
                    </div>

                    <div>
                        <label for="icon" class="field-label">Ikon Layanan</label>
                        <select id="icon" name="icon" class="input @error('icon') border-danger @enderror">
                            <option value="wheat.svg" @selected(old('icon', $editingService?->icon) === 'wheat.svg')>Pertanian (wheat.svg)</option>
                            <option value="code.svg" @selected(old('icon', $editingService?->icon) === 'code.svg')>Web Development (code.svg)</option>
                            <option value="server-cog.svg" @selected(old('icon', $editingService?->icon) === 'server-cog.svg')>IT Services (server-cog.svg)</option>
                            <option value="sprout.svg" @selected(old('icon', $editingService?->icon) === 'sprout.svg')>Agribisnis (sprout.svg)</option>
                        </select>
                        <x-admin-field-error name="icon" />
                    </div>

                    <div>
                        <label for="deskripsi" class="field-label">Deskripsi Layanan</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                            class="input h-auto py-2.5 @error('deskripsi') border-danger @enderror"
                            placeholder="Jelaskan cakupan layanan dan manfaat untuk klien..." required>{{ old('deskripsi', $editingService?->deskripsi) }}</textarea>
                        <x-admin-field-error name="deskripsi" />
                    </div>

                    <x-admin-image-upload id="gambar" label="Gambar Layanan" preview-id="layanan-preview"
                        :preview-url="$editingService?->gambar_url" />

                    <x-admin-status-toggle id="status" label="Status publikasi"
                        description="Aktifkan agar layanan tampil di situs."
                        :value="old('status', $editingService?->status ?? 'aktif')"
                        active-value="aktif" inactive-value="nonaktif"
                        active-label="Aktif" inactive-label="Nonaktif" />

                    <div class="flex items-center gap-2 pt-2">
                        <a href="{{ route('admin.layanan.index') }}" class="btn-outline h-11 flex-1 text-sm">Batal</a>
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
