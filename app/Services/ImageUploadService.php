<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ImageUploadService
{
    /**
     * Simpan gambar baru dan bersihkan file lama hanya setelah perubahan database berhasil.
     *
     * @template TReturn
     *
     * @param  callable(?string): TReturn  $persist
     * @return TReturn
     */
    public function persistWithReplacement(
        ?UploadedFile $file,
        string $directory,
        ?string $existingPath,
        callable $persist,
    ): mixed
    {
        if (! $file instanceof UploadedFile) {
            return $persist($existingPath);
        }

        $newPath = $file->store($directory, 'public');

        if (! is_string($newPath) || $newPath === '') {
            throw new RuntimeException('Gambar gagal disimpan ke storage.');
        }

        try {
            $result = $persist($newPath);
        } catch (Throwable $exception) {
            $this->deleteStoredImage($newPath);

            throw $exception;
        }

        if ($existingPath !== null) {
            $this->deleteStoredImage($existingPath);
        }

        return $result;
    }

    /**
     * Hapus file gambar dari disk public apabila bukan aset bawaan atau URL eksternal.
     */
    public function deleteStoredImage(?string $path): void
    {
        if (! is_string($path) || $path === '') {
            return;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
