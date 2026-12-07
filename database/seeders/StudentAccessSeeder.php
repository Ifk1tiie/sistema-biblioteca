<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentAccessSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $studentRole = Role::firstOrCreate(
                ['name' => 'Estudiante'],
                ['description' => 'Cuenta vinculada a una ficha de estudiante'],
            );

            $viewBooks = Permission::firstOrCreate(
                ['name' => 'ver_libros'],
                ['description' => 'Consultar y buscar libros, ver detalles y exportar a Excel'],
            );
            $studentRole->permissions()->syncWithoutDetaching([$viewBooks->id]);

            $manageStudents = Permission::firstOrCreate(
                ['name' => 'gestionar_estudiantes'],
                ['description' => 'Registrar, consultar, editar y eliminar estudiantes'],
            );

            foreach (Role::whereRaw('LOWER(name) IN (?, ?)', ['administrador', 'admin'])->get() as $adminRole) {
                $adminRole->permissions()->syncWithoutDetaching([$manageStudents->id]);
            }
        });
    }
}
