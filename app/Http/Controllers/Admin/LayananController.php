<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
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

class LayananController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
        private readonly ImageUploadService $images,
        private readonly ExportService $exporter,
    ) {}

    /**
     * Tampilkan data layanan dan form panel tambah/edit.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Layanan::class);

        $search = $request->string('q')->toString();
        $kategori = $request->string('kategori')->toString();
        $status = $request->string('status')->toString();
        $editId = $request->integer('edit');

        $services = Layanan::query()
            ->search($search)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Layanan::query()->distinct()->orderBy('kategori')->pluck('kategori');
        $editingService = $editId > 0 ? Layanan::find($editId) : null;

        return view('admin.layanan.index', [
            'services' => $services,
            'categories' => $categories,
            'editingService' => $editingService,
            'filters' => [
                'q' => $search,
                'kategori' => $kategori,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Simpan layanan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Layanan::class);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'layanan',
            null,
            function (?string $imagePath) use ($request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'created',
                    'Layanan',
                    'Menambahkan layanan "'.$validated['nama'].'"',
                    function () use ($validated, $imagePath): Layanan {
                        return Layanan::create([
                            'nama' => $validated['nama'],
                            'kategori' => $validated['kategori'],
                            'deskripsi' => $validated['deskripsi'],
                            'icon' => $validated['icon'] ?? 'wheat.svg',
                            'gambar' => $imagePath ?? 'images/figma/content-2.png',
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan.');
    }

    /**
     * Perbarui data layanan.
     */
    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        Gate::authorize('update', $layanan);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->images->persistWithReplacement(
            $request->file('gambar'),
            'layanan',
            $layanan->gambar,
            function (?string $imagePath) use ($layanan, $request, $validated): void {
                $this->activity->runInTransaction(
                    $request->user()?->id,
                    'updated',
                    'Layanan',
                    'Memperbarui layanan "'.$validated['nama'].'"',
                    function () use ($layanan, $validated, $imagePath): void {
                        $layanan->update([
                            'nama' => $validated['nama'],
                            'kategori' => $validated['kategori'],
                            'deskripsi' => $validated['deskripsi'],
                            'icon' => $validated['icon'] ?? $layanan->icon,
                            'gambar' => $imagePath,
                            'status' => $validated['status'],
                        ]);
                    },
                );
            },
        );

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    /**
     * Hapus data layanan.
     */
    public function destroy(Request $request, Layanan $layanan): RedirectResponse
    {
        Gate::authorize('delete', $layanan);

        $nama = $layanan->nama;
        $gambar = $layanan->gambar;

        $this->activity->runInTransaction(
            $request->user()?->id,
            'deleted',
            'Layanan',
            'Menghapus layanan "'.$nama.'"',
            function () use ($layanan): void {
                $layanan->delete();
            },
        );

        $this->images->deleteStoredImage($gambar);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Data layanan berhasil dihapus.');
    }

    /**
     * Ekspor data layanan ke PDF.
     */
    public function exportPdf(Request $request): Response
    {
        Gate::authorize('export', Layanan::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Layanan',
            'Mengekspor data layanan ke PDF',
            fn (): bool => true,
        );

        return $this->exporter->exportPdf(
            'Laporan Data Layanan',
            $headings,
            $rows,
            'laporan-layanan.pdf',
        );
    }

    /**
     * Ekspor data layanan ke Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('export', Layanan::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Layanan',
            'Mengekspor data layanan ke Excel',
            fn (): bool => true,
        );

        return $this->exporter->exportExcel(
            'Data Layanan',
            $headings,
            $rows,
            'laporan-layanan.xlsx',
        );
    }

    /**
     * @return array{0: list<string>, 1: list<list<string|int|null>>}
     */
    private function buildExportPayload(Request $request): array
    {
        $items = Layanan::query()
            ->search($request->string('q')->toString())
            ->when($request->string('kategori')->toString() !== '', fn ($query) => $query->where('kategori', $request->string('kategori')->toString()))
            ->when($request->string('status')->toString() !== '', fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->get();

        $headings = ['No', 'Nama Layanan', 'Kategori', 'Icon', 'Status', 'Deskripsi Ringkas', 'Tanggal Dibuat'];
        $rows = [];

        foreach ($items as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->nama,
                $item->kategori,
                $item->icon ?? '-',
                ucfirst($item->status),
                Str::limit($item->deskripsi, 120),
                $item->created_at?->format('d/m/Y H:i'),
            ];
        }

        return [$headings, $rows];
    }
}
