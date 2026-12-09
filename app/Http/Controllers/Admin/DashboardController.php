<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\KategoriProduk;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\Portofolio;
use App\Models\Produk;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin beserta ringkasan statistik dan aktivitas terbaru.
     */
    public function index(Request $request): View
    {
        $stats = [
            'produk' => [
                'total' => Produk::count(),
                'aktif' => Produk::aktif()->count(),
            ],
            'kategori' => [
                'total' => KategoriProduk::count(),
            ],
            'layanan' => [
                'total' => Layanan::count(),
                'aktif' => Layanan::aktif()->count(),
            ],
            'portofolio' => [
                'total' => Portofolio::count(),
                'publish' => Portofolio::published()->count(),
            ],
            'artikel' => [
                'total' => Artikel::count(),
                'publish' => Artikel::published()->count(),
            ],
            'galeri' => [
                'total' => Galeri::count(),
                'aktif' => Galeri::aktif()->count(),
            ],
            'kontak' => [
                'total' => Kontak::count(),
                'baru' => Kontak::baru()->count(),
            ],
        ];

        $showAllActivities = $request->query('aktivitas') === 'semua';
        $activityQuery = AktivitasLog::with('user')->latest();
        $recentActivities = $showAllActivities
            ? $activityQuery->paginate(8)->withQueryString()
            : $activityQuery->take(5)->get();

        $statusSummary = [
            'aktif' => $stats['produk']['aktif']
                + $stats['layanan']['aktif']
                + $stats['portofolio']['publish']
                + $stats['artikel']['publish']
                + $stats['galeri']['aktif'],
            'nonaktif' => ($stats['produk']['total'] - $stats['produk']['aktif'])
                + ($stats['layanan']['total'] - $stats['layanan']['aktif'])
                + ($stats['galeri']['total'] - $stats['galeri']['aktif']),
            'draft' => Portofolio::where('status', 'draft')->count()
                + Artikel::where('status', 'draft')->count(),
        ];

        $categorySummary = KategoriProduk::orderByDesc('jumlah_produk')
            ->orderBy('nama')
            ->get();

        return view('admin-dashboard', [
            'admin' => $request->user(),
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'showAllActivities' => $showAllActivities,
            'statusSummary' => $statusSummary,
            'categorySummary' => $categorySummary,
        ]);
    }
}
