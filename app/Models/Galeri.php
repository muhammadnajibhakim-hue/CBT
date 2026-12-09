<?php

namespace App\Models;

use App\Models\Concerns\ResolvesGambarUrl;
use Database\Factories\GaleriFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    /** @use HasFactory<GaleriFactory> */
    use HasFactory, ResolvesGambarUrl;

    protected $table = 'galeri';

    /** @var list<string> */
    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'gambar',
        'status',
    ];

    /**
     * Hanya galeri yang aktif ditampilkan.
     */
    #[Scope]
    protected function aktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Filter galeri berdasarkan judul, kategori, atau deskripsi.
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        if (! is_string($term) || trim($term) === '') {
            return $query;
        }

        $keyword = '%'.trim($term).'%';

        return $query->where(function (Builder $subQuery) use ($keyword): void {
            $subQuery->where('judul', 'like', $keyword)
                ->orWhere('kategori', 'like', $keyword)
                ->orWhere('deskripsi', 'like', $keyword);
        });
    }
}
