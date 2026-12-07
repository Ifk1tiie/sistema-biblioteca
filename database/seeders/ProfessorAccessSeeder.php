<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfessorAccessSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $professorRole = Role::firstOrCreate(
                ['name' => 'Profesor'],
                ['description' => 'Cuenta vinculada a una ficha de profesor'],
            );

            $viewBooks = Permission::firstOrCreate(
                ['name' => 'ver_libros'],
                ['description' => 'Consultar y buscar libros, ver detalles y exportar a Excel'],
            );
            $professorRole->permissions()->syncWithoutDetaching([$viewBooks->id]);

            $manageProfessors = Permission::firstOrCreate(
                ['name' => 'gestionar_profesores'],
                ['description' => 'Registrar, consultar, editar y eliminar profesores'],
            );

            foreach (Role::whereRaw('LOWER(name) IN (?, ?)', ['administrador', 'admin'])->get() as $adminRole) {
                $adminRole->permissions()->syncWithoutDetaching([$manageProfessors->id]);
            }
        });
    }
}
