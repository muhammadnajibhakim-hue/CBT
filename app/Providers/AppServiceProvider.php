<?php

namespace App\Providers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\KategoriProduk;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\Portofolio;
use App\Models\Produk;
use App\Models\User;
use App\Policies\AdminResourcePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());

        foreach ([
            KategoriProduk::class,
            Produk::class,
            Layanan::class,
            Portofolio::class,
            Artikel::class,
            Galeri::class,
            Kontak::class,
        ] as $modelClass) {
            Gate::policy($modelClass, AdminResourcePolicy::class);
        }

        View::composer('components.admin-shell', function (BladeView $view): void {
            $unreadCount = Schema::hasTable('kontak')
                ? Kontak::baru()->count()
                : 0;

            $view->with('unreadKontakCount', $unreadCount);
        });
    }
}
