<?php

namespace App\Services;

use App\Models\Configuration;
use App\Models\Appointment;
use App\Mail\AppointmentConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function __construct()
    {
        $this->configureSMTP();
    }

    /**
     * Configurar SMTP dinámicamente desde la base de datos
     */
    private function configureSMTP()
    {
        try {
            $smtpConfigs = [
                'mail.mailers.smtp.host' => Configuration::getValue('smtp_host', 'localhost'),
                'mail.mailers.smtp.port' => Configuration::getValue('smtp_port', 587),
                'mail.mailers.smtp.username' => Configuration::getValue('smtp_username', ''),
                'mail.mailers.smtp.password' => Configuration::getValue('smtp_password', ''),
                'mail.mailers.smtp.encryption' => Configuration::getValue('smtp_encryption', 'tls'),
                'mail.from.address' => Configuration::getValue('smtp_from_address', 'noreply@bancogeneral.com'),
                'mail.from.name' => Configuration::getValue('smtp_from_name', 'Sistema de Turnos'),
            ];

            foreach ($smtpConfigs as $key => $value) {
                Config::set($key, $value);
            }

            Log::info('SMTP configuration updated from database');
        } catch (\Exception $e) {
            Log::error('Failed to configure SMTP: ' . $e->getMessage());
        }
    }

    /**
     * Enviar email de confirmación de cita
     */
    public function sendAppointmentConfirmation(Appointment $appointment)
    {
        try {
            // Verificar si las notificaciones por email están habilitadas
            if (!Configuration::getValue('enable_email_notifications', true)) {
                Log::info('Email notifications are disabled');
                return false;
            }

            // Verificar que el cliente tenga email
            if (empty($appointment->customer->email)) {
                Log::warning('Customer has no email address', ['appointment_id' => $appointment->id]);
                return false;
            }

            // Reconfigurar SMTP por si hay cambios
            $this->configureSMTP();

            // Enviar email
            Mail::to($appointment->customer->email)
                ->send(new AppointmentConfirmation($appointment));

            Log::info('Appointment confirmation email sent', [
                'appointment_id' => $appointment->id,
                'customer_email' => $appointment->customer->email,
                'turn_code' => $appointment->turn_code
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send appointment confirmation email', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Enviar recordatorio de cita
     */
    public function sendAppointmentReminder(Appointment $appointment)
    {
        try {
            if (!Configuration::getValue('enable_email_notifications', true)) {
                return false;
            }

            if (empty($appointment->customer->email)) {
                return false;
            }

            $this->configureSMTP();

            // Aquí se puede crear otro mailable para recordatorios
            // Por ahora usar el mismo template de confirmación
            Mail::to($appointment->customer->email)
                ->send(new AppointmentConfirmation($appointment));

            Log::info('Appointment reminder sent', [
                'appointment_id' => $appointment->id,
                'turn_code' => $appointment->turn_code
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send appointment reminder', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Enviar notificación de cambio de estado
     */
    public function sendStatusChangeNotification(Appointment $appointment, $oldStatus, $newStatus)
    {
        try {
            if (!Configuration::getValue('enable_email_notifications', true)) {
                return false;
            }

            if (empty($appointment->customer->email)) {
                return false;
            }

            // Solo enviar para ciertos cambios de estado
            $notifiableChanges = ['confirmed', 'completed', 'cancelled'];
            if (!in_array($newStatus, $notifiableChanges)) {
                return false;
            }

            $this->configureSMTP();

            // Por ahora usar el template de confirmación
            // En el futuro se pueden crear templates específicos por estado
            Mail::to($appointment->customer->email)
                ->send(new AppointmentConfirmation($appointment));

            Log::info('Status change notification sent', [
                'appointment_id' => $appointment->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'turn_code' => $appointment->turn_code
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send status change notification', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Probar configuración SMTP
     */
    public function testSMTPConnection()
    {
        try {
            $this->configureSMTP();

            $testEmail = Configuration::getValue('smtp_from_address', 'test@bancogeneral.com');
            
            Mail::raw('Test email from Sistema de Turnos - Banco General', function ($message) use ($testEmail) {
                $message->to($testEmail)
                        ->subject('Test de Configuración SMTP');
            });

            Log::info('SMTP test successful');
            return true;

        } catch (\Exception $e) {
            Log::error('SMTP test failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener configuraciones SMTP actuales
     */
    public function getSMTPConfig()
    {
        return [
            'host' => Configuration::getValue('smtp_host', ''),
            'port' => Configuration::getValue('smtp_port', 587),
            'username' => Configuration::getValue('smtp_username', ''),
            'encryption' => Configuration::getValue('smtp_encryption', 'tls'),
            'from_address' => Configuration::getValue('smtp_from_address', ''),
            'from_name' => Configuration::getValue('smtp_from_name', ''),
            'enabled' => Configuration::getValue('enable_email_notifications', true),
        ];
    }
}
