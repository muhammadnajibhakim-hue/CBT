<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\KategoriProdukFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriProduk extends Model
{
    /** @use HasFactory<KategoriProdukFactory> */
    use HasFactory, HasUniqueSlug;

    protected $table = 'kategori_produk';

    /** @var list<string> */
    protected $fillable = [
        'nama',
        'slug',
        'jumlah_produk',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_produk' => 'integer',
        ];
    }

    /**
     * Daftar produk dalam kategori ini.
     *
     * @return HasMany<Produk, $this>
     */
    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }

    /**
     * Filter kategori berdasarkan kata kunci nama.
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        if (! is_string($term) || trim($term) === '') {
            return $query;
        }

        $keyword = '%'.trim($term).'%';

        return $query->where('nama', 'like', $keyword);
    }
}
