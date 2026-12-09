<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use App\Services\AdminActivityService;
use App\Services\ExportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KontakController extends Controller
{
    public function __construct(
        private readonly AdminActivityService $activity,
        private readonly ExportService $exporter,
    ) {}

    /**
     * Tampilkan daftar pesan kontak masuk dari pengunjung.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Kontak::class);

        $search = $request->string('q')->toString();
        $status = $request->string('status')->toString();
        $lihatId = $request->integer('lihat');

        $messages = Kontak::query()
            ->search($search)
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $selectedMessage = $lihatId > 0 ? Kontak::find($lihatId) : null;

        return view('admin.kontak.index', [
            'messages' => $messages,
            'selectedMessage' => $selectedMessage,
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Tandai pesan kontak sebagai sudah dibaca.
     */
    public function markRead(Request $request, Kontak $kontak): RedirectResponse
    {
        Gate::authorize('update', $kontak);

        if ($kontak->status !== 'dibaca') {
            $this->activity->runInTransaction(
                $request->user()?->id,
                'updated',
                'Kontak',
                'Menandai pesan dari "'.$kontak->nama.'" sebagai dibaca',
                function () use ($kontak): void {
                    $kontak->update(['status' => 'dibaca']);
                },
            );
        }

        return redirect()
            ->route('admin.kontak.index', ['lihat' => $kontak->id])
            ->with('success', 'Status pesan berhasil diperbarui menjadi dibaca.');
    }

    /**
     * Hapus pesan kontak.
     */
    public function destroy(Request $request, Kontak $kontak): RedirectResponse
    {
        Gate::authorize('delete', $kontak);

        $nama = $kontak->nama;

        $this->activity->runInTransaction(
            $request->user()?->id,
            'deleted',
            'Kontak',
            'Menghapus pesan kontak dari "'.$nama.'"',
            function () use ($kontak): void {
                $kontak->delete();
            },
        );

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }

    /**
     * Ekspor pesan kontak ke PDF.
     */
    public function exportPdf(Request $request): Response
    {
        Gate::authorize('export', Kontak::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Kontak',
            'Mengekspor data pesan kontak ke PDF',
            fn (): bool => true,
        );

        return $this->exporter->exportPdf(
            'Laporan Pesan Kontak Pengunjung',
            $headings,
            $rows,
            'laporan-kontak.pdf',
        );
    }

    /**
     * Ekspor pesan kontak ke Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('export', Kontak::class);

        [$headings, $rows] = $this->buildExportPayload($request);

        $this->activity->runInTransaction(
            $request->user()?->id,
            'exported',
            'Kontak',
            'Mengekspor data pesan kontak ke Excel',
            fn (): bool => true,
        );

        return $this->exporter->exportExcel(
            'Data Pesan Kontak',
            $headings,
            $rows,
            'laporan-kontak.xlsx',
        );
    }

    /**
     * @return array{0: list<string>, 1: list<list<string|int|null>>}
     */
    private function buildExportPayload(Request $request): array
    {
        $items = Kontak::query()
            ->search($request->string('q')->toString())
            ->when($request->string('status')->toString() !== '', fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->get();

        $headings = ['No', 'Nama Pengirim', 'Email', 'No. HP', 'Subjek', 'Status', 'Pesan', 'Tanggal Masuk'];
        $rows = [];

        foreach ($items as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->nama,
                $item->email,
                $item->no_hp ?? '-',
                $item->subjek ?? '-',
                ucfirst($item->status),
                Str::limit($item->pesan, 120),
                $item->created_at?->format('d/m/Y H:i'),
            ];
        }

        return [$headings, $rows];
    }
}
