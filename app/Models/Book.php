<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

// Modelo que representa los libros almacenados en la base de datos.
class Book extends Model
{
    // Permite eliminar libros de forma lógica sin borrarlos permanentemente.
    use SoftDeletes;

    // Define los campos que pueden asignarse de manera masiva.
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

    // Establece el tipo de dato que tendrá cada atributo al consultarlo.
    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2', // Convierte el costo a decimal con dos posiciones.
            'total_copies' => 'integer', // Convierte el total de ejemplares a entero.
            'available_copies' => 'integer', // Convierte los ejemplares disponibles a entero.
        ];
    }

    // Define la relación: cada libro pertenece a una categoría.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* ---------- Disponibilidad (la usará el módulo de reservas) ---------- */

    // Comprueba si el libro tiene al menos un ejemplar disponible.
    public function isAvailable(): bool
    {
        return $this->available_copies > 0;
    }

    /** Ejemplares que están prestados/reservados en este momento. */
    public function getLoanedCopiesAttribute(): int
    {
        // Calcula los ejemplares prestados o reservados restando los disponibles al total.
        return $this->total_copies - $this->available_copies;
    }

    /* ---------- URLs de imágenes ---------- */

    // Genera la URL pública de la imagen principal del libro.
    public function getImageUrlAttribute(): ?string
    {
        // Si existe una ruta de imagen, genera su URL; de lo contrario, devuelve null.
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }

    // Genera la URL pública de la miniatura del libro.
    public function getThumbnailUrlAttribute(): ?string
    {
        // Si existe una ruta de miniatura, genera su URL; de lo contrario, devuelve null.
        return $this->thumbnail_path ? asset('storage/'.$this->thumbnail_path) : null;
    }

    /* ---------- Búsqueda y filtros ---------- */

    /**
     * Filtros del catálogo (los usan el listado y la exportación a Excel).
     * $filters: q, field (todos|titulo|autor|tema), category_id, availability (disponible|no_disponible)
     */
    // Aplica los filtros de búsqueda al catálogo de libros.
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        // Obtiene el término de búsqueda y elimina los espacios sobrantes.
        $term = trim((string) ($filters['q'] ?? ''));

        // Define el campo en el que se realizará la búsqueda; por defecto, busca en todos.
        $field = $filters['field'] ?? 'todos';

        // Solo aplica la búsqueda si se ingresó algún término.
        if ($term !== '') {
            // Escapa % y _ para que se busquen como texto normal.
            $like = '%'.addcslashes($term, '%_\\').'%';

            // Agrupa las condiciones de búsqueda para aplicar los campos seleccionados.
            $query->where(function (Builder $q) use ($like, $field) {

                // Busca por título cuando se selecciona "todos" o "titulo".
                if (in_array($field, ['todos', 'titulo'], true)) {
                    $q->orWhere('title', 'like', $like);
                }

                // Busca por autor cuando se selecciona "todos" o "autor".
                if (in_array($field, ['todos', 'autor'], true)) {
                    $q->orWhere('author', 'like', $like);
                }

                // "Tema" = descripción del libro o nombre de su categoría.
                if (in_array($field, ['todos', 'tema'], true)) {
                    $q->orWhere('description', 'like', $like)
                      // También busca coincidencias en el nombre de la categoría relacionada.
                      ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', $like));
                }
            });
        }

        // Filtra los libros por categoría cuando se proporciona un identificador.
        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        // Muestra únicamente los libros que tienen ejemplares disponibles.
        if (($filters['availability'] ?? '') === 'disponible') {
            $query->where('available_copies', '>', 0);

        // Muestra los libros que no tienen ejemplares disponibles.
        } elseif (($filters['availability'] ?? '') === 'no_disponible') {
            $query->where('available_copies', '<=', 0);
        }

        // Devuelve la consulta con todos los filtros aplicados.
        return $query;
    }
}