<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Services\AdminActivityService;
use App\Services\ExportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KategoriProdukController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
        private readonly ExportService $exporter,
    ) {}

    /**
     * Tampilkan daftar kategori produk dan panel form tambah/edit.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', KategoriProduk::class);

        $search = $request->string('q')->toString();
        $editId = $request->integer('edit');

        $categories = KategoriProduk::query()
            ->search($search)
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $editingCategory = $editId > 0 ? KategoriProduk::find($editId) : null;

        return view('admin.kategori-produk.index', [
            'categories' => $categories,
            'editingCategory' => $editingCategory,
            'filters' => ['q' => $search],
        ]);
    }

    /**
     * Simpan kategori produk baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', KategoriProduk::class);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'created',
            'Kategori Produk',
            'Menambahkan kategori produk "'.$validated['nama'].'"',
            function () use ($validated): KategoriProduk {
                return KategoriProduk::create([
                    'nama' => $validated['nama'],
                    'slug' => KategoriProduk::generateUniqueSlug($validated['nama']),
                ]);
            },
        );

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    /**
     * Perbarui data kategori produk.
     */
    public function update(Request $request, KategoriProduk $kategoriProduk): RedirectResponse
    {
        Gate::authorize('update', $kategoriProduk);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ]);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'updated',
            'Kategori Produk',
            'Memperbarui kategori produk "'.$validated['nama'].'"',
            function () use ($kategoriProduk, $validated): void {
                $kategoriProduk->update([
                    'nama' => $validated['nama'],
                    'slug' => KategoriProduk::generateUniqueSlug($validated['nama'], $kategoriProduk->id),
                ]);
            },
        );

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil diperbarui.');
    }

    /**
     * Hapus kategori produk jika belum memiliki produk terkait.
     */
    public function destroy(Request $request, KategoriProduk $kategoriProduk): RedirectResponse
    {
        Gate::authorize('delete', $kategoriProduk);

        if ($kategoriProduk->produk()->exists()) {
            return redirect()
                ->route('admin.kategori-produk.index')
                ->with('error', 'Kategori "'.$kategoriProduk->nama.'" masih memiliki produk terkait. Pindahkan atau hapus produk terlebih dahulu.');
        }

        $nama = $kategoriProduk->nama;

        $this->activity->runInTransaction(
            $request->user()?->id,
            'deleted',
            'Kategori Produk',
            'Menghapus kategori produk "'.$nama.'"',
            function () use ($kategoriProduk): void {
                $kategoriProduk->delete();
            },
        );

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil dihapus.');
    }

    /**
     * Ekspor data kategori produk ke format PDF.
     */
    public function exportPdf(Request $request): Response
    {
        Gate::authorize('export', KategoriProduk::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Kategori Produk',
            'Mengekspor data kategori produk ke PDF',
            fn (): bool => true,
        );

        return $this->exporter->exportPdf(
            'Laporan Data Kategori Produk',
            $headings,
            $rows,
            'laporan-kategori-produk.pdf',
        );
    }

    /**
     * Ekspor data kategori produk ke format Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('export', KategoriProduk::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Kategori Produk',
            'Mengekspor data kategori produk ke Excel',
            fn (): bool => true,
        );

        return $this->exporter->exportExcel(
            'Kategori Produk',
            $headings,
            $rows,
            'laporan-kategori-produk.xlsx',
        );
    }

    /**
     * @return array{0: list<string>, 1: list<list<string|int|null>>}
     */
    private function buildExportPayload(Request $request): array
    {
        $items = KategoriProduk::query()
            ->search($request->string('q')->toString())
            ->orderBy('nama')
            ->get();

        $headings = ['No', 'Nama Kategori', 'Slug', 'Jumlah Produk', 'Dibuat'];
        $rows = [];

        foreach ($items as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->nama,
                $item->slug,
                $item->jumlah_produk,
                $item->created_at?->format('d/m/Y H:i'),
            ];
        }

        return [$headings, $rows];
    }
}
