<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait ResolvesGambarUrl
{
    /**
     * Resolve the public URL for the model's gambar attribute.
     */
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $path = $this->gambar;

            if (! is_string($path) || $path === '') {
                return asset('images/figma/content-1.png');
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            if (str_starts_with($path, 'images/')) {
                return asset($path);
            }

            return asset('storage/'.ltrim($path, '/'));
        });
    }
}
