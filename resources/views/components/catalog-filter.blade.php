@props([
    'routeName',
    'categories' => [],
    'resultText',
    'sortText' => 'Urutan: Terbaru',
    'showSort' => false,
    'filters' => [],
])

@php
    $q = $filters['q'] ?? request('q', '');
    $selectedKategori = $filters['kategori'] ?? request('kategori', '');
    $selectedUrutan = $filters['urutan'] ?? request('urutan', 'terbaru');
@endphp

<form action="{{ route($routeName) }}" method="GET" class="filter-bar">
    <div class="relative flex-1">
        <svg class="pointer-events-none absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-muted"
            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1116.65 16.65z"></path>
        </svg>
        <input type="search" name="q" value="{{ $q }}" class="input pl-10" placeholder="Cari berdasarkan kata kunci">
    </div>

    <div class="relative w-full md:w-[220px]">
        <svg class="pointer-events-none absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-muted"
            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M7 12h10m-7 6h4"></path>
        </svg>
        <select name="kategori" class="input appearance-none pl-10">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected($selectedKategori === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>

    @if ($showSort)
        <div class="w-full md:w-[160px]">
            <select name="urutan" class="input">
                <option value="terbaru" @selected($selectedUrutan === 'terbaru')>Terbaru</option>
                <option value="terlama" @selected($selectedUrutan === 'terlama')>Terlama</option>
            </select>
        </div>
    @endif

    <button type="submit" class="btn-primary w-full md:w-[110px] px-0">
        Terapkan
    </button>
</form>

<div class="mt-8 flex flex-col items-start gap-1 text-[11px] text-muted sm:flex-row sm:items-center sm:justify-between">
    <span>{{ $resultText }}</span>
    <span>{{ $showSort ? ('Urutan: ' . ($selectedUrutan === 'terlama' ? 'Terlama' : 'Terbaru')) : $sortText }}</span>
</div>
