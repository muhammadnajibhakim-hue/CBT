<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\ResolvesGambarUrl;
use Database\Factories\ProdukFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    /** @use HasFactory<ProdukFactory> */
    use HasFactory, HasUniqueSlug, ResolvesGambarUrl;

    protected $table = 'produk';

    /** @var list<string> */
    protected $fillable = [
        'kategori_id',
        'nama',
        'slug',
        'deskripsi',
        'gambar',
        'status',
    ];

    /**
     * Kategori produk induk.
     *
     * @return BelongsTo<KategoriProduk, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }

    /**
     * Hanya produk dengan status aktif.
     */
    #[Scope]
    protected function aktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Filter produk berdasarkan kata kunci nama atau deskripsi.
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
                ->orWhere('deskripsi', 'like', $keyword);
        });
    }
}
