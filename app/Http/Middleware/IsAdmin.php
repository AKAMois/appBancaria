<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Un middleware es un filtro que se ejecuta ANTES de que la petición llegue al controlador.
// Este en concreto comprueba si el usuario que está navegando es el administrador.
// Si no lo es, directamente le denegamos el acceso con un error 403.
class IsAdmin
{
    // Este método se llama automáticamente cada vez que alguien intenta acceder
    // a una ruta que tiene aplicado este middleware.
    //   $request → toda la información de la petición (URL, usuario, datos del formulario...)
    //   $next    → representa "seguir adelante", es decir, dejar pasar al controlador
    public function handle(Request $request, Closure $next): Response
    {
        // Comprobamos que haya alguien con sesión iniciada y que sea el admin
        if (Auth::check() && Auth::user()->email === 'admin@admin.cat') {
            // Todo bien, dejamos pasar la petición al controlador
            return $next($request);
        }

        // Si llega aquí, no es admin → paramos todo y mostramos error 403
        abort(403, 'Accés restringit a administradors.');
    }
}
