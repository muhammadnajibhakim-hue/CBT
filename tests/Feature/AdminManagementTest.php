<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\KategoriProduk;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\Portofolio;
use App\Models\Produk;
use App\Models\User;
use App\Policies\AdminResourcePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@cibedug3sejahtera.test',
        ]);
    }

    public function test_non_admin_and_guests_are_blocked_from_admin_routes_and_policy(): void
    {
        $staff = User::factory()->create(['role' => 'user']);
        $admin = $this->createAdmin();

        $policy = new AdminResourcePolicy;
        $this->assertFalse($policy->viewAny($staff));
        $this->assertFalse($policy->create($staff));
        $this->assertFalse($policy->export($staff));
        $this->assertTrue($policy->viewAny($admin));
        $this->assertTrue($policy->create($admin));
        $this->assertTrue($policy->export($admin));

        $this->get(route('admin.produk.index'))->assertRedirect(route('login'));
        $this->actingAs($staff)->get(route('admin.produk.index'))->assertForbidden();
        $this->actingAs($staff)->post(route('admin.produk.store'), [])->assertForbidden();
        $this->actingAs($staff)->get(route('admin.produk.export.pdf'))->assertForbidden();
    }

    public function test_admin_can_crud_kategori_and_produk_with_sql_triggers_and_image_upload(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.kategori-produk.store'), ['nama' => 'Hasil Tani'])
            ->assertRedirect(route('admin.kategori-produk.index'));

        $this->actingAs($admin)
            ->post(route('admin.kategori-produk.store'), ['nama' => 'Software IT'])
            ->assertRedirect(route('admin.kategori-produk.index'));

        $kategoriA = KategoriProduk::where('nama', 'Hasil Tani')->firstOrFail();
        $kategoriB = KategoriProduk::where('nama', 'Software IT')->firstOrFail();

        $this->assertSame(0, $kategoriA->jumlah_produk);

        $image = UploadedFile::fake()->image('beras.jpg', 600, 400);

        $this->actingAs($admin)
            ->post(route('admin.produk.store'), [
                'kategori_id' => $kategoriA->id,
                'nama' => 'Beras Pandan Wangi',
                'deskripsi' => 'Beras pilihan berkualitas tinggi.',
                'status' => 'aktif',
                'gambar' => $image,
            ])
            ->assertRedirect(route('admin.produk.index'));

        $produk = Produk::where('nama', 'Beras Pandan Wangi')->firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($produk->gambar));

        // Trigger AFTER INSERT harus menambah jumlah_produk pada kategoriA
        $this->assertSame(1, $kategoriA->fresh()->jumlah_produk);
        $this->assertSame(0, $kategoriB->fresh()->jumlah_produk);

        // Pindah kategori dan ganti gambar dalam satu transaksi.
        $oldImagePath = $produk->gambar;
        $this->actingAs($admin)
            ->put(route('admin.produk.update', $produk), [
                'kategori_id' => $kategoriB->id,
                'nama' => 'Beras Pandan Wangi Updated',
                'deskripsi' => 'Deskripsi terbaru.',
                'status' => 'aktif',
                'gambar' => UploadedFile::fake()->image('beras-updated.jpg', 600, 400),
            ])
            ->assertRedirect(route('admin.produk.index'));

        $updatedProduct = $produk->fresh();
        $this->assertNotSame($oldImagePath, $updatedProduct->gambar);
        $this->assertTrue(Storage::disk('public')->exists($updatedProduct->gambar));
        $this->assertFalse(Storage::disk('public')->exists($oldImagePath));

        $this->assertSame(0, $kategoriA->fresh()->jumlah_produk);
        $this->assertSame(1, $kategoriB->fresh()->jumlah_produk);

        // Hapus produk -> Trigger AFTER DELETE harus mengurangi kategoriB kembali ke 0
        $this->actingAs($admin)
            ->delete(route('admin.produk.destroy', $produk))
            ->assertRedirect(route('admin.produk.index'));

        $this->assertSame(0, $kategoriB->fresh()->jumlah_produk);
        $this->assertDatabaseHas('aktivitas_logs', [
            'user_id' => $admin->id,
            'aksi' => 'created',
            'modul' => 'Produk',
        ]);
    }

    public function test_admin_can_crud_layanan_portofolio_artikel_galeri_and_kontak(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        // Layanan
        $this->actingAs($admin)->post(route('admin.layanan.store'), [
            'nama' => 'Konsultasi Infrastruktur IT',
            'kategori' => 'IT Services',
            'icon' => 'server-cog.svg',
            'deskripsi' => 'Pendampingan infrastruktur IT perusahaan.',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.layanan.index'));
        $layanan = Layanan::firstOrFail();

        $this->actingAs($admin)->put(route('admin.layanan.update', $layanan), [
            'nama' => 'Konsultasi Infrastruktur IT Pro',
            'kategori' => 'IT Services',
            'icon' => 'server-cog.svg',
            'deskripsi' => 'Pendampingan infrastruktur lengkap.',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.layanan.index'));
        $this->assertDatabaseHas('layanan', ['nama' => 'Konsultasi Infrastruktur IT Pro']);

        // Portofolio
        $this->actingAs($admin)->post(route('admin.portofolio.store'), [
            'judul' => 'Sistem Distribusi Padi',
            'kategori' => 'Website',
            'deskripsi' => 'Aplikasi monitoring distribusi hasil panen.',
            'link' => 'https://example.com/padi',
            'status' => 'publish',
        ])->assertRedirect(route('admin.portofolio.index'));
        $this->assertDatabaseHas('portofolio', ['judul' => 'Sistem Distribusi Padi']);

        // Artikel (relasi user_id otomatis terisi ke admin login)
        $this->actingAs($admin)->post(route('admin.artikel.store'), [
            'judul' => 'Digitalisasi Pertanian Cirebon',
            'kategori' => 'Pertanian',
            'isi' => 'Artikel lengkap tentang digitalisasi pertanian.',
            'status' => 'publish',
        ])->assertRedirect(route('admin.artikel.index'));
        $artikel = Artikel::firstOrFail();
        $this->assertSame($admin->id, $artikel->user_id);

        // Galeri (gambar wajib)
        $this->actingAs($admin)->post(route('admin.galeri.store'), [
            'judul' => 'Panen Perdana',
            'kategori' => 'Kegiatan',
            'deskripsi' => 'Dokumentasi lapangan.',
            'status' => 'aktif',
            'gambar' => UploadedFile::fake()->image('panen.png', 800, 600),
        ])->assertRedirect(route('admin.galeri.index'));
        $this->assertDatabaseHas('galeri', ['judul' => 'Panen Perdana']);

        // Membuka detail pesan tidak mengubah status; aksi eksplisit menandainya dibaca.
        $kontak = Kontak::factory()->create(['status' => 'baru', 'nama' => 'Rina Kusuma']);
        $this->actingAs($admin)
            ->get(route('admin.kontak.index', ['lihat' => $kontak->id]))
            ->assertOk()
            ->assertSee('Rina Kusuma');
        $this->assertSame('baru', $kontak->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.kontak.read', $kontak))
            ->assertRedirect(route('admin.kontak.index', ['lihat' => $kontak->id]));
        $this->assertSame('dibaca', $kontak->fresh()->status);

        $this->actingAs($admin)
            ->delete(route('admin.kontak.destroy', $kontak))
            ->assertRedirect(route('admin.kontak.index'));
        $this->assertDatabaseMissing('kontak', ['id' => $kontak->id]);
    }

    public function test_admin_can_export_data_as_pdf_and_excel(): void
    {
        $admin = $this->createAdmin();
        $kategori = KategoriProduk::factory()->create(['nama' => 'Pertanian']);
        Produk::factory()->create(['kategori_id' => $kategori->id, 'nama' => 'Jagung Manis']);
        Layanan::factory()->create(['nama' => 'Web Development']);
        Portofolio::factory()->create(['judul' => 'Portal Agro']);
        Artikel::factory()->create(['user_id' => $admin->id, 'judul' => 'Berita Agro']);
        Galeri::factory()->create(['judul' => 'Foto Gudang']);
        Kontak::factory()->create(['nama' => 'Tamu Website']);

        $pdfRoutes = [
            'admin.kategori-produk.export.pdf',
            'admin.produk.export.pdf',
            'admin.layanan.export.pdf',
            'admin.portofolio.export.pdf',
            'admin.artikel.export.pdf',
            'admin.galeri.export.pdf',
            'admin.kontak.export.pdf',
        ];

        foreach ($pdfRoutes as $routeName) {
            $response = $this->actingAs($admin)->get(route($routeName));
            $response->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        }

        $excelRoutes = [
            'admin.kategori-produk.export.excel',
            'admin.produk.export.excel',
            'admin.layanan.export.excel',
            'admin.portofolio.export.excel',
            'admin.artikel.export.excel',
            'admin.galeri.export.excel',
            'admin.kontak.export.excel',
        ];

        foreach ($excelRoutes as $routeName) {
            $response = $this->actingAs($admin)->get(route($routeName));
            $fileResponse = $response->baseResponse;
            $this->assertInstanceOf(BinaryFileResponse::class, $fileResponse);
            $filePath = $fileResponse->getFile()->getPathname();

            try {
                $response->assertOk();
                $this->assertStringContainsString(
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    (string) $response->headers->get('content-type'),
                );
            } finally {
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }
    }

    public function test_admin_dashboard_displays_real_counts_and_recent_activity(): void
    {
        $admin = $this->createAdmin();
        $kategori = KategoriProduk::factory()->create(['nama' => 'Komoditas']);
        Produk::factory()->create(['kategori_id' => $kategori->id, 'nama' => 'Gabah Kering']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang')
            ->assertSee('Komoditas')
            ->assertSee('1 produk');
    }

    public function test_admin_content_pages_render_split_forms_and_empty_states(): void
    {
        $admin = $this->createAdmin();
        $routes = [
            'admin.produk.index',
            'admin.layanan.index',
            'admin.portofolio.index',
            'admin.artikel.index',
            'admin.galeri.index',
        ];

        foreach ($routes as $routeName) {
            $response = $this->actingAs($admin)->get(route($routeName));

            $response->assertOk()
                ->assertSee('images/cibedug-logo.jpeg')
                ->assertSeeText('Belum ada data')
                ->assertSeeText('Status publikasi')
                ->assertSeeText('Simpan Data')
                ->assertSeeText('Klik atau tarik gambar ke sini');
        }
    }
}
