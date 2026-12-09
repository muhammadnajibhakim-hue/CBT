@props([
    'paginator' => null,
])

@if ($paginator && $paginator->hasPages())
    <nav class="mt-8 flex max-w-full justify-center overflow-x-auto" aria-label="Navigasi halaman">
        <div class="flex items-center gap-[7px] whitespace-nowrap">
            @if ($paginator->onFirstPage())
                <span class="page-item cursor-not-allowed opacity-40" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-item" aria-label="Halaman sebelumnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
            @endif

            @foreach (range(1, $paginator->lastPage()) as $page)
                <a href="{{ $paginator->url($page) }}"
                    @class([
                        'page-item',
                        'page-item-active' => $page === $paginator->currentPage(),
                    ])
                    @if ($page === $paginator->currentPage()) aria-current="page" @endif>
                    {{ $page }}
                </a>
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-item" aria-label="Halaman berikutnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            @else
                <span class="page-item cursor-not-allowed opacity-40" aria-disabled="true" aria-label="Halaman berikutnya">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
