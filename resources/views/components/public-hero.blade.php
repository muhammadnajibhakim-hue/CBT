@props([
    'mark',
    'title',
    'description',
    'height' => 'min-h-[263px]',
])

<section class="hero-page {{ $height }}">
    <div class="hero-page-inner">
        <span class="hero-mark">{{ $mark }}</span>
        <h1 class="hero-title">{{ $title }}</h1>
        <p class="hero-desc">{{ $description }}</p>
    </div>
</section>
