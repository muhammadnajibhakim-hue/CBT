@props([
    'image',
    'badge',
    'title',
    'description',
    'href',
    'date' => null,
    'linkLabel' => 'Selengkapnya',
])

@php
    $imageSrc = (str_starts_with($image, 'http://') || str_starts_with($image, 'https://'))
        ? $image
        : asset($image);
@endphp

<article class="catalog-card flex flex-col">
    <img class="catalog-image" src="{{ $imageSrc }}" alt="{{ $title }}">

    <div class="card-body flex flex-1 flex-col">
        <div class="flex items-center justify-between gap-3">
            <span class="badge">{{ $badge }}</span>

            @if ($date)
                <span class="text-[11px] text-muted">{{ $date }}</span>
            @endif
        </div>

        <h3 class="mt-[10px] font-display text-[16px] font-semibold leading-[27px] text-ink">
            {{ $title }}
        </h3>

        <p class="mt-2 line-clamp-3 text-[12px] leading-5 text-muted">
            {{ $description }}
        </p>

        <a href="{{ $href }}" class="card-link mt-auto pt-4">
            {{ $linkLabel }}
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 12h15m-6-6 6 6-6 6"></path>
            </svg>
        </a>
    </div>
</article>
