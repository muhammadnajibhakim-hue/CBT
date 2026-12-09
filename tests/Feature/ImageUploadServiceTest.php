<?php

namespace Tests\Feature;

use App\Services\ImageUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ImageUploadServiceTest extends TestCase
{
    public function test_replacement_deletes_the_old_image_after_persistence_succeeds(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('produk/old-image.jpg', 'old');

        $result = app(ImageUploadService::class)->persistWithReplacement(
            UploadedFile::fake()->image('new-image.jpg'),
            'produk',
            'produk/old-image.jpg',
            function (?string $imagePath): ?string {
                return $imagePath;
            },
        );

        $this->assertIsString($result);
        Storage::disk('public')->assertExists($result);
        Storage::disk('public')->assertMissing('produk/old-image.jpg');
    }

    public function test_failed_persistence_keeps_old_image_and_removes_new_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('produk/old-image.jpg', 'old');

        try {
            app(ImageUploadService::class)->persistWithReplacement(
                UploadedFile::fake()->image('new-image.jpg'),
                'produk',
                'produk/old-image.jpg',
                function (?string $imagePath): never {
                    throw new RuntimeException('Persistence failed.');
                },
            );
            $this->fail('The persistence exception should be rethrown.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Persistence failed.', $exception->getMessage());
        }

        Storage::disk('public')->assertExists('produk/old-image.jpg');
        $this->assertCount(1, Storage::disk('public')->allFiles('produk'));
    }

    public function test_edit_without_new_image_keeps_the_existing_image_path(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('produk/old-image.jpg', 'old');

        $result = app(ImageUploadService::class)->persistWithReplacement(
            null,
            'produk',
            'produk/old-image.jpg',
            function (?string $imagePath): ?string {
                return $imagePath;
            },
        );

        $this->assertSame('produk/old-image.jpg', $result);
        Storage::disk('public')->assertExists('produk/old-image.jpg');
    }
}
