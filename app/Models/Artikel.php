<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\ResolvesGambarUrl;
use Database\Factories\ArtikelFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artikel extends Model
{
    /** @use HasFactory<ArtikelFactory> */
    use HasFactory, HasUniqueSlug, ResolvesGambarUrl;

    protected $table = 'artikel';

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'isi',
        'gambar',
        'status',
    ];

    /**
     * Penulis artikel.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Hanya artikel yang sudah dipublikasikan.
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', 'publish');
    }

    /**
     * Filter artikel berdasarkan judul, kategori, atau isi.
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
                ->orWhere('isi', 'like', $keyword);
        });
    }
}
