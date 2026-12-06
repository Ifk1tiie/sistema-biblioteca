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
        $studentRole = Role::firstOrCreate(['name' => 'Estudiante'], ['description' => 'Cuenta personal de estudiante para consultar el catálogo y gestionar sus reservas']);
        Role::firstOrCreate(['name' => 'Docente'], ['description' => 'Cuenta personal de docente de la biblioteca']);
        $adminRole->permissions()->syncWithoutDetaching($permissions->pluck('id'));
        $viewBooksPermission = Permission::where('name', 'ver_libros')->first();
        $studentRole->permissions()->syncWithoutDetaching([$viewBooksPermission->id]);
        Role::where('name', 'Docente')->first()->permissions()->syncWithoutDetaching([$viewBooksPermission->id]);

        $adminUser = User::firstOrCreate(['email' => 'admin@biblioteca.local'], [
            'name' => 'Admin', 'password' => Hash::make('Password123!'),
        ]);
        $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);

        $this->call(CatalogSeeder::class);
    }
}
