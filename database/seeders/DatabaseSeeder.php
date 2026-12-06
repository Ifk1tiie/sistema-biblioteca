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

    public function run(): void
    {
        $definitions = [
            'gestionar_usuarios' => 'Administrar usuarios del sistema',
            'gestionar_roles' => 'Administrar roles del sistema',
            'gestionar_permisos' => 'Administrar permisos del sistema',
            'gestionar_estudiantes' => 'Administrar estudiantes',
            'gestionar_docentes' => 'Administrar docentes',
            'gestionar_reservas' => 'Administrar reservas y devoluciones',
            'gestionar_solicitudes' => 'Revisar solicitudes de libros',
            'ver_reportes' => 'Consultar y exportar reportes y estadísticas',
            'ver_libros' => 'Consultar y buscar libros del catálogo',
        ];
        $permissions = collect($definitions)->map(fn ($description, $name) => Permission::firstOrCreate(['name' => $name], ['description' => $description]));
        $adminRole = Role::firstOrCreate(['name' => 'Administrador'], ['description' => 'Acceso total al panel de administración y gestión de la biblioteca']);
        $readerRole = Role::firstOrCreate(['name' => 'Lector'], ['description' => 'Cuenta de estudiante para consultar el catálogo y solicitar reservas']);
        $adminRole->permissions()->syncWithoutDetaching($permissions->pluck('id'));
        $viewBooksPermission = Permission::where('name', 'ver_libros')->first();
        $readerRole->permissions()->syncWithoutDetaching([$viewBooksPermission->id]);

        $adminUser = User::firstOrCreate(['email' => 'admin@biblioteca.local'], [
            'name' => 'Admin', 'password' => Hash::make('Password123!'),
        ]);
        $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);

        $this->call(CatalogSeeder::class);
    }
}
