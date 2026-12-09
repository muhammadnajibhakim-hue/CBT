<?php

namespace App\Models;

use App\Models\Concerns\ResolvesGambarUrl;
use Database\Factories\LayananFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    /** @use HasFactory<LayananFactory> */
    use HasFactory, ResolvesGambarUrl;

    protected $table = 'layanan';

    /** @var list<string> */
    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'icon',
        'gambar',
        'status',
    ];

    /**
     * Hanya layanan berstatus aktif.
     */
    #[Scope]
    protected function aktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Filter layanan berdasarkan nama, kategori, atau deskripsi.
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        if (! is_string($term) || trim($term) === '') {
            return $query;
        }

        $keyword = '%'.trim($term).'%';

        return $query->where(function (Builder $subQuery) use ($keyword): void {
            $subQuery->where('nama', 'like', $keyword)
                ->orWhere('kategori', 'like', $keyword)
                ->orWhere('deskripsi', 'like', $keyword);
        });
    }
}
