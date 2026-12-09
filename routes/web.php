<?php

use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KategoriProdukController;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PortofolioController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/', [PublicController::class, 'home'])->name('home');
    Route::get('/profil', [PublicController::class, 'about'])->name('about');
    Route::get('/layanan', [PublicController::class, 'services'])->name('services');
    Route::get('/produk', [PublicController::class, 'products'])->name('products');
    Route::get('/produk/{produk:slug}', [PublicController::class, 'productDetail'])->name('products.show');
    Route::get('/portofolio', [PublicController::class, 'portfolio'])->name('portfolio');
    Route::get('/portofolio/{portofolio:slug}', [PublicController::class, 'portfolioDetail'])->name('portfolio.show');
    Route::get('/artikel', [PublicController::class, 'articles'])->name('articles');
    Route::get('/artikel/{artikel:slug}', [PublicController::class, 'articleDetail'])->name('articles.show');
    Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery');
    Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');
    Route::post('/kontak', [PublicController::class, 'storeContact'])
        ->middleware('throttle:10,1')
        ->name('contact.store');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('login.post');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:access-admin'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/kategori-produk/export/pdf', [KategoriProdukController::class, 'exportPdf'])
            ->name('kategori-produk.export.pdf');
        Route::get('/kategori-produk/export/excel', [KategoriProdukController::class, 'exportExcel'])
            ->name('kategori-produk.export.excel');
        Route::resource('kategori-produk', KategoriProdukController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/produk/export/pdf', [ProdukController::class, 'exportPdf'])
            ->name('produk.export.pdf');
        Route::get('/produk/export/excel', [ProdukController::class, 'exportExcel'])
            ->name('produk.export.excel');
        Route::resource('produk', ProdukController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/layanan/export/pdf', [LayananController::class, 'exportPdf'])
            ->name('layanan.export.pdf');
        Route::get('/layanan/export/excel', [LayananController::class, 'exportExcel'])
            ->name('layanan.export.excel');
        Route::resource('layanan', LayananController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/portofolio/export/pdf', [PortofolioController::class, 'exportPdf'])
            ->name('portofolio.export.pdf');
        Route::get('/portofolio/export/excel', [PortofolioController::class, 'exportExcel'])
            ->name('portofolio.export.excel');
        Route::resource('portofolio', PortofolioController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/artikel/export/pdf', [ArtikelController::class, 'exportPdf'])
            ->name('artikel.export.pdf');
        Route::get('/artikel/export/excel', [ArtikelController::class, 'exportExcel'])
            ->name('artikel.export.excel');
        Route::resource('artikel', ArtikelController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/galeri/export/pdf', [GaleriController::class, 'exportPdf'])
            ->name('galeri.export.pdf');
        Route::get('/galeri/export/excel', [GaleriController::class, 'exportExcel'])
            ->name('galeri.export.excel');
        Route::resource('galeri', GaleriController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/kontak/export/pdf', [KontakController::class, 'exportPdf'])
            ->name('kontak.export.pdf');
        Route::get('/kontak/export/excel', [KontakController::class, 'exportExcel'])
            ->name('kontak.export.excel');
        Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
        Route::patch('/kontak/{kontak}/baca', [KontakController::class, 'markRead'])->name('kontak.read');
        Route::delete('/kontak/{kontak}', [KontakController::class, 'destroy'])->name('kontak.destroy');
    });
