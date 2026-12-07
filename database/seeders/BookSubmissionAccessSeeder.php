<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSubmissionAccessSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $submit = Permission::firstOrCreate(
                ['name' => 'solicitar_libros'],
                ['description' => 'Solicitar libros sin ejemplares o títulos fuera del catálogo'],
            );
            $manage = Permission::firstOrCreate(
                ['name' => 'gestionar_solicitudes_libros'],
                ['description' => 'Consultar, aprobar y rechazar solicitudes de libros'],
            );

            foreach (Role::whereIn('name', ['Estudiante', 'Profesor'])->get() as $role) {
                $role->permissions()->syncWithoutDetaching([$submit->id]);
            }

            foreach (Role::whereRaw('LOWER(name) IN (?, ?)', ['administrador', 'admin'])->get() as $role) {
                $role->permissions()->syncWithoutDetaching([$manage->id]);
            }
        });
    }
}
