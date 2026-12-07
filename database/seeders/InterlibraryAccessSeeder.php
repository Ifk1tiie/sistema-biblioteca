<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InterlibraryAccessSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $permission = Permission::firstOrCreate(
                ['name' => 'gestionar_interbibliotecarios'],
                ['description' => 'Registrar y gestionar préstamos interbibliotecarios'],
            );

            foreach (Role::whereRaw('LOWER(name) IN (?, ?)', ['administrador', 'admin'])->get() as $role) {
                $role->permissions()->syncWithoutDetaching([$permission->id]);
            }
        });
    }
}
