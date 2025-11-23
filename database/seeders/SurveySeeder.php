<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Survey;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\Service;
use Carbon\Carbon;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing data
        $branches = Branch::all();
        $services = Service::all();
        
        if ($branches->isEmpty() || $services->isEmpty()) {
            $this->command->warn('No hay sucursales o servicios. Ejecute los seeders base primero.');
            return;
        }

        $customers = [];
        $appointments = [];

        // Create some customers and appointments for the last 30 days
        for ($i = 0; $i < 150; $i++) {
            // Create customer
            $customer = Customer::create([
                'name' => $this->generateRandomName(),
                'email' => 'cliente' . ($i + 1) . '@ejemplo.com',
                'phone' => '809-' . str_pad(rand(200, 999), 3, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                'cedula' => str_pad(rand(10000000, 99999999), 11, '0', STR_PAD_LEFT),
                'is_new_customer' => rand(0, 1)
            ]);
            $customers[] = $customer;

            // Create appointment (random date in last 30 days)
            $randomDate = Carbon::now()->subDays(rand(0, 30));
            $branch = $branches->random();
            $service = $services->random();
            
            $appointment = Appointment::create([
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'branch_id' => $branch->id,
                'appointment_date' => $randomDate->format('Y-m-d'),
                'appointment_time' => sprintf('%02d:%02d', rand(8, 17), rand(0, 59)),
                'status' => 'completed'
            ]);
            $appointments[] = $appointment;
        }

        // Create surveys for the appointments
        foreach ($appointments as $appointment) {
            // 85% of appointments get surveys
            if (rand(1, 100) <= 85) {
                // Generate realistic ratings with some correlation
                $serviceRating = $this->generateRealisticRating(4.2, 0.8); // Average 4.2/5
                $waitTimeRating = $this->generateRealisticRating(3.8, 1.0); // Average 3.8/5
                $staffRating = $this->generateRealisticRating(4.5, 0.7); // Average 4.5/5
                $overallExperience = $this->generateRealisticRating(7.8, 1.5, 1, 10); // Average 7.8/10
                
                // Service correctness (90% correct)
                $correctService = rand(1, 100) <= 90;
                
                // Recommendation rate correlates with overall experience
                $wouldRecommend = $overallExperience >= 7 ? (rand(1, 100) <= 85) : (rand(1, 100) <= 30);
                
                // Generate comments for 30% of surveys
                $comments = rand(1, 100) <= 30 ? $this->generateRandomComment($overallExperience) : null;

                Survey::create([
                    'appointment_id' => $appointment->id,
                    'customer_id' => $appointment->customer_id,
                    'branch_id' => $appointment->branch_id,
                    'service_id' => $appointment->service_id,
                    'service_rating' => $serviceRating,
                    'wait_time_rating' => $waitTimeRating,
                    'staff_rating' => $staffRating,
                    'correct_service' => $correctService,
                    'overall_experience' => $overallExperience,
                    'would_recommend' => $wouldRecommend,
                    'comments' => $comments,
                    'ip_address' => $this->generateRandomIP(),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'created_at' => $appointment->appointment_date->addHours(rand(1, 3)),
                    'updated_at' => $appointment->appointment_date->addHours(rand(1, 3))
                ]);
            }
        }

        $this->command->info('Se crearon ' . count($appointments) . ' citas y aproximadamente ' . round(count($appointments) * 0.85) . ' encuestas');
    }

    private function generateRandomName()
    {
        $firstNames = [
            'Juan', 'María', 'Carlos', 'Ana', 'Luis', 'Carmen', 'José', 'Isabel', 'Francisco', 'Patricia',
            'Antonio', 'Rosa', 'Miguel', 'Laura', 'Manuel', 'Pilar', 'David', 'Marta', 'Alejandro', 'Elena',
            'Rafael', 'Lucía', 'Javier', 'Sara', 'Daniel', 'Paula', 'Pedro', 'Cristina', 'Ángel', 'Teresa'
        ];
        
        $lastNames = [
            'García', 'Rodríguez', 'González', 'Fernández', 'López', 'Martínez', 'Sánchez', 'Pérez', 'Gómez', 'Martín',
            'Jiménez', 'Ruiz', 'Hernández', 'Díaz', 'Moreno', 'Muñoz', 'Álvarez', 'Romero', 'Alonso', 'Gutiérrez',
            'Navarro', 'Torres', 'Domínguez', 'Vázquez', 'Ramos', 'Gil', 'Ramírez', 'Serrano', 'Blanco', 'Suárez'
        ];
        
        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }

    private function generateRealisticRating($mean, $stdDev, $min = 1, $max = 5)
    {
        // Generate a normal distribution around the mean
        $rating = $this->normalRandom($mean, $stdDev);
        
        // Clamp to min/max values
        return max($min, min($max, round($rating)));
    }

    private function normalRandom($mean, $stdDev)
    {
        // Box-Muller transformation for normal distribution
        static $spare = null;
        if ($spare !== null) {
            $result = $spare * $stdDev + $mean;
            $spare = null;
            return $result;
        }
        
        $u1 = mt_rand(1, mt_getrandmax()) / mt_getrandmax();
        $u2 = mt_rand(1, mt_getrandmax()) / mt_getrandmax();
        
        $mag = $stdDev * sqrt(-2.0 * log($u1));
        $spare = $mag * cos(2.0 * pi() * $u2);
        
        return $mag * sin(2.0 * pi() * $u2) + $mean;
    }

    private function generateRandomComment($rating)
    {
        if ($rating >= 8) {
            $positiveComments = [
                'Excelente atención, muy satisfecho con el servicio.',
                'El personal fue muy amable y profesional.',
                'Proceso rápido y eficiente, lo recomiendo.',
                'Muy buena experiencia, volveré sin duda.',
                'Atención personalizada y de calidad.',
                'Todo perfecto, gracias por el buen servicio.',
                'Personal muy preparado y servicial.',
                'Instalaciones modernas y buen ambiente.'
            ];
            return $positiveComments[array_rand($positiveComments)];
        } elseif ($rating >= 5) {
            $neutralComments = [
                'Buen servicio en general, aunque podría mejorar.',
                'Tiempo de espera un poco largo pero buena atención.',
                'Servicio correcto, cumple las expectativas.',
                'Personal amable, aunque el proceso fue lento.',
                'Bien en general, algunas mejoras menores necesarias.',
                'Servicio adecuado, sin quejas importantes.',
                'Atención correcta, dentro de lo esperado.'
            ];
            return $neutralComments[array_rand($neutralComments)];
        } else {
            $negativeComments = [
                'Tiempo de espera muy largo, necesitan mejorar.',
                'Personal poco amable, experiencia decepcionante.',
                'Proceso muy lento y poco eficiente.',
                'Servicio por debajo de las expectativas.',
                'Mala organización, mucha demora.',
                'Personal no bien informado sobre los servicios.',
                'Instalaciones en mal estado, necesitan renovación.',
                'Muy decepcionado con la atención recibida.'
            ];
            return $negativeComments[array_rand($negativeComments)];
        }
    }

    private function generateRandomIP()
    {
        return rand(192, 200) . '.' . rand(168, 255) . '.' . rand(1, 254) . '.' . rand(1, 254);
    }
}
