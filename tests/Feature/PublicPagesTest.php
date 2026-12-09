<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\KategoriProduk;
use App\Models\Layanan;
use App\Models\Portofolio;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_before_viewing_public_pages(): void
    {
        $this->get(route('home'))
            ->assertRedirect(route('login'));
    }

    public function test_public_home_and_static_pages_render_database_content(): void
    {
        $this->actingAs(User::factory()->create());

        $layanan = Layanan::factory()->create(['nama' => 'Layanan Pertanian Unggul', 'status' => 'aktif']);
        $portofolio = Portofolio::factory()->create(['judul' => 'Proyek Agribisnis Terpadu', 'status' => 'publish']);
        $artikel = Artikel::factory()->create(['judul' => 'Panduan Tanam Padi Modern', 'status' => 'publish']);
        $galeri = Galeri::factory()->create(['judul' => 'Dokumentasi Panen Raya', 'status' => 'aktif']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($layanan->nama)
            ->assertSee($portofolio->judul)
            ->assertSee($artikel->judul)
            ->assertSee($galeri->judul);

        $this->get(route('about'))->assertOk()->assertSee('PT Cibedug 3 Sejahtera');
        $this->get(route('services'))->assertOk()->assertSee($layanan->nama);
        $this->get(route('gallery'))->assertOk()->assertSee($galeri->judul);
    }

    public function test_products_page_filters_and_detail_page_work(): void
    {
        $this->actingAs(User::factory()->create());

        $pertanian = KategoriProduk::factory()->create(['nama' => 'Pertanian', 'slug' => 'pertanian']);
        $teknologi = KategoriProduk::factory()->create(['nama' => 'Teknologi', 'slug' => 'teknologi']);

        $beras = Produk::factory()->create([
            'kategori_id' => $pertanian->id,
            'nama' => 'Beras Organik Super',
            'slug' => 'beras-organik-super',
            'status' => 'aktif',
        ]);

        $web = Produk::factory()->create([
            'kategori_id' => $teknologi->id,
            'nama' => 'Aplikasi Kasir Agro',
            'slug' => 'aplikasi-kasir-agro',
            'status' => 'aktif',
        ]);

        $draftProduk = Produk::factory()->create([
            'kategori_id' => $pertanian->id,
            'nama' => 'Produk Tersembunyi',
            'slug' => 'produk-tersembunyi',
            'status' => 'nonaktif',
        ]);

        $this->get(route('products', ['kategori' => 'Pertanian', 'q' => 'Beras']))
            ->assertOk()
            ->assertSee($beras->nama)
            ->assertDontSee($web->nama)
            ->assertDontSee($draftProduk->nama);

        $this->get(route('products.show', $beras->slug))
            ->assertOk()
            ->assertSee($beras->nama)
            ->assertSee('Informasi Ringkas');

        $this->get(route('products.show', $draftProduk->slug))
            ->assertNotFound();
    }

    public function test_portfolio_and_article_detail_pages_respect_publish_status(): void
    {
        $this->actingAs(User::factory()->create());

        $author = User::factory()->create(['name' => 'Editor Cibedug']);
        $publishedPortfolio = Portofolio::factory()->create(['judul' => 'Web Portal Tani', 'slug' => 'web-portal-tani', 'status' => 'publish']);
        $draftPortfolio = Portofolio::factory()->create(['judul' => 'Draft Proyek', 'slug' => 'draft-proyek', 'status' => 'draft']);

        $publishedArticle = Artikel::factory()->create([
            'user_id' => $author->id,
            'judul' => 'Inovasi Smart Farming',
            'slug' => 'inovasi-smart-farming',
            'status' => 'publish',
        ]);
        $draftArticle = Artikel::factory()->create([
            'user_id' => $author->id,
            'judul' => 'Artikel Draft Internal',
            'slug' => 'artikel-draft-internal',
            'status' => 'draft',
        ]);

        $this->get(route('portfolio'))
            ->assertOk()
            ->assertSee($publishedPortfolio->judul)
            ->assertDontSee($draftPortfolio->judul);

        $this->get(route('portfolio.show', $publishedPortfolio->slug))->assertOk()->assertSee($publishedPortfolio->judul);
        $this->get(route('portfolio.show', $draftPortfolio->slug))->assertNotFound();

        $this->get(route('articles'))
            ->assertOk()
            ->assertSee($publishedArticle->judul)
            ->assertDontSee($draftArticle->judul);

        $this->get(route('articles.show', $publishedArticle->slug))
            ->assertOk()
            ->assertSee($publishedArticle->judul)
            ->assertSee($author->name);

        $this->get(route('articles.show', $draftArticle->slug))->assertNotFound();
    }

    public function test_authenticated_user_can_submit_contact_form_and_validation_enforces_required_fields(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('contact'))
            ->post(route('contact.store'), [])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['nama', 'email', 'subjek', 'pesan']);

        $this->from(route('contact'))
            ->post(route('contact.store'), [
                'nama' => 'Andi Wijaya',
                'email' => 'andi@example.com',
                'no_hp' => '081234567890',
                'subjek' => 'Permintaan Kerjasama',
                'pesan' => 'Kami ingin bermitra untuk distribusi beras lokal.',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('kontak', [
            'nama' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'status' => 'baru',
        ]);

        $this->assertDatabaseHas('aktivitas_logs', [
            'aksi' => 'created',
            'modul' => 'Kontak',
        ]);
    }
}
