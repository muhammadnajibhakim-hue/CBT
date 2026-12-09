<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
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

class ArtikelController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
        private readonly ImageUploadService $images,
        private readonly ExportService $exporter,
    ) {}

    /**
     * Tampilkan daftar artikel dan form panel tambah/edit.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Artikel::class);

        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();
        $status = $request->string('status')->toString();
        $editId = $request->integer('edit');

        $articles = Artikel::query()
            ->with('user')
            ->search($search)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Artikel::query()->distinct()->orderBy('kategori')->pluck('kategori');
        $editingArticle = $editId > 0 ? Artikel::find($editId) : null;

        return view('admin.artikel.index', [
            'articles' => $articles,
            'categories' => $categories,
            'editingArticle' => $editingArticle,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Simpan artikel baru.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Artikel::class);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'status' => ['required', Rule::in(['publish', 'draft'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $userId = (int) $request->user()?->id;

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'artikel',
            null,
            function (?string $imagePath) use ($request, $validated, $userId): void {
                $this->activity->runInTransaction(
                    $userId,
                    'created',
                    'Artikel',
                    'Menambahkan artikel "'.$validated['judul'].'"',
                    function () use ($validated, $imagePath, $userId): Artikel {
                        return Artikel::create([
                            'user_id' => $userId,
                            'judul' => $validated['judul'],
                            'slug' => Artikel::generateUniqueSlug($validated['judul']),
                            'kategori' => $validated['kategori'],
                            'isi' => $validated['isi'],
                            'gambar' => $imagePath ?? 'images/figma/raw_7.jpeg',
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil disimpan.');
    }

    /**
     * Perbarui data artikel.
     */
    public function update(Request $request, Artikel $artikel): RedirectResponse
    {
        Gate::authorize('update', $artikel);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'status' => ['required', Rule::in(['publish', 'draft'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'artikel',
            $artikel->gambar,
            function (?string $imagePath) use ($artikel, $request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'updated',
                    'Artikel',
                    'Memperbarui artikel "'.$validated['judul'].'"',
                    function () use ($artikel, $validated, $imagePath): void {
                        $artikel->update([
                            'judul' => $validated['judul'],
                            'slug' => Artikel::generateUniqueSlug($validated['judul'], $artikel->id),
                            'kategori' => $validated['kategori'],
                            'isi' => $validated['isi'],
                            'gambar' => $imagePath,
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Hapus artikel dari database.
     */
    public function destroy(Request $request, Artikel $artikel): RedirectResponse
    {
        Gate::authorize('delete', $artikel);

        $judul = $artikel->judul;
        $gambar = $artikel->gambar;

        $this->activity->runInTransaction(
            $request->user()?->id,
            'deleted',
            'Artikel',
            'Menghapus artikel "'.$judul.'"',
            function () use ($artikel): void {
                $artikel->delete();
            },
        );

        $this->images->deleteStoredImage($gambar);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Ekspor data artikel ke PDF.
     */
    public function exportPdf(Request $request): Response
    {
        Gate::authorize('export', Artikel::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Artikel',
            'Mengekspor data artikel ke PDF',
            fn (): bool => true,
        );

        return $this->exporter->exportPdf(
            'Laporan Data Artikel',
            $headings,
            $rows,
            'laporan-artikel.pdf',
        );
    }

    /**
     * Ekspor data artikel ke Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('export', Artikel::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Artikel',
            'Mengekspor data artikel ke Excel',
            fn (): bool => true,
        );

        return $this->exporter->exportExcel(
            'Data Artikel',
            $headings,
            $rows,
            'laporan-artikel.xlsx',
        );
    }

    /**
     * @return array{0: list<string>, 1: list<list<string|int|null>>}
     */
    private function buildExportPayload(Request $request): array
    {
        $items = Artikel::query()
            ->with('user')
            ->search($request->string('q')->toString())
            ->when($request->string('kategori')->toString() !== '', fn ($query) => $query->where('kategori', $request->string('kategori')->toString()))
            ->when($request->string('status')->toString() !== '', fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->get();

        $headings = ['No', 'Judul Artikel', 'Kategori', 'Penulis', 'Status', 'Ringkasan', 'Tanggal Dibuat'];
        $rows = [];

        foreach ($items as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->judul,
                $item->kategori,
                $item->user?->name ?? 'Admin',
                ucfirst($item->status),
                Str::limit(strip_tags($item->isi), 120),
                $item->created_at?->format('d/m/Y H:i'),
            ];
        }

        return [$headings, $rows];
    }
}
