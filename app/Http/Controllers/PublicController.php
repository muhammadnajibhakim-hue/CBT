<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\KategoriProduk;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\Portofolio;
use App\Models\Produk;
use App\Services\AdminActivityService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
    ) {}

    /**
     * Halaman utama website publik.
     */
    public function home(): View
    {
        return view('public.home', [
            'services' => Layanan::aktif()->latest()->take(3)->get(),
            'portfolios' => Portofolio::published()->latest()->take(3)->get(),
            'articles' => Artikel::published()->with('user')->latest()->take(3)->get(),
            'galleries' => Galeri::aktif()->latest()->take(4)->get(),
        ]);
    }

    /**
     * Halaman profil perusahaan.
     */
    public function about(): View
    {
        return view('public.about');
    }

    /**
     * Halaman layanan perusahaan.
     */
    public function services(): View
    {
        return view('public.services', [
            'services' => Layanan::aktif()->orderBy('id')->get(),
        ]);
    }

    /**
     * Halaman katalog produk perusahaan.
     */
    public function products(Request $request): View
    {
        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();

        $products = Produk::query()
            ->aktif()
            ->with('kategori')
            ->search($search)
            ->when($kategori !== '', function ($query) use ($kategori): void {
                $query->whereHas('kategori', fn ($subQuery) => $subQuery->where('nama', $kategori));
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $categories = KategoriProduk::orderBy('nama')->pluck('nama');

        return view('public.products', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
            ],
        ]);
    }

    /**
     * Halaman detail produk.
     */
    public function productDetail(Produk $produk): View
    {
        abort_if($produk->status !== 'aktif', 404);

        $produk->load('kategori');

        $relatedProducts = Produk::query()
            ->aktif()
            ->with('kategori')
            ->where('kategori_id', $produk->kategori_id)
            ->whereKeyNot($produk->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.product-detail', [
            'product' => $produk,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Halaman portofolio proyek perusahaan.
     */
    public function portfolio(Request $request): View
    {
        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();
        $urutan = $request->string('urutan')->toString() === 'terlama' ? 'asc' : 'desc';

        $portfolios = Portofolio::query()
            ->published()
            ->search($search)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('created_at', $urutan)
            ->paginate(6)
            ->withQueryString();

        $categories = Portofolio::published()->distinct()->orderBy('kategori')->pluck('kategori');

        return view('public.portfolio', [
            'portfolios' => $portfolios,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'urutan' => $urutan === 'asc' ? 'terlama' : 'terbaru',
            ],
        ]);
    }

    /**
     * Halaman detail portofolio proyek.
     */
    public function portfolioDetail(Portofolio $portofolio): View
    {
        abort_if($portofolio->status !== 'publish', 404);

        $relatedPortfolios = Portofolio::query()
            ->published()
            ->whereKeyNot($portofolio->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.portfolio-detail', [
            'portfolio' => $portofolio,
            'relatedPortfolios' => $relatedPortfolios,
        ]);
    }

    /**
     * Halaman daftar artikel dan informasi perusahaan.
     */
    public function articles(Request $request): View
    {
        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();
        $urutan = $request->string('urutan')->toString() === 'terlama' ? 'asc' : 'desc';

        $articles = Artikel::query()
            ->published()
            ->with('user')
            ->search($search)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('created_at', $urutan)
            ->paginate(6)
            ->withQueryString();

        $categories = Artikel::published()->distinct()->orderBy('kategori')->pluck('kategori');

        return view('public.articles', [
            'articles' => $articles,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'urutan' => $urutan === 'asc' ? 'terlama' : 'terbaru',
            ],
        ]);
    }

    /**
     * Halaman detail artikel.
     */
    public function articleDetail(Artikel $artikel): View
    {
        abort_if($artikel->status !== 'publish', 404);

        $artikel->load('user');

        $relatedArticles = Artikel::query()
            ->published()
            ->with('user')
            ->whereKeyNot($artikel->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.article-detail', [
            'article' => $artikel,
            'relatedArticles' => $relatedArticles,
        ]);
    }

    /**
     * Halaman galeri foto dan dokumentasi perusahaan.
     */
    public function gallery(Request $request): View
    {
        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();

        $galleries = Galeri::query()
            ->aktif()
            ->search($search)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Galeri::aktif()->distinct()->orderBy('kategori')->pluck('kategori');

        return view('public.gallery', [
            'galleries' => $galleries,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
            ],
        ]);
    }

    /**
     * Halaman kontak perusahaan.
     */
    public function contact(): View
    {
        return view('public.contact');
    }

    /**
     * Simpan pesan kontak yang dikirim oleh pengunjung.
     */
    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'subjek' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $this->activity->runInTransaction(
            null,
            'created',
            'Kontak',
            'Pesan baru dari pengunjung "'.$validated['nama'].'"',
            function () use ($validated): Kontak {
                return Kontak::create([
                    'nama' => $validated['nama'],
                    'email' => $validated['email'],
                    'no_hp' => $validated['no_hp'] ?? null,
                    'subjek' => $validated['subjek'],
                    'pesan' => $validated['pesan'],
                    'status' => 'baru',
                ]);
            },
        );

        return redirect()
            ->route('contact')
            ->with('success', 'Terima kasih! Pesan Anda telah kami terima dan akan segera ditindaklanjuti oleh tim kami.');
    }
}
