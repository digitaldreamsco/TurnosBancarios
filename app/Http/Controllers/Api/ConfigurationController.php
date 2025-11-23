<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ConfigurationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $configurations = Configuration::select('key', 'value', 'type')
            ->where('is_encrypted', false) // Solo mostrar configuraciones no sensibles
            ->get()
            ->mapWithKeys(function ($config) {
                return [$config->key => Configuration::getValue($config->key)];
            });

        return response()->json([
            'success' => true,
            'data' => $configurations
        ]);
    }

    /**
     * Get a specific configuration value.
     */
    public function show(string $key): JsonResponse
    {
        $value = Configuration::getValue($key);

        if ($value === null) {
            return response()->json([
                'success' => false,
                'message' => 'Configuración no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'key' => $key,
                'value' => $value
            ]
        ]);
    }

    /**
     * Store or update a configuration value.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'key' => 'required|string|max:255',
            'value' => 'required',
            'type' => 'in:string,json,boolean,integer',
            'encrypt' => 'boolean'
        ]);

        Configuration::setValue(
            $request->key,
            $request->value,
            $request->type ?? 'string',
            $request->encrypt ?? false
        );

        return response()->json([
            'success' => true,
            'message' => 'Configuración guardada exitosamente'
        ]);
    }

    /**
     * Update a configuration value.
     */
    public function update(Request $request, string $key): JsonResponse
    {
        $config = Configuration::where('key', $key)->first();

        if (!$config) {
            return response()->json([
                'success' => false,
                'message' => 'Configuración no encontrada'
            ], 404);
        }

        $request->validate([
            'value' => 'required',
            'type' => 'in:string,json,boolean,integer',
            'encrypt' => 'boolean'
        ]);

        Configuration::setValue(
            $key,
            $request->value,
            $request->type ?? $config->type,
            $request->encrypt ?? $config->is_encrypted
        );

        return response()->json([
            'success' => true,
            'message' => 'Configuración actualizada exitosamente'
        ]);
    }

    /**
     * Remove a configuration.
     */
    public function destroy(string $key): JsonResponse
    {
        $config = Configuration::where('key', $key)->first();

        if (!$config) {
            return response()->json([
                'success' => false,
                'message' => 'Configuración no encontrada'
            ], 404);
        }

        $config->delete();

        return response()->json([
            'success' => true,
            'message' => 'Configuración eliminada exitosamente'
        ]);
    }

    /**
     * Get SMTP configuration (for admin panel)
     */
    public function smtp(): JsonResponse
    {
        $smtpConfig = [
            'host' => Configuration::getValue('smtp_host'),
            'port' => Configuration::getValue('smtp_port'),
            'username' => Configuration::getValue('smtp_username'),
            'encryption' => Configuration::getValue('smtp_encryption'),
            'enabled' => Configuration::getValue('email_notifications_enabled', true)
        ];

        return response()->json([
            'success' => true,
            'data' => $smtpConfig
        ]);
    }

    /**
     * Update SMTP configuration
     */
    public function updateSmtp(Request $request): JsonResponse
    {
        $request->validate([
            'host' => 'required|string',
            'port' => 'required|integer|min:1|max:65535',
            'username' => 'required|email',
            'password' => 'nullable|string',
            'encryption' => 'required|in:tls,ssl'
        ]);

        Configuration::setValue('smtp_host', $request->host);
        Configuration::setValue('smtp_port', $request->port, 'integer');
        Configuration::setValue('smtp_username', $request->username, 'string', true);
        Configuration::setValue('smtp_encryption', $request->encryption);

        if ($request->password) {
            Configuration::setValue('smtp_password', $request->password, 'string', true);
        }

        return response()->json([
            'success' => true,
            'message' => 'Configuración SMTP actualizada exitosamente'
        ]);
    }
}
