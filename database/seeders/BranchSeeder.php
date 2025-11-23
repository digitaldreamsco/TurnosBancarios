<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            [
                'name' => 'Sucursal Principal',
                'address' => 'Vía España, Torre Banco General, Ciudad de Panamá',
                'district' => 'San Francisco',
                'hours' => 'Lunes a Viernes: 8:30 AM - 4:30 PM, Sábados: 9:00 AM - 1:00 PM',
                'latitude' => 8.9824,
                'longitude' => -79.5199,
                'active' => true
            ],
            [
                'name' => 'Sucursal Albrook Mall',
                'address' => 'Albrook Mall, Local 210, Ciudad de Panamá',
                'district' => 'Albrook',
                'hours' => 'Lunes a Domingo: 10:00 AM - 8:00 PM',
                'latitude' => 8.9714,
                'longitude' => -79.5506,
                'active' => true
            ],
            [
                'name' => 'Sucursal Multiplaza',
                'address' => 'Multiplaza Pacific Mall, Punta Pacífica, Ciudad de Panamá',
                'district' => 'Punta Pacífica',
                'hours' => 'Lunes a Domingo: 10:00 AM - 9:00 PM',
                'latitude' => 8.9678,
                'longitude' => -79.5325,
                'active' => true
            ],
            [
                'name' => 'Sucursal Costa del Este',
                'address' => 'Town Center Costa del Este, Local 154, Ciudad de Panamá',
                'district' => 'Costa del Este',
                'hours' => 'Lunes a Viernes: 9:00 AM - 6:00 PM, Sábados: 9:00 AM - 2:00 PM',
                'latitude' => 9.0472,
                'longitude' => -79.4653,
                'active' => true
            ],
            [
                'name' => 'Sucursal Condado del Rey',
                'address' => 'Plaza Condado del Rey, Local 102, Ciudad de Panamá',
                'district' => 'Condado del Rey',
                'hours' => 'Lunes a Viernes: 8:30 AM - 4:30 PM, Sábados: 9:00 AM - 1:00 PM',
                'latitude' => 9.0234,
                'longitude' => -79.4712,
                'active' => true
            ],
            [
                'name' => 'Sucursal San Miguelito',
                'address' => 'Centro Comercial Los Pueblos, San Miguelito',
                'district' => 'San Miguelito',
                'hours' => 'Lunes a Viernes: 8:30 AM - 4:30 PM, Sábados: 9:00 AM - 1:00 PM',
                'latitude' => 9.0333,
                'longitude' => -79.4833,
                'active' => true
            ],
            [
                'name' => 'Sucursal Penonome',
                'address' => 'Avenida Juan Demóstenes Arosemena, Penonomé, Coclé',
                'district' => 'Penonomé',
                'hours' => 'Lunes a Viernes: 8:30 AM - 4:30 PM, Sábados: 9:00 AM - 12:00 PM',
                'latitude' => 8.5167,
                'longitude' => -80.3500,
                'active' => true
            ],
            [
                'name' => 'Sucursal Chitré',
                'address' => 'Calle Manuel María Correa, Chitré, Herrera',
                'district' => 'Chitré',
                'hours' => 'Lunes a Viernes: 8:30 AM - 4:30 PM, Sábados: 9:00 AM - 12:00 PM',
                'latitude' => 7.9667,
                'longitude' => -80.4333,
                'active' => true
            ],
            [
                'name' => 'Sucursal David',
                'address' => 'Avenida Obaldia, David, Chiriquí',
                'district' => 'David',
                'hours' => 'Lunes a Viernes: 8:30 AM - 4:30 PM, Sábados: 9:00 AM - 12:00 PM',
                'latitude' => 8.4333,
                'longitude' => -82.4333,
                'active' => true
            ],
            [
                'name' => 'Sucursal Santiago',
                'address' => 'Calle 4ta Norte, Santiago, Veraguas',
                'district' => 'Santiago',
                'hours' => 'Lunes a Viernes: 8:30 AM - 4:30 PM, Sábados: 9:00 AM - 12:00 PM',
                'latitude' => 8.1000,
                'longitude' => -80.9833,
                'active' => true
            ]
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
