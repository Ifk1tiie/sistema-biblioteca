<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Módulo de catálogo (Integrante 3): permisos, categorías y libros de ejemplo.
 * Ejecutar con:  php artisan db:seed --class=CatalogSeeder
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Permisos del módulo
        $permissions = collect([
            'ver_libros'          => 'Consultar y buscar libros, ver detalles y exportar a Excel',
            'gestionar_libros'    => 'Registrar, editar y dar de baja libros',
            'gestionar_categorias' => 'Administrar las categorías de libros',
        ])->map(fn ($description, $name) => Permission::firstOrCreate(
            ['name' => $name],
            ['description' => $description]
        ));

        // Si ya existe un rol de administrador, se le asignan automáticamente.
        $admin = Role::whereIn('name', ['Administrador', 'administrador', 'Admin', 'admin'])->first();
        $admin?->permissions()->syncWithoutDetaching($permissions->pluck('id'));

        // 2) Categorías pedidas en el enunciado
        $categories = collect(['Química', 'Sistemas', 'Lógica', 'Matemática', 'Estadística'])
            ->mapWithKeys(fn ($name) => [$name => Category::firstOrCreate(['name' => $name])]);

        // 3) Libros de ejemplo (sin imagen; se pueden editar para subirla)
        $demo = [
            ['Introducción a Python', 'Mark Lutz', 'Sistemas', 35.00, 'Fundamentos de programación', 10, 7],
            ['Química General', 'Raymond Chang', 'Química', 48.50, 'Principios de química general', 5, 5],
            ['Lógica Matemática', 'Irving Copi', 'Lógica', 29.90, 'Introducción a la lógica formal', 4, 0],
            ['Cálculo de una variable', 'James Stewart', 'Matemática', 62.00, 'Límites, derivadas e integrales', 8, 3],
            ['Estadística para ingenieros', 'Douglas Montgomery', 'Estadística', 55.25, 'Probabilidad y estadística aplicada', 6, 6],
        ];

        foreach ($demo as [$title, $author, $category, $cost, $description, $total, $available]) {
            Book::firstOrCreate(
                ['title' => $title, 'author' => $author],
                [
                    'category_id'      => $categories[$category]->id,
                    'cost'             => $cost,
                    'description'      => $description,
                    'total_copies'     => $total,
                    'available_copies' => $available,
                ]
            );
        }
    }
}