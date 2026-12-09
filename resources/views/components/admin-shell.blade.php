@props([
    'title' => 'Dashboard',
    'kicker' => 'Admin Panel',
    'unreadKontakCount' => 0,
])

@php
    $admin = auth()->user();
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Produk', 'route' => 'admin.produk.index', 'active' => 'admin.produk.*', 'icon' => 'product'],
        ['label' => 'Layanan', 'route' => 'admin.layanan.index', 'active' => 'admin.layanan.*', 'icon' => 'layers'],
        ['label' => 'Portofolio', 'route' => 'admin.portofolio.index', 'active' => 'admin.portofolio.*', 'icon' => 'briefcase'],
        ['label' => 'Artikel', 'route' => 'admin.artikel.index', 'active' => 'admin.artikel.*', 'icon' => 'article'],
        ['label' => 'Galeri', 'route' => 'admin.galeri.index', 'active' => 'admin.galeri.*', 'icon' => 'gallery'],
    ];
    $otherNavItems = [
        ['label' => 'Kategori Produk', 'route' => 'admin.kategori-produk.index', 'active' => 'admin.kategori-produk.*', 'icon' => 'category'],
        ['label' => 'Pesan Kontak', 'route' => 'admin.kontak.index', 'active' => 'admin.kontak.*', 'icon' => 'contact', 'badge' => $unreadKontakCount],
    ];
    $adminInitials = collect(preg_split('/\s+/', trim((string) $admin->name)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="admin-shell min-h-screen bg-mist">
    {{-- Desktop Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-[268px] flex-col overflow-y-auto bg-sidebar px-5 py-7 text-white lg:flex">
        <a href="{{ route('admin.dashboard') }}" class="px-1">
            <x-brand dark />
        </a>

        <p class="mt-9 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-soft">
            Menu Utama
        </p>

        <nav class="mt-3 space-y-1" aria-label="Navigasi Admin">
            @foreach ($navItems as $item)
                <x-admin-navigation-link
                    :label="$item['label']"
                    :route="$item['route']"
                    :active="$item['active']"
                    :icon="$item['icon']" />
            @endforeach
        </nav>

        <p class="mt-8 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-soft">
            Lainnya
        </p>
        <nav class="mt-3 space-y-1" aria-label="Menu lainnya">
            @foreach ($otherNavItems as $item)
                <x-admin-navigation-link
                    :label="$item['label']"
                    :route="$item['route']"
                    :active="$item['active']"
                    :icon="$item['icon']"
                    :badge="$item['badge'] ?? 0" />
            @endforeach
        </nav>

        <div class="mt-auto space-y-2 pt-6">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
                class="flex h-11 w-full items-center gap-3 rounded-xl border border-white/15 px-3 text-sm font-medium text-brand-soft transition-colors hover:bg-white/10 hover:text-white">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                Lihat Situs
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex h-11 w-full items-center gap-3 rounded-xl border border-white/15 px-3 text-sm font-medium text-brand-soft transition-colors hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Drawer --}}
    <div id="admin-mobile-drawer" class="fixed inset-0 z-50 hidden lg:hidden" role="dialog" aria-modal="true" aria-label="Menu Admin">
        <div class="fixed inset-0 bg-ink/50" onclick="document.getElementById('admin-mobile-drawer').classList.add('hidden')"></div>
        <aside class="relative flex h-full w-[268px] flex-col overflow-y-auto bg-sidebar px-5 py-7 text-white shadow-xl">
            <div class="flex items-center justify-between">
                <x-brand dark />
                <button id="admin-sidebar-close" type="button" class="rounded-lg p-1.5 text-brand-soft hover:bg-white/10 hover:text-white" aria-label="Tutup menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <nav class="mt-8 space-y-1 overflow-y-auto">
                @foreach ($navItems as $item)
                    <x-admin-navigation-link
                        :label="$item['label']"
                        :route="$item['route']"
                        :active="$item['active']"
                        :icon="$item['icon']" />
                @endforeach
            </nav>

            <p class="mt-8 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-soft">
                Lainnya
            </p>
            <nav class="mt-3 space-y-1">
                @foreach ($otherNavItems as $item)
                    <x-admin-navigation-link
                        :label="$item['label']"
                        :route="$item['route']"
                        :active="$item['active']"
                        :icon="$item['icon']"
                        :badge="$item['badge'] ?? 0" />
                @endforeach
            </nav>

            <div class="mt-auto space-y-2 pt-6">
                <a href="{{ route('home') }}" class="flex h-11 w-full items-center gap-3 rounded-xl border border-white/15 px-3 text-sm font-medium text-brand-soft">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    Lihat Situs
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex h-11 w-full items-center gap-3 rounded-xl border border-white/15 px-3 text-sm font-medium text-brand-soft">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <div class="min-h-screen min-w-0 lg:ml-[268px]">
        <header class="sticky top-0 z-20 flex h-[76px] items-center justify-between border-b border-line bg-white px-5 sm:px-8">
            <div class="flex items-center gap-3">
                <button id="admin-sidebar-open" type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line text-forest hover:border-brand hover:text-brand lg:hidden"
                    aria-label="Buka navigasi admin">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted">{{ $kicker }}</p>
                    <p class="mt-0.5 font-display text-[16px] font-semibold text-ink">{{ $title }}</p>
                </div>
            </div>

            @if ($admin)
                <div class="flex items-center gap-3 sm:gap-5">
                    <a href="{{ route('admin.kontak.index') }}"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-line text-muted transition-colors hover:border-brand hover:text-brand"
                        aria-label="Pesan kontak, {{ $unreadKontakCount }} pesan baru">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"></path>
                        </svg>
                        @if ($unreadKontakCount > 0)
                            <span class="absolute -right-1 -top-1 inline-flex min-w-5 items-center justify-center rounded-full bg-danger px-1 text-[10px] font-bold text-white">
                                {{ $unreadKontakCount }}
                            </span>
                        @endif
                    </a>
                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-[12px] font-semibold text-ink">{{ $admin->name }}</p>
                            <p class="text-[10px] text-muted">{{ $admin->email }}</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-sidebar-active text-xs font-bold tracking-wide text-white"
                            aria-label="Akun {{ $admin->name }}">
                            {{ $adminInitials ?: 'AD' }}
                        </div>
                    </div>
                </div>
            @endif
        </header>

        <main class="p-4 sm:p-6 xl:p-8">
            @if (session('success'))
                <div data-alert class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-brand/20 bg-success-bg px-4 py-3 text-sm font-medium text-brand-dark" role="status">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" data-dismiss-alert class="rounded-md p-1 text-brand-dark/70 transition-colors hover:bg-white/60 hover:text-brand-dark" aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"></path>
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-2.5 rounded-lg border border-danger/20 bg-danger-bg px-4 py-3 text-[13px] font-medium text-danger" role="alert">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-danger/20 bg-danger-bg px-4 py-3 text-[12px] text-danger" role="alert">
                    <p class="font-semibold">Terdapat kesalahan pada input formulir:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="admin-delete-modal" class="fixed inset-x-0 bottom-0 z-[60] hidden px-4 pb-4 sm:px-6 sm:pb-6" role="alertdialog" aria-modal="true" aria-labelledby="admin-delete-title">
    <div class="mx-auto flex w-full max-w-[1180px] flex-col items-start gap-4 rounded-2xl border border-danger/20 bg-white p-4 shadow-xl sm:flex-row sm:items-center sm:px-5">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-danger-bg text-danger">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>
        <div class="min-w-0 flex-1">
            <h3 id="admin-delete-title" class="font-display text-sm font-semibold text-ink">Konfirmasi Hapus Data</h3>
            <p id="admin-delete-message" class="mt-1 text-sm leading-5 text-muted">
                Hapus item ini? Data yang dihapus tidak dapat dipulihkan.
            </p>
        </div>
        <div class="flex w-full shrink-0 items-center justify-end gap-2 sm:w-auto">
            <button id="admin-delete-cancel" type="button" class="btn-outline h-10 px-4 text-sm">Batal</button>
            <button id="admin-delete-confirm" type="button" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-danger px-4 text-sm font-semibold text-white transition-opacity hover:opacity-90">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"></path>
                </svg>
                Ya, Hapus
            </button>
        </div>
    </div>
</div>
