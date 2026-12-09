@props([
    'id' => 'gambar',
    'label' => 'Gambar',
    'previewId' => 'image-preview',
    'previewUrl' => null,
    'required' => false,
])

<div>
    <label for="{{ $id }}" class="field-label">{{ $label }}</label>
    <input id="{{ $id }}" name="gambar" type="file" accept="image/jpeg,image/png,image/webp"
        data-image-input data-image-preview="#{{ $previewId }}" data-image-dropzone-input
        @required($required)
        class="peer sr-only">
    <label for="{{ $id }}" data-image-dropzone
        class="admin-upload-zone peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2">
        <svg class="h-7 w-7 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M4 16.5v2A1.5 1.5 0 005.5 20h13a1.5 1.5 0 001.5-1.5v-2"></path>
        </svg>
        <span class="mt-2 text-sm font-semibold text-forest">Klik atau tarik gambar ke sini</span>
        <span class="mt-1 text-xs text-muted">JPG / PNG / WebP · maks. 2 MB</span>
    </label>
    <x-admin-field-error name="gambar" />

    <img id="{{ $previewId }}" src="{{ $previewUrl }}" alt="Preview {{ strtolower($label) }}"
        class="mt-3 h-36 w-full rounded-xl border border-line object-cover {{ $previewUrl ? '' : 'hidden' }}">
</div>