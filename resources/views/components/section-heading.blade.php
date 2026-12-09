@props([
    'kicker',
    'title',
    'description' => null,
    'centered' => false,
])

<div @class(['text-center' => $centered])>
    <span class="section-kicker">{{ $kicker }}</span>
    <h2 class="section-title">{{ $title }}</h2>

    @if ($description)
        <p class="section-subtitle @class(['mx-auto' => $centered])">
            {{ $description }}
        </p>
    @endif
</div>
