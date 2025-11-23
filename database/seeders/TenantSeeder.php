<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Service;
use App\Models\Configuration;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenantId = app()->bound('tenant') ? app('tenant')->id : null;

        // Crear sucursales de ejemplo
        $branches = [
            [
                'tenant_id' => $tenantId,
                'name' => 'Sucursal Principal',
                'address' => 'Calle Principal #123',
                'district' => 'Centro',
                'hours' => 'Lunes a Viernes: 8:00 AM - 5:00 PM',
                'latitude' => 9.0355,
                'longitude' => -79.5211,
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Sucursal Norte',
                'address' => 'Avenida Norte #456',
                'district' => 'Norte',
                'hours' => 'Lunes a Viernes: 9:00 AM - 6:00 PM',
                'latitude' => 9.0455,
                'longitude' => -79.5311,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }

        // Crear servicios de ejemplo
        $services = [
            [
                'tenant_id' => $tenantId,
                'name' => 'Atención General',
                'description' => 'Servicio de atención general para consultas y trámites básicos',
                'icon' => 'fa-users',
                'code' => 'AG',
                'active' => true,
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Atención Preferencial',
                'description' => 'Servicio de atención preferencial para clientes VIP',
                'icon' => 'fa-star',
                'code' => 'AP',
                'active' => true,
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Asesoría Especializada',
                'description' => 'Asesoría especializada con nuestros expertos',
                'icon' => 'fa-user-tie',
                'code' => 'AE',
                'active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Crear configuraciones básicas
        $configs = [
            ['tenant_id' => $tenantId, 'key' => 'smtp_host', 'value' => 'smtp.gmail.com'],
            ['tenant_id' => $tenantId, 'key' => 'smtp_port', 'value' => '587'],
            ['tenant_id' => $tenantId, 'key' => 'smtp_encryption', 'value' => 'tls'],
            ['tenant_id' => $tenantId, 'key' => 'smtp_username', 'value' => ''],
            ['tenant_id' => $tenantId, 'key' => 'smtp_password', 'value' => ''],
            ['tenant_id' => $tenantId, 'key' => 'notifications_enabled', 'value' => 'false'],
            ['tenant_id' => $tenantId, 'key' => 'max_appointments_per_day', 'value' => '100'],
            ['tenant_id' => $tenantId, 'key' => 'appointment_duration_minutes', 'value' => '30'],
            ['tenant_id' => $tenantId, 'key' => 'business_hours_start', 'value' => '08:00'],
            ['tenant_id' => $tenantId, 'key' => 'business_hours_end', 'value' => '17:00'],
        ];

        foreach ($configs as $config) {
            Configuration::create($config);
        }
    }
}
