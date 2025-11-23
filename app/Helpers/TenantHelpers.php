<?php

if (!function_exists('tenant')) {
    /**
     * Obtener el tenant actual
     */
    function tenant()
    {
        return app()->bound('tenant') ? app('tenant') : null;
    }
}

if (!function_exists('tenant_setting')) {
    /**
     * Obtener una configuración del tenant
     */
    function tenant_setting($key, $default = null)
    {
        $tenant = tenant();
        return $tenant ? $tenant->getSetting($key, $default) : $default;
    }
}

if (!function_exists('tenant_logo')) {
    /**
     * Obtener el logo del tenant
     */
    function tenant_logo()
    {
        $tenant = tenant();
        if ($tenant && $tenant->logo) {
            return asset('storage/' . $tenant->logo);
        }
        return asset('images/default-logo.png');
    }
}

if (!function_exists('tenant_name')) {
    /**
     * Obtener el nombre del tenant
     */
    function tenant_name()
    {
        $tenant = tenant();
        return $tenant ? $tenant->name : config('app.name');
    }
}

if (!function_exists('tenant_url')) {
    /**
     * Generar URL para un tenant
     */
    function tenant_url($subdomain, $path = '')
    {
        $mainDomain = config('app.main_domain', 'localhost');
        $protocol = request()->secure() ? 'https' : 'http';
        return "{$protocol}://{$subdomain}.{$mainDomain}/{$path}";
    }
}

if (!function_exists('is_tenant_context')) {
    /**
     * Verificar si estamos en contexto de tenant
     */
    function is_tenant_context()
    {
        return app()->bound('tenant');
    }
}
