<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'author',
        'description',
        'cost',
        'category_id',
        'total_copies',
        'available_copies',
        'image_name',
        'image_path',
        'thumbnail_name',
        'thumbnail_path',
    ];

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
            'total_copies' => 'integer',
            'available_copies' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* ---------- Disponibilidad (la usará el módulo de reservas) ---------- */

    public function isAvailable(): bool
    {
        return $this->available_copies > 0;
    }

    /** Ejemplares que están prestados/reservados en este momento. */
    public function getLoanedCopiesAttribute(): int
    {
        return $this->total_copies - $this->available_copies;
    }

    /* ---------- URLs de imágenes ---------- */

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path ? asset('storage/'.$this->thumbnail_path) : null;
    }

    /* ---------- Búsqueda y filtros ---------- */

    /**
     * Filtros del catálogo (los usan el listado y la exportación a Excel).
     * $filters: q, field (todos|titulo|autor|tema), category_id, availability (disponible|no_disponible)
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $term = trim((string) ($filters['q'] ?? ''));
        $field = $filters['field'] ?? 'todos';

        if ($term !== '') {
            // Escapa % y _ para que se busquen como texto normal.
            $like = '%'.addcslashes($term, '%_\\').'%';

            $query->where(function (Builder $q) use ($like, $field) {
                if (in_array($field, ['todos', 'titulo'], true)) {
                    $q->orWhere('title', 'like', $like);
                }
                if (in_array($field, ['todos', 'autor'], true)) {
                    $q->orWhere('author', 'like', $like);
                }
                // "Tema" = descripción del libro o nombre de su categoría.
                if (in_array($field, ['todos', 'tema'], true)) {
                    $q->orWhere('description', 'like', $like)
                      ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', $like));
                }
            });
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (($filters['availability'] ?? '') === 'disponible') {
            $query->where('available_copies', '>', 0);
        } elseif (($filters['availability'] ?? '') === 'no_disponible') {
            $query->where('available_copies', '<=', 0);
        }

        return $query;
    }
}