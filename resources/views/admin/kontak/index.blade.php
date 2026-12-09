@extends('layouts.admin')

@section('title', 'Pesan Kontak | Admin PT Cibedug 3 Sejahtera')

@section('body')
    <x-admin-shell title="Pesan Kontak" kicker="Komunikasi Pengunjung">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="font-display text-[24px] font-bold text-ink">Pesan Kontak Pengunjung</h1>
                <p class="mt-1 text-[13px] text-muted">
                    Tinjau pesan, pertanyaan layanan, dan permintaan penawaran dari pengunjung website.
                </p>
            </div>

            <x-admin-export-buttons
                excelRoute="admin.kontak.export.excel"
                pdfRoute="admin.kontak.export.pdf"
                :query="array_filter($filters)"
            />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.45fr_1fr]">
            {{-- Daftar Pesan --}}
            <section class="card overflow-hidden">
                <form action="{{ route('admin.kontak.index') }}" method="GET"
                    class="grid gap-3 border-b border-line p-4 sm:grid-cols-[1fr_150px_auto]">
                    <input type="search" name="q" value="{{ $filters['q'] }}" class="input h-10"
                        placeholder="Cari pengirim, email, subjek, atau pesan...">

                    <select name="status" class="input h-10">
                        <option value="">Semua status</option>
                        <option value="baru" @selected($filters['status'] === 'baru')>Baru</option>
                        <option value="dibaca" @selected($filters['status'] === 'dibaca')>Dibaca</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary h-10 px-4 text-[12px]">Filter</button>
                        @if ($filters['q'] !== '' || $filters['status'] !== '')
                            <a href="{{ route('admin.kontak.index') }}" class="btn-outline h-10 px-3 text-[12px]">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="bg-mist text-[11px] uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Pengirim</th>
                                <th class="px-4 py-3 font-semibold">Subjek &amp; Pesan</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Tanggal</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($messages as $message)
                                <tr class="hover:bg-mist/50">
                                    <td class="px-4 py-3.5">
                                        <p class="font-semibold text-ink">{{ $message->nama }}</p>
                                        <p class="text-[11px] text-muted">{{ $message->email }}</p>
                                        @if ($message->no_hp)
                                            <p class="text-[11px] text-muted">{{ $message->no_hp }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <p class="font-medium text-ink">{{ $message->subjek ?: 'Tanpa subjek' }}</p>
                                        <p class="mt-0.5 line-clamp-1 text-[11px] text-muted">{{ $message->pesan }}</p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-admin-status-badge :status="$message->status" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-[12px] text-muted">
                                        {{ $message->created_at?->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.kontak.index', array_merge(array_filter($filters), ['lihat' => $message->id])) }}"
                                                class="btn-outline h-8 px-3 text-[11px]">
                                                Lihat
                                            </a>
                                            <form action="{{ route('admin.kontak.destroy', $message) }}" method="POST"
                                                data-confirm-delete="pesan dari {{ $message->nama }}">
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
                                    <td colspan="5" class="px-4 py-8 text-center text-muted">
                                        Belum ada pesan kontak yang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($messages->hasPages())
                    <div class="border-t border-line px-4 py-3">
                        {{ $messages->links() }}
                    </div>
                @endif
            </section>

            {{-- Detail Pesan Panel Kanan --}}
            <aside class="card h-fit p-6">
                <span class="section-kicker">Detail Pesan</span>
                @if ($selectedMessage)
                    <div class="mt-2 flex items-start justify-between gap-3">
                        <h2 class="font-display text-[18px] font-semibold text-ink">
                            {{ $selectedMessage->subjek ?: 'Pesan Pengunjung' }}
                        </h2>
                        <x-admin-status-badge :status="$selectedMessage->status" />
                    </div>

                    <dl class="mt-4 space-y-2 rounded-lg border border-line bg-mist p-4 text-[12px]">
                        <div class="flex justify-between gap-2">
                            <dt class="text-muted">Pengirim</dt>
                            <dd class="font-semibold text-ink">{{ $selectedMessage->nama }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-muted">Email</dt>
                            <dd class="text-forest">{{ $selectedMessage->email }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-muted">No. HP</dt>
                            <dd class="text-forest">{{ $selectedMessage->no_hp ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-muted">Diterima</dt>
                            <dd class="text-muted">{{ $selectedMessage->created_at?->format('d M Y, H:i') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4">
                        <p class="field-label">Isi Pesan</p>
                        <div class="rounded-lg border border-line bg-white p-4 text-[13px] leading-6 text-forest whitespace-pre-line">{{ $selectedMessage->pesan }}</div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        @if ($selectedMessage->status !== 'dibaca')
                            <form action="{{ route('admin.kontak.read', $selectedMessage) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-primary h-10 w-full text-[12px]">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endif
                        <a href="mailto:{{ $selectedMessage->email }}?subject=Re: {{ rawurlencode($selectedMessage->subjek ?? 'Informasi PT Cibedug 3 Sejahtera') }}"
                            class="btn-outline h-10 flex-1 text-[12px]">
                            Balas via Email
                        </a>
                    </div>
                @else
                    <h2 class="mt-1 font-display text-[18px] font-semibold text-ink">Pilih Pesan</h2>
                    <p class="mt-2 text-[13px] leading-6 text-muted">
                        Klik tombol <strong>Lihat</strong> pada salah satu baris di tabel sebelah kiri untuk membaca isi lengkap pesan dari pengunjung.
                    </p>
                @endif
            </aside>
        </div>
    </x-admin-shell>
@endsection
