<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    // Verifica que el usuario autenticado tenga el permiso necesario para acceder a la ruta.
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        // Obtiene el usuario que realizó la solicitud.
        $user = $request->user();

        // Si no existe un usuario autenticado, redirige al formulario de inicio de sesión.
        if (!$user) {
            return redirect()->route('login');
        }

        // Comprueba si alguno de los roles del usuario tiene asignado el permiso solicitado.
        $hasPermission = $user->roles()
            ->whereHas('permissions', function ($query) use ($permission) {
                $query->where('name', $permission);
            })
            ->exists();

        // Si el usuario no tiene el permiso requerido, bloquea el acceso con un error 403.
        if (!$hasPermission) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        // Si el usuario tiene autorización, permite que la solicitud continúe.
        return $next($request);
    }
}