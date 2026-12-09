<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Services\AdminActivityService;
use App\Services\ExportService;
use App\Services\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProdukController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
        private readonly ImageUploadService $images,
        private readonly ExportService $exporter,
    ) {}

    /**
     * Tampilkan data produk dengan filter, pencarian, dan form panel kanan.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Produk::class);

        $search = $request->string('q')->toString();
        $kategoriId = $request->integer('kategori_id');
        $status = $request->string('status')->toString();
        $editId = $request->integer('edit');

        $products = Produk::query()
            ->with('kategori')
            ->search($search)
            ->when($kategoriId > 0, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = KategoriProduk::orderBy('nama')->get();
        $editingProduct = $editId > 0 ? Produk::find($editId) : null;

        return view('admin.produk.index', [
            'products' => $products,
            'categories' => $categories,
            'editingProduct' => $editingProduct,
            'filters' => [
                'q' => $search,
                'kategori_id' => $kategoriId,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Simpan produk baru ke database di dalam transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Produk::class);

        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori_produk,id'],
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'produk',
            null,
            function (?string $imagePath) use ($request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'created',
                    'Produk',
                    'Menambahkan produk "'.$validated['nama'].'"',
                    function () use ($validated, $imagePath): Produk {
                        return Produk::create([
                            'kategori_id' => $validated['kategori_id'],
                            'nama' => $validated['nama'],
                            'slug' => Produk::generateUniqueSlug($validated['nama']),
                            'deskripsi' => $validated['deskripsi'],
                            'gambar' => $imagePath ?? 'images/figma/content-1.png',
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk berhasil ditambahkan.');
    }

    /**
     * Perbarui data produk yang ada.
     */
    public function update(Request $request, Produk $produk): RedirectResponse
    {
        Gate::authorize('update', $produk);

        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori_produk,id'],
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'produk',
            $produk->gambar,
            function (?string $imagePath) use ($produk, $request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'updated',
                    'Produk',
                    'Memperbarui produk "'.$validated['nama'].'"',
                    function () use ($produk, $validated, $imagePath): void {
                        $produk->update([
                            'kategori_id' => $validated['kategori_id'],
                            'nama' => $validated['nama'],
                            'slug' => Produk::generateUniqueSlug($validated['nama'], $produk->id),
                            'deskripsi' => $validated['deskripsi'],
                            'gambar' => $imagePath,
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Hapus data produk dari database.
     */
    public function destroy(Request $request, Produk $produk): RedirectResponse
    {
        Gate::authorize('delete', $produk);

        $nama = $produk->nama;
        $gambar = $produk->gambar;

        $this->activity->runInTransaction(
            $request->user()?->id,
            'deleted',
            'Produk',
            'Menghapus produk "'.$nama.'"',
            function () use ($produk): void {
                $produk->delete();
            },
        );

        $this->images->deleteStoredImage($gambar);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk berhasil dihapus.');
    }

    /**
     * Ekspor data produk ke PDF.
     */
    public function exportPdf(Request $request): Response
    {
        Gate::authorize('export', Produk::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Produk',
            'Mengekspor data produk ke PDF',
            fn (): bool => true,
        );

        return $this->exporter->exportPdf(
            'Laporan Data Produk',
            $headings,
            $rows,
            'laporan-produk.pdf',
        );
    }

    /**
     * Ekspor data produk ke Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('export', Produk::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Produk',
            'Mengekspor data produk ke Excel',
            fn (): bool => true,
        );

        return $this->exporter->exportExcel(
            'Data Produk',
            $headings,
            $rows,
            'laporan-produk.xlsx',
        );
    }

    /**
     * @return array{0: list<string>, 1: list<list<string|int|null>>}
     */
    private function buildExportPayload(Request $request): array
    {
        $items = Produk::query()
            ->with('kategori')
            ->search($request->string('q')->toString())
            ->when($request->integer('kategori_id') > 0, fn ($query) => $query->where('kategori_id', $request->integer('kategori_id')))
            ->when($request->string('status')->toString() !== '', fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->get();

        $headings = ['No', 'Nama Produk', 'Kategori', 'Status', 'Deskripsi Ringkas', 'Tanggal Dibuat'];
        $rows = [];

        foreach ($items as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->nama,
                $item->kategori?->nama ?? '-',
                ucfirst($item->status),
                Str::limit($item->deskripsi, 120),
                $item->created_at?->format('d/m/Y H:i'),
            ];
        }

        return [$headings, $rows];
    }
}
