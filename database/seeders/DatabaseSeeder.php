<?php

namespace Database\Seeders;

use App\Contracts\PasswordHasher;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(PasswordHasher $passwords): void
    {
        // 1) Permisos base del sistema
        $basePermissions = collect([
            'gestionar_usuarios' => 'Administrar usuarios del sistema',
            'gestionar_roles' => 'Administrar roles del sistema',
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
                'password' => $passwords->hash(env('BIBLIOTECA_ADMIN_PASSWORD') ?: Str::random(48)),
            ]
        );

        $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);

        // 4) Cargar permisos, categorías y libros del catálogo
        $this->call(CatalogSeeder::class);
        $this->call(StudentAccessSeeder::class);
        $this->call(ProfessorAccessSeeder::class);
        $this->call(ReservationAccessSeeder::class);
        $this->call(InterlibraryAccessSeeder::class);
        $this->call(BookSubmissionAccessSeeder::class);
    }
}
