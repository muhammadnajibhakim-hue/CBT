@props([
    'title' => 'Siap berkolaborasi dengan kami?',
    'description' => 'Hubungi tim kami untuk mendiskusikan kebutuhan pertanian, website, dan teknologi informasi bisnis Anda.',
    'href' => null,
    'label' => 'Hubungi Kami',
])

<div class="cta-panel">
    <div>
        <h2 class="cta-title">{{ $title }}</h2>
        <p class="cta-desc">{{ $description }}</p>
    </div>

    <a href="{{ $href ?? route('contact') }}" class="btn-primary w-[156px] shrink-0 px-0">
        {{ $label }}
        <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17 17 7M7 7h10v10"></path>
        </svg>
    </a>
</div>
