@props(['name'])

@error($name)
    <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
@enderror