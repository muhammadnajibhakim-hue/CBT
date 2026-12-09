@props(['status'])

@php
    $normalized = strtolower((string) $status);
    $styles = match ($normalized) {
        'aktif', 'publish', 'dibaca', 'created' => 'bg-success-bg text-brand-dark',
        'baru', 'updated', 'exported' => 'bg-info-bg text-info',
        'deleted', 'nonaktif' => 'bg-danger-bg text-danger',
        default => 'bg-mist text-muted border border-line',
    };

    $label = match ($normalized) {
        'created' => 'Tambah',
        'updated' => 'Ubah',
        'deleted' => 'Hapus',
        'exported' => 'Ekspor',
        default => ucfirst($normalized),
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold ' . $styles]) }}>
    {{ $label }}
</span>
