<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservationAccessSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $reserve = Permission::firstOrCreate(
                ['name' => 'reservar_libros'],
                ['description' => 'Reservar libros y consultar o cancelar reservas propias'],
            );
            $manage = Permission::firstOrCreate(
                ['name' => 'gestionar_reservas'],
                ['description' => 'Consultar todas las reservas, cancelar y registrar entregas y devoluciones'],
            );

            foreach (Role::whereIn('name', ['Estudiante', 'Profesor'])->get() as $role) {
                $role->permissions()->syncWithoutDetaching([$reserve->id]);
            }

            foreach (Role::whereRaw('LOWER(name) IN (?, ?)', ['administrador', 'admin'])->get() as $role) {
                $role->permissions()->syncWithoutDetaching([$reserve->id, $manage->id]);
            }
        });
    }
}
