<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Configuration;

class ConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configurations = [
            // Configuración SMTP
            [
                'key' => 'smtp_host',
                'value' => 'smtp.gmail.com',
                'type' => 'string',
                'is_encrypted' => false
            ],
            [
                'key' => 'smtp_port',
                'value' => '587',
                'type' => 'integer',
                'is_encrypted' => false
            ],
            [
                'key' => 'smtp_username',
                'value' => '',
                'type' => 'string',
                'is_encrypted' => true
            ],
            [
                'key' => 'smtp_password',
                'value' => '',
                'type' => 'string',
                'is_encrypted' => true
            ],
            [
                'key' => 'smtp_encryption',
                'value' => 'tls',
                'type' => 'string',
                'is_encrypted' => false
            ],
            
            // Configuración Firebase
            [
                'key' => 'firebase_config',
                'value' => json_encode([
                    'apiKey' => '',
                    'authDomain' => '',
                    'projectId' => '',
                    'storageBucket' => '',
                    'messagingSenderId' => '',
                    'appId' => ''
                ]),
                'type' => 'json',
                'is_encrypted' => true
            ],
            
            // Configuraciones del sistema
            [
                'key' => 'system_name',
                'value' => 'Sistema de Turnos Bancarios',
                'type' => 'string',
                'is_encrypted' => false
            ],
            [
                'key' => 'max_appointments_per_day',
                'value' => '100',
                'type' => 'integer',
                'is_encrypted' => false
            ],
            [
                'key' => 'appointment_duration_minutes',
                'value' => '15',
                'type' => 'integer',
                'is_encrypted' => false
            ],
            [
                'key' => 'notification_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'is_encrypted' => false
            ],
            [
                'key' => 'email_notifications_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'is_encrypted' => false
            ]
        ];

        foreach ($configurations as $config) {
            Configuration::create($config);
        }
    }
}
