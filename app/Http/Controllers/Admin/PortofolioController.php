<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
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

class PortofolioController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
        private readonly ImageUploadService $images,
        private readonly ExportService $exporter,
    ) {}

    /**
     * Tampilkan daftar portofolio dan form panel tambah/edit.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Portofolio::class);

        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();
        $status = $request->string('status')->toString();
        $editId = $request->integer('edit');

        $portfolios = Portofolio::query()
            ->search($search)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Portofolio::query()->distinct()->orderBy('kategori')->pluck('kategori');
        $editingPortfolio = $editId > 0 ? Portofolio::find($editId) : null;

        return view('admin.portofolio.index', [
            'portfolios' => $portfolios,
            'categories' => $categories,
            'editingPortfolio' => $editingPortfolio,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Simpan portofolio proyek baru.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Portofolio::class);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'link' => ['nullable', 'url', 'max:255'],
            'status' => ['required', Rule::in(['publish', 'draft'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'portofolio',
            null,
            function (?string $imagePath) use ($request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'created',
                    'Portofolio',
                    'Menambahkan portofolio "'.$validated['judul'].'"',
                    function () use ($validated, $imagePath): Portofolio {
                        return Portofolio::create([
                            'judul' => $validated['judul'],
                            'slug' => Portofolio::generateUniqueSlug($validated['judul']),
                            'kategori' => $validated['kategori'],
                            'deskripsi' => $validated['deskripsi'],
                            'gambar' => $imagePath ?? 'images/figma/content-4.png',
                            'link' => $validated['link'] ?? null,
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.portofolio.index')
            ->with('success', 'Data portofolio berhasil ditambahkan.');
    }

    /**
     * Perbarui data portofolio proyek.
     */
    public function update(Request $request, Portofolio $portofolio): RedirectResponse
    {
        Gate::authorize('update', $portofolio);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'link' => ['nullable', 'url', 'max:255'],
            'status' => ['required', Rule::in(['publish', 'draft'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'portofolio',
            $portofolio->gambar,
            function (?string $imagePath) use ($portofolio, $request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'updated',
                    'Portofolio',
                    'Memperbarui portofolio "'.$validated['judul'].'"',
                    function () use ($portofolio, $validated, $imagePath): void {
                        $portofolio->update([
                            'judul' => $validated['judul'],
                            'slug' => Portofolio::generateUniqueSlug($validated['judul'], $portofolio->id),
                            'kategori' => $validated['kategori'],
                            'deskripsi' => $validated['deskripsi'],
                            'gambar' => $imagePath,
                            'link' => $validated['link'] ?? null,
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.portofolio.index')
            ->with('success', 'Data portofolio berhasil diperbarui.');
    }

    /**
     * Hapus data portofolio proyek.
     */
    public function destroy(Request $request, Portofolio $portofolio): RedirectResponse
    {
        Gate::authorize('delete', $portofolio);

        $judul = $portofolio->judul;
        $gambar = $portofolio->gambar;

        $this->activity->runInTransaction(
            $request->user()?->id,
            'deleted',
            'Portofolio',
            'Menghapus portofolio "'.$judul.'"',
            function () use ($portofolio): void {
                $portofolio->delete();
            },
        );

        $this->images->deleteStoredImage($gambar);

        return redirect()
            ->route('admin.portofolio.index')
            ->with('success', 'Data portofolio berhasil dihapus.');
    }

    /**
     * Ekspor data portofolio ke PDF.
     */
    public function exportPdf(Request $request): Response
    {
        Gate::authorize('export', Portofolio::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Portofolio',
            'Mengekspor data portofolio ke PDF',
            fn (): bool => true,
        );

        return $this->exporter->exportPdf(
            'Laporan Data Portofolio',
            $headings,
            $rows,
            'laporan-portofolio.pdf',
        );
    }

    /**
     * Ekspor data portofolio ke Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('export', Portofolio::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Portofolio',
            'Mengekspor data portofolio ke Excel',
            fn (): bool => true,
        );

        return $this->exporter->exportExcel(
            'Data Portofolio',
            $headings,
            $rows,
            'laporan-portofolio.xlsx',
        );
    }

    /**
     * @return array{0: list<string>, 1: list<list<string|int|null>>}
     */
    private function buildExportPayload(Request $request): array
    {
        $items = Portofolio::query()
            ->search($request->string('q')->toString())
            ->when($request->string('kategori')->toString() !== '', fn ($query) => $query->where('kategori', $request->string('kategori')->toString()))
            ->when($request->string('status')->toString() !== '', fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->get();

        $headings = ['No', 'Judul Proyek', 'Kategori', 'Link', 'Status', 'Deskripsi Ringkas', 'Tanggal Dibuat'];
        $rows = [];

        foreach ($items as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->judul,
                $item->kategori,
                $item->link ?? '-',
                ucfirst($item->status),
                Str::limit($item->deskripsi, 120),
                $item->created_at?->format('d/m/Y H:i'),
            ];
        }

        return [$headings, $rows];
    }
}
