@props([
    'id' => 'status',
    'name' => 'status',
    'value' => 'aktif',
    'activeValue' => 'aktif',
    'inactiveValue' => 'nonaktif',
    'activeLabel' => 'Aktif',
    'inactiveLabel' => 'Nonaktif',
    'label' => 'Status publikasi',
    'description' => 'Aktifkan agar tampil di situs.',
])

@php
    $isActive = (string) $value === (string) $activeValue;
@endphp

<div>
    <input type="hidden" name="{{ $name }}" value="{{ $inactiveValue }}">
    <div class="flex items-center justify-between gap-4 rounded-xl border border-line bg-mist/70 p-3.5">
        <div>
            <label for="{{ $id }}" class="block text-sm font-semibold text-forest">{{ $label }}</label>
            <p class="mt-1 text-xs text-muted">{{ $description }}</p>
        </div>
        <label class="flex shrink-0 cursor-pointer items-center gap-2.5" for="{{ $id }}">
            <input id="{{ $id }}" type="checkbox" name="{{ $name }}" value="{{ $activeValue }}"
                class="peer sr-only"
                @checked($isActive)>
            <span class="admin-toggle-track"></span>
            <span class="min-w-[58px] text-right text-xs font-semibold {{ $isActive ? 'text-brand-dark' : 'text-muted' }}">
                {{ $isActive ? $activeLabel : $inactiveLabel }}
            </span>
        </label>
    </div>
    <x-admin-field-error :name="$name" />
</div>