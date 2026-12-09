<?php

namespace App\Services;

use App\Models\AktivitasLog;
use Illuminate\Support\Facades\DB;

class AdminActivityService
{
    /**
     * Jalankan aksi perubahan data di dalam database transaction dan catat log aktivitas.
     *
     * @template TReturn
     *
     * @param  callable(): TReturn  $callback
     * @return TReturn
     */
    public function runInTransaction(
        ?int $userId,
        string $aksi,
        string $modul,
        string $keterangan,
        callable $callback,
    ): mixed {
        return DB::transaction(function () use ($userId, $aksi, $modul, $keterangan, $callback): mixed {
            $result = $callback();

            AktivitasLog::create([
                'user_id' => $userId,
                'aksi' => $aksi,
                'modul' => $modul,
                'keterangan' => $keterangan,
            ]);

            return $result;
        });
    }
}
