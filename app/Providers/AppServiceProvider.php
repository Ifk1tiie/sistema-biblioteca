<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

// Proveedor de servicios de la aplicación, encargado de registrar configuraciones generales.
class AppServiceProvider extends ServiceProvider
{
    // Registra los servicios de la aplicación en el contenedor.
    public function register(): void
    {
        //
    }

    // Ejecuta configuraciones que deben aplicarse durante el inicio de la aplicación.
    public function boot(): void
    {
        // Comparte los permisos de navegación con todas las vistas del sistema.
        View::composer('*', function ($view) {

            // Obtiene el usuario que tiene la sesión iniciada.
            $user = auth()->user();

            // Obtiene los permisos asociados a los roles del usuario.
            $permissions = $user
                ? $user->roles()->with('permissions')->get()
                    ->pluck('permissions') // Extrae las colecciones de permisos de cada rol.
                    ->flatten() // Une todos los permisos en una sola colección.
                    ->pluck('name') // Obtiene únicamente los nombres de los permisos.
                    ->unique() // Elimina los permisos duplicados.
                : collect(); // Si no hay un usuario autenticado, devuelve una colección vacía.

            // Comparte los permisos obtenidos con las vistas mediante la variable navPermissions.
            $view->with('navPermissions', $permissions);
        });
    }
}