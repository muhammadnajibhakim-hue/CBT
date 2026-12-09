@props([
    'label',
    'route',
    'active',
    'icon',
    'badge' => 0,
])

@php
    $isActive = request()->routeIs($active);
@endphp

<a href="{{ route($route) }}"
    @class([
        'flex h-11 items-center gap-3 rounded-xl px-3 text-sm transition-colors',
        'bg-sidebar-active font-semibold text-white' => $isActive,
        'text-brand-soft hover:bg-white/8 hover:text-white' => ! $isActive,
    ])>
    <svg class="h-[18px] w-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        @switch($icon)
            @case('dashboard')
                <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke-width="1.8"></rect>
                <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke-width="1.8"></rect>
                <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke-width="1.8"></rect>
                <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke-width="1.8"></rect>
                @break
            @case('product')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Zm0 9 8.5-4.5M12 12 3.5 7.5M12 12v9"></path>
                @break
            @case('layers')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"></path>
                @break
            @case('briefcase')
                <rect x="3" y="7" width="18" height="13" rx="2" stroke-width="1.8"></rect>
                <path stroke-linecap="round" stroke-width="1.8" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 5h18m-11 0v2h4v-2"></path>
                @break
            @case('article')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3.5h8l4 4V20a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V5.5a2 2 0 0 1 2-2Zm8 0v5h5m-11 5h8m-8 3.5h8"></path>
                @break
            @case('gallery')
                <rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.8"></rect>
                <circle cx="8.5" cy="9" r="1.5" stroke-width="1.6"></circle>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4 17 5-5 3.5 3.5 2.5-2.5 5 5"></path>
                @break
            @case('category')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5.5A1.5 1.5 0 0 1 5.5 4H11l9 9-7 7-9-9V5.5ZM7.5 7.5h.01"></path>
                @break
            @case('contact')
                <rect x="3" y="5" width="18" height="14" rx="2" stroke-width="1.8"></rect>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4 7 8 6 8-6"></path>
                @break
        @endswitch
    </svg>
    <span class="min-w-0 flex-1 truncate">{{ $label }}</span>
    @if ($badge > 0)
        <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-white/15 px-1.5 py-0.5 text-[10px] font-bold text-white">
            {{ $badge }}
        </span>
    @endif
</a>