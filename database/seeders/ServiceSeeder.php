<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Caja General',
                'code' => 'C',
                'description' => 'Depósitos, retiros, transferencias y consultas generales',
                'icon' => 'fas fa-cash-register',
                'active' => true
            ],
            [
                'name' => 'Atención Preferencial',
                'code' => 'P',
                'description' => 'Atención especializada para clientes preferenciales',
                'icon' => 'fas fa-star',
                'active' => true
            ],
            [
                'name' => 'Asesor Comercial',
                'code' => 'A',
                'description' => 'Consultas sobre productos, apertura de cuentas y créditos',
                'icon' => 'fas fa-handshake',
                'active' => true
            ],
            [
                'name' => 'Plataforma de Servicios',
                'code' => 'S',
                'description' => 'Certificaciones, estados de cuenta y trámites especiales',
                'icon' => 'fas fa-file-alt',
                'active' => true
            ],
            [
                'name' => 'Cambio de Divisas',
                'code' => 'D',
                'description' => 'Compra y venta de divisas extranjeras',
                'icon' => 'fas fa-exchange-alt',
                'active' => true
            ],
            [
                'name' => 'Gerencia',
                'code' => 'G',
                'description' => 'Consultas ejecutivas y resolución de casos especiales',
                'icon' => 'fas fa-user-tie',
                'active' => true
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
