@props([
    'pdfRoute',
    'excelRoute',
    'query' => [],
])

<div class="flex flex-wrap items-center gap-2">
    <a href="{{ route($excelRoute, $query) }}"
        class="btn-outline h-10 px-3.5 text-[12px]">
        <svg class="h-4 w-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Export Excel (.xlsx)
    </a>

    <a href="{{ route($pdfRoute, $query) }}"
        class="btn-outline h-10 px-3.5 text-[12px]">
        <svg class="h-4 w-4 text-danger" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
        </svg>
        Export PDF
    </a>
</div>
