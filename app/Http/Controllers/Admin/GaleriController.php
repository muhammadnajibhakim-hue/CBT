<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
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

class GaleriController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
        private readonly ImageUploadService $images,
        private readonly ExportService $exporter,
    ) {}

    /**
     * Tampilkan daftar galeri foto dan form panel tambah/edit.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Galeri::class);

        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();
        $status = $request->string('status')->toString();
        $editId = $request->integer('edit');

        $galleries = Galeri::query()
            ->search($search)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Galeri::query()->distinct()->orderBy('kategori')->pluck('kategori');
        $editingGallery = $editId > 0 ? Galeri::find($editId) : null;

        return view('admin.galeri.index', [
            'galleries' => $galleries,
            'categories' => $categories,
            'editingGallery' => $editingGallery,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Simpan dokumentasi foto galeri baru.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Galeri::class);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'galeri',
            null,
            function (?string $imagePath) use ($request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'created',
                    'Galeri',
                    'Menambahkan foto galeri "'.$validated['judul'].'"',
                    function () use ($validated, $imagePath): Galeri {
                        return Galeri::create([
                            'judul' => $validated['judul'],
                            'kategori' => $validated['kategori'],
                            'deskripsi' => $validated['deskripsi'] ?? null,
                            'gambar' => $imagePath ?? 'images/figma/raw_4.png',
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Dokumentasi galeri berhasil ditambahkan.');
    }

    /**
     * Perbarui data galeri.
     */
    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        Gate::authorize('update', $galeri);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'galeri',
            $galeri->gambar,
            function (?string $imagePath) use ($galeri, $request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'updated',
                    'Galeri',
                    'Memperbarui foto galeri "'.$validated['judul'].'"',
                    function () use ($galeri, $validated, $imagePath): void {
                        $galeri->update([
                            'judul' => $validated['judul'],
                            'kategori' => $validated['kategori'],
                            'deskripsi' => $validated['deskripsi'] ?? null,
                            'gambar' => $imagePath,
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Dokumentasi galeri berhasil diperbarui.');
    }

    /**
     * Hapus item galeri.
     */
    public function destroy(Request $request, Galeri $galeri): RedirectResponse
    {
        Gate::authorize('delete', $galeri);

        $judul = $galeri->judul;
        $gambar = $galeri->gambar;

        $this->activity->runInTransaction(
            $request->user()?->id,
            'deleted',
            'Galeri',
            'Menghapus foto galeri "'.$judul.'"',
            function () use ($galeri): void {
                $galeri->delete();
            },
        );

        $this->images->deleteStoredImage($gambar);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Dokumentasi galeri berhasil dihapus.');
    }

    /**
     * Ekspor data galeri ke PDF.
     */
    public function exportPdf(Request $request): Response
    {
        Gate::authorize('export', Galeri::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Galeri',
            'Mengekspor data galeri ke PDF',
            fn (): bool => true,
        );

        return $this->exporter->exportPdf(
            'Laporan Data Galeri',
            $headings,
            $rows,
            'laporan-galeri.pdf',
        );
    }

    /**
     * Ekspor data galeri ke Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('export', Galeri::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Galeri',
            'Mengekspor data galeri ke Excel',
            fn (): bool => true,
        );

        return $this->exporter->exportExcel(
            'Data Galeri',
            $headings,
            $rows,
            'laporan-galeri.xlsx',
        );
    }

    /**
     * @return array{0: list<string>, 1: list<list<string|int|null>>}
     */
    private function buildExportPayload(Request $request): array
    {
        $items = Galeri::query()
            ->search($request->string('q')->toString())
            ->when($request->string('kategori')->toString() !== '', fn ($query) => $query->where('kategori', $request->string('kategori')->toString()))
            ->when($request->string('status')->toString() !== '', fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->get();

        $headings = ['No', 'Judul', 'Kategori', 'Status', 'Deskripsi', 'Tanggal Dibuat'];
        $rows = [];

        foreach ($items as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->judul,
                $item->kategori,
                ucfirst($item->status),
                Str::limit((string) ($item->deskripsi ?? '-'), 120),
                $item->created_at?->format('d/m/Y H:i'),
            ];
        }

        return [$headings, $rows];
    }
}
