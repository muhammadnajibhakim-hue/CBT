@extends('layouts.admin')

@section('title', 'Kelola Kategori Produk | Admin PT Cibedug 3 Sejahtera')

@section('body')
    <x-admin-shell title="Kategori Produk" kicker="Master Data">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="font-display text-[24px] font-bold text-ink">Data Kategori Produk</h1>
                <p class="mt-1 text-[13px] text-muted">
                    Kelola kategori produk hasil pertanian dan teknologi. Kolom jumlah produk diperbarui otomatis oleh SQL Trigger.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-admin-export-buttons
                    excelRoute="admin.kategori-produk.export.excel"
                    pdfRoute="admin.kategori-produk.export.pdf"
                    :query="array_filter($filters)"
                />
                <a href="{{ route('admin.kategori-produk.index') }}#form-kategori" class="btn-primary h-10 px-4 text-[12px]">
                    + Tambah Kategori
                </a>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.45fr_1fr]">
            {{-- Tabel Kategori --}}
            <section class="card overflow-hidden">
                <form action="{{ route('admin.kategori-produk.index') }}" method="GET"
                    class="flex flex-col gap-3 border-b border-line p-4 sm:flex-row">
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="input h-10 flex-1"
                        placeholder="Cari nama kategori...">
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary h-10 px-4 text-[12px]">Cari</button>
                        @if ($filters['q'] !== '')
                            <a href="{{ route('admin.kategori-produk.index') }}" class="btn-outline h-10 px-3 text-[12px]">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="bg-mist text-[11px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Nama Kategori</th>
                                <th class="px-4 py-3 font-semibold">Slug</th>
                                <th class="px-4 py-3 font-semibold">Jumlah Produk</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-mist/50">
                                    <td class="px-4 py-3.5 font-semibold text-ink">{{ $category->nama }}</td>
                                    <td class="px-4 py-3.5 text-[12px] text-muted">{{ $category->slug }}</td>
                                    <td class="px-4 py-3.5">
                                        <span class="badge">{{ $category->jumlah_produk }} produk</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.kategori-produk.index', array_merge($filters, ['edit' => $category->id])) }}#form-kategori"
                                                class="btn-outline h-8 px-3 text-[11px]">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.kategori-produk.destroy', $category) }}" method="POST"
                                                data-confirm-delete="kategori {{ $category->nama }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex h-8 items-center rounded-lg border border-danger/25 px-3 text-[11px] font-semibold text-danger transition-colors hover:bg-danger-bg">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-muted">
                                        Belum ada kategori produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="border-t border-line px-4 py-3">
                        {{ $categories->links() }}
                    </div>
                @endif
            </section>

            {{-- Form Panel Kanan --}}
            <aside id="form-kategori" class="card h-fit p-6">
                <span class="section-kicker">{{ $editingCategory ? 'Mode Edit' : 'Tambah Data' }}</span>
                <h2 class="mt-1 font-display text-[18px] font-semibold text-ink">
                    {{ $editingCategory ? 'Edit Kategori Produk' : 'Form Kategori Produk' }}
                </h2>
                <p class="mt-1 text-[12px] text-muted">
                    {{ $editingCategory ? 'Perbarui nama kategori yang dipilih.' : 'Tambahkan kategori baru untuk mengelompokkan produk.' }}
                </p>

                <form action="{{ $editingCategory ? route('admin.kategori-produk.update', $editingCategory) : route('admin.kategori-produk.store') }}"
                    method="POST" class="mt-5 space-y-4">
                    @csrf
                    @if ($editingCategory)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="nama" class="field-label">Nama Kategori</label>
                        <input id="nama" name="nama" type="text"
                            value="{{ old('nama', $editingCategory?->nama) }}"
                            class="input @error('nama') border-danger @enderror"
                            placeholder="Contoh: Pertanian" required>
                        @error('nama')
                            <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <button type="submit" class="btn-primary h-10 flex-1 text-[12px]">
                            {{ $editingCategory ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                        </button>
                        <a href="{{ route('admin.kategori-produk.index') }}" class="btn-outline h-10 px-4 text-[12px]">
                            {{ $editingCategory ? 'Batal' : 'Reset' }}
                        </a>
                    </div>
                </form>
            </aside>
        </div>
    </x-admin-shell>
@endsection
