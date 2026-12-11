<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificarRol
{
    public function handle(Request $request, Closure $next, ...$roles) // ejecuta el middleware cuando llega una solicitud.
    {
        if (!Auth::check()) {
            return redirect()->route('login'); //Envía al usuario a iniciar sesión si no está autenticado.
        }

        $rolUsuario = Auth::user()->role->nombre ?? '';

        if (!in_array($rolUsuario, $roles)) { //Comprueba si el rol está dentro de los roles permitidos.
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
