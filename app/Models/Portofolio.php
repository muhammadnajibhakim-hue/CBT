<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\ResolvesGambarUrl;
use Database\Factories\PortofolioFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    /** @use HasFactory<PortofolioFactory> */
    use HasFactory, HasUniqueSlug, ResolvesGambarUrl;

    protected $table = 'portofolio';

    /** @var list<string> */
    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'deskripsi',
        'gambar',
        'link',
        'status',
    ];

    /**
     * Hanya portofolio yang dipublikasikan.
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', 'publish');
    }

    /**
     * Filter portofolio berdasarkan judul, kategori, atau deskripsi.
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
