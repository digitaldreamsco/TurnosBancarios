<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InstallerMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Forzar sesiones de archivo durante la instalación
        // Esto es CRÍTICO porque la tabla sessions no existe hasta después de las migraciones
        config([
            'session.driver' => 'file',
            'session.connection' => null,
        ]);
        
        // Verificar si ya está instalado
        if (file_exists(storage_path('installed')) && !$request->is('installer/complete')) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
