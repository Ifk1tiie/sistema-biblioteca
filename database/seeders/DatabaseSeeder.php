<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1) Permisos base del sistema
        $basePermissions = collect([
            'gestionar_usuarios' => 'Administrar usuarios del sistema',
            'gestionar_roles'    => 'Administrar roles del sistema',
            'gestionar_permisos' => 'Administrar permisos del sistema',
        ])->map(fn ($description, $name) => Permission::firstOrCreate(
            ['name' => $name],
            ['description' => $description]
        ));

        // 2) Rol Administrador y rol Lector (estándar sin privilegios de admin)
        $adminRole = Role::firstOrCreate(
            ['name' => 'Administrador'],
            ['description' => 'Acceso total al panel de administración, stock y gestión']
        );

        Role::firstOrCreate(
            ['name' => 'Lector'],
            ['description' => 'Usuario registrado para consultar el catálogo']
        );

        $adminRole->permissions()->syncWithoutDetaching($basePermissions->pluck('id'));

        // 3) Usuario administrador inicial (puedes cambiar correo/clave luego)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@biblioteca.local'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Password123!'),
            ]
        );

        $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);

        // 4) Cargar permisos, categorías y libros del catálogo
        $this->call(CatalogSeeder::class);
    }
}