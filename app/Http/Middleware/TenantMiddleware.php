<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Excluir rutas del instalador y superadmin
        if ($request->is('installer/*') || $request->is('superadmin/*')) {
            return $next($request);
        }

        // Obtener el subdominio de la URL
        $host = $request->getHost();
        $subdomain = $this->getSubdomain($host);

        // Si no hay subdominio o es 'www', usar la aplicación principal
        if (!$subdomain || $subdomain === 'www') {
            return $next($request);
        }

        // Buscar el tenant en caché o base de datos
        $tenant = Cache::remember("tenant.{$subdomain}", 3600, function () use ($subdomain) {
            return Tenant::where('subdomain', $subdomain)->first();
        });

        // Si no existe el tenant, mostrar error
        if (!$tenant) {
            abort(404, 'Tenant no encontrado');
        }

        // Verificar si el tenant está activo
        if (!$tenant->isActive() && !$tenant->isOnTrial()) {
            abort(403, 'Esta cuenta se encuentra suspendida o inactiva');
        }

        // Configurar la conexión de base de datos del tenant
        $tenant->configure();

        // Compartir el tenant con todas las vistas
        view()->share('tenant', $tenant);

        // Agregar el tenant al request
        $request->merge(['tenant' => $tenant]);
        app()->instance('tenant', $tenant);

        return $next($request);
    }

    /**
     * Extraer el subdominio de la URL
     */
    private function getSubdomain($host)
    {
        // Obtener el dominio principal desde la configuración
        $mainDomain = config('app.main_domain', 'localhost');

        // Si estamos en localhost con puerto
        if (str_contains($host, ':')) {
            $host = explode(':', $host)[0];
        }

        // Remover el dominio principal
        $subdomain = str_replace('.' . $mainDomain, '', $host);

        // Si el host es igual al dominio principal, no hay subdominio
        if ($subdomain === $mainDomain) {
            return null;
        }

        return $subdomain;
    }
}
