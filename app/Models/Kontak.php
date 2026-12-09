<?php

namespace App\Models;

use Database\Factories\KontakFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    /** @use HasFactory<KontakFactory> */
    use HasFactory;

    protected $table = 'kontak';

    /** @var list<string> */
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'subjek',
        'pesan',
        'status',
    ];

    /**
     * Pesan kontak yang belum dibaca.
     */
    #[Scope]
    protected function baru(Builder $query): Builder
    {
        return $query->where('status', 'baru');
    }

    /**
     * Filter pesan kontak berdasarkan pengirim, email, subjek, atau pesan.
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
                ->orWhere('email', 'like', $keyword)
                ->orWhere('subjek', 'like', $keyword)
                ->orWhere('pesan', 'like', $keyword);
        });
    }
}
