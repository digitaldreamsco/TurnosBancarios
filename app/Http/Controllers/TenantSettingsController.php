<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\TenantSetting;

class TenantSettingsController extends Controller
{
    /**
     * Mostrar configuraciones del tenant
     */
    public function index()
    {
        $tenant = tenant();
        
        $settings = [
            'logo' => $tenant->logo,
            'name' => $tenant->name,
            'primary_color' => tenant_setting('primary_color', '#4F46E5'),
            'secondary_color' => tenant_setting('secondary_color', '#10B981'),
            'email_from' => tenant_setting('email_from', ''),
            'email_from_name' => tenant_setting('email_from_name', $tenant->name),
            'phone' => tenant_setting('phone', ''),
            'address' => tenant_setting('address', ''),
            'timezone' => tenant_setting('timezone', 'America/Panama'),
            'language' => tenant_setting('language', 'es'),
            'appointment_duration' => tenant_setting('appointment_duration', 30),
            'max_appointments_per_day' => tenant_setting('max_appointments_per_day', 100),
            'allow_cancellation' => tenant_setting('allow_cancellation', true),
            'cancellation_hours_before' => tenant_setting('cancellation_hours_before', 24),
            'require_email_confirmation' => tenant_setting('require_email_confirmation', true),
            'enable_surveys' => tenant_setting('enable_surveys', true),
        ];

        return view('admin.tenant-settings', compact('settings'));
    }

    /**
     * Actualizar configuraciones
     */
    public function update(Request $request)
    {
        $tenant = tenant();

        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'primary_color' => 'required|string',
            'secondary_color' => 'required|string',
            'email_from' => 'nullable|email',
            'email_from_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'timezone' => 'required|string',
            'language' => 'required|string',
            'appointment_duration' => 'required|integer|min:10|max:120',
            'max_appointments_per_day' => 'required|integer|min:1',
            'allow_cancellation' => 'boolean',
            'cancellation_hours_before' => 'required|integer|min:1',
            'require_email_confirmation' => 'boolean',
            'enable_surveys' => 'boolean',
        ]);

        // Actualizar nombre del tenant
        $tenant->update(['name' => $request->name]);

        // Actualizar logo si se subió uno nuevo
        if ($request->hasFile('logo')) {
            // Eliminar logo anterior
            if ($tenant->logo) {
                Storage::disk('public')->delete($tenant->logo);
            }

            $logoPath = $request->file('logo')->store('tenants/logos', 'public');
            $tenant->update(['logo' => $logoPath]);
        }

        // Actualizar configuraciones
        $settingsToUpdate = [
            'primary_color' => ['value' => $request->primary_color, 'type' => 'string'],
            'secondary_color' => ['value' => $request->secondary_color, 'type' => 'string'],
            'email_from' => ['value' => $request->email_from, 'type' => 'string'],
            'email_from_name' => ['value' => $request->email_from_name, 'type' => 'string'],
            'phone' => ['value' => $request->phone, 'type' => 'string'],
            'address' => ['value' => $request->address, 'type' => 'string'],
            'timezone' => ['value' => $request->timezone, 'type' => 'string'],
            'language' => ['value' => $request->language, 'type' => 'string'],
            'appointment_duration' => ['value' => $request->appointment_duration, 'type' => 'integer'],
            'max_appointments_per_day' => ['value' => $request->max_appointments_per_day, 'type' => 'integer'],
            'allow_cancellation' => ['value' => $request->has('allow_cancellation'), 'type' => 'boolean'],
            'cancellation_hours_before' => ['value' => $request->cancellation_hours_before, 'type' => 'integer'],
            'require_email_confirmation' => ['value' => $request->has('require_email_confirmation'), 'type' => 'boolean'],
            'enable_surveys' => ['value' => $request->has('enable_surveys'), 'type' => 'boolean'],
        ];

        foreach ($settingsToUpdate as $key => $data) {
            $tenant->setSetting($key, $data['value'], $data['type']);
        }

        return redirect()->back()->with('success', 'Configuraciones actualizadas correctamente');
    }

    /**
     * Eliminar logo
     */
    public function deleteLogo()
    {
        $tenant = tenant();

        if ($tenant->logo) {
            Storage::disk('public')->delete($tenant->logo);
            $tenant->update(['logo' => null]);
        }

        return redirect()->back()->with('success', 'Logo eliminado correctamente');
    }
}
