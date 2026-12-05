<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 191)->index();
            $table->string('author', 191)->index();
            $table->text('description')->nullable();
            $table->decimal('cost', 8, 2)->default(0);

            // No se puede borrar una categoría que tenga libros.
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Inventario: cantidad total y cantidad disponible para reservar.
            $table->unsignedInteger('total_copies')->default(1);
            $table->unsignedInteger('available_copies')->default(1);

            // Imagen original y miniatura (nombre + ruta relativa al disco "public").
            $table->string('image_name', 191)->nullable();
            $table->string('image_path', 191)->nullable();
            $table->string('thumbnail_name', 191)->nullable();
            $table->string('thumbnail_path', 191)->nullable();

            // "Baja" lógica: se conserva el historial de reservas.
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};