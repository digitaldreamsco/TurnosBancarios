@extends('layouts.app')

@section('title', 'Configuraciones - Panel de Administración')

@push('styles')
<style>
    /* Estilos específicos para configuraciones */
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background: var(--gradient-bg);
        min-height: 100vh;
    }

    .admin-header {
        background: var(--primary-color);
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        text-align: center;
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
    }

    .admin-card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: var(--shadow-primary);
        border: 1px solid var(--border-primary);
    }

    .admin-card h3 {
        color: var(--primary-color);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 2px solid var(--border-primary);
        padding-bottom: 0.5rem;
    }

    .config-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .form-section {
        margin-bottom: 1.5rem;
    }

    .form-section label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .form-section input,
    .form-section select,
    .form-section textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    .form-section input:focus,
    .form-section select:focus,
    .form-section textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(0, 82, 163, 0.1);
    }

    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .status-connected {
        background: #e8f5e8;
        color: #2e7d32;
    }

    .status-disconnected {
        background: #ffebee;
        color: #c62828;
    }

    .admin-btn {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1rem;
    }

    .admin-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
    }

    .admin-btn.secondary {
        background: var(--secondary-color);
    }

    .admin-btn.danger {
        background: #f44336;
    }

    .service-mapping {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        margin-bottom: 1rem;
        background: #fafafa;
    }

    .service-name {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .service-code {
        background: var(--primary-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: bold;
        min-width: 60px;
        text-align: center;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 1rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        background: white;
        box-shadow: var(--shadow-primary);
    }

    .back-link:hover {
        background: var(--primary-color);
        color: white;
    }
</style>
@endpush

@section('content')
<div class="admin-container">
    <a href="{{ route('admin.dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i>
        Volver al Dashboard
    </a>

    <div class="admin-header">
        <h1><i class="fas fa-cogs"></i> Configuraciones del Sistema</h1>
        <p>Configuración avanzada del Sistema de Turnos</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.configurations.update') }}">
        @csrf
        
        <div class="admin-grid">
            <!-- Configuración SMTP -->
            <div class="admin-card">
                <h3><i class="fas fa-envelope"></i> Configuración SMTP</h3>
                
                <div class="status-indicator status-disconnected">
                    <i class="fas fa-times-circle"></i>
                    No configurado
                </div>

                <div class="config-grid">
                    <div class="form-section">
                        <label for="smtp_host">Servidor SMTP:</label>
                        <input type="text" 
                               id="smtp_host" 
                               name="smtp_host" 
                               placeholder="smtp.gmail.com" 
                               value="{{ $configurations->get('smtp_host')->value ?? '' }}">
                    </div>

                    <div class="form-section">
                        <label for="smtp_port">Puerto:</label>
                        <select id="smtp_port" name="smtp_port">
                            <option value="587" {{ ($configurations->get('smtp_port')->value ?? '') == '587' ? 'selected' : '' }}>587 (TLS)</option>
                            <option value="465" {{ ($configurations->get('smtp_port')->value ?? '') == '465' ? 'selected' : '' }}>465 (SSL)</option>
                            <option value="25" {{ ($configurations->get('smtp_port')->value ?? '') == '25' ? 'selected' : '' }}>25 (No seguro)</option>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <label for="smtp_username">Usuario/Email:</label>
                    <input type="email" 
                           id="smtp_username" 
                           name="smtp_username" 
                           placeholder="turnos@bangeneral.com.pa" 
                           value="{{ $configurations->get('smtp_username')->value ?? '' }}">
                </div>

                <div class="form-section">
                    <label for="smtp_password">Contraseña:</label>
                    <input type="password" 
                           id="smtp_password" 
                           name="smtp_password" 
                           placeholder="••••••••">
                </div>

                <div class="form-section">
                    <label for="mail_from_name">Nombre del remitente:</label>
                    <input type="text" 
                           id="mail_from_name" 
                           name="mail_from_name" 
                           placeholder="Banco General - Sistema de Turnos" 
                           value="{{ $configurations->get('mail_from_name')->value ?? 'Banco General - Sistema de Turnos' }}">
                </div>

                <button type="button" class="admin-btn secondary" onclick="testEmail()">
                    <i class="fas fa-paper-plane"></i> Probar Envío
                </button>
            </div>

            <!-- Configuración de Horarios -->
            <div class="admin-card">
                <h3><i class="fas fa-clock"></i> Horarios de Atención</h3>
                
                <div class="form-section">
                    <label for="working_hours_start">Hora de Inicio:</label>
                    <input type="time" 
                           id="working_hours_start" 
                           name="working_hours_start" 
                           value="{{ $configurations->get('working_hours_start')->value ?? '08:00' }}">
                </div>

                <div class="form-section">
                    <label for="working_hours_end">Hora de Fin:</label>
                    <input type="time" 
                           id="working_hours_end" 
                           name="working_hours_end" 
                           value="{{ $configurations->get('working_hours_end')->value ?? '17:00' }}">
                </div>

                <div class="form-section">
                    <label for="appointment_duration">Duración por Cita (minutos):</label>
                    <select id="appointment_duration" name="appointment_duration">
                        <option value="15" {{ ($configurations->get('appointment_duration')->value ?? '') == '15' ? 'selected' : '' }}>15 minutos</option>
                        <option value="20" {{ ($configurations->get('appointment_duration')->value ?? '') == '20' ? 'selected' : '' }}>20 minutos</option>
                        <option value="30" {{ ($configurations->get('appointment_duration')->value ?? '') == '30' ? 'selected' : '' }}>30 minutos</option>
                        <option value="45" {{ ($configurations->get('appointment_duration')->value ?? '') == '45' ? 'selected' : '' }}>45 minutos</option>
                        <option value="60" {{ ($configurations->get('appointment_duration')->value ?? '') == '60' ? 'selected' : '' }}>60 minutos</option>
                    </select>
                </div>

                <div class="form-section">
                    <label for="max_appointments_per_day">Máximo de citas por día:</label>
                    <input type="number" 
                           id="max_appointments_per_day" 
                           name="max_appointments_per_day" 
                           min="1" 
                           max="200" 
                           value="{{ $configurations->get('max_appointments_per_day')->value ?? '50' }}">
                </div>
            </div>

            <!-- Configuración de Códigos de Servicio -->
            <div class="admin-card">
                <h3><i class="fas fa-hashtag"></i> Códigos de Servicio</h3>
                
                @foreach(\App\Models\Service::all() as $service)
                <div class="service-mapping">
                    <div class="service-name">
                        <i class="fas fa-{{ $service->icon ?? 'concierge-bell' }}"></i> 
                        {{ $service->name }}
                    </div>
                    <input type="text" 
                           name="service_code_{{ $service->id }}" 
                           value="{{ $service->code }}" 
                           maxlength="1" 
                           style="width: 60px; text-align: center; font-weight: bold; text-transform: uppercase;">
                </div>
                @endforeach
            </div>

            <!-- Configuración de Notificaciones -->
            <div class="admin-card">
                <h3><i class="fas fa-bell"></i> Configuración de Notificaciones</h3>
                
                <div class="form-section">
                    <label>
                        <input type="checkbox" 
                               name="email_notifications_enabled" 
                               value="1" 
                               {{ ($configurations->get('email_notifications_enabled')->value ?? '1') == '1' ? 'checked' : '' }}>
                        Enviar notificaciones por email
                    </label>
                </div>

                <div class="form-section">
                    <label>
                        <input type="checkbox" 
                               name="sms_notifications_enabled" 
                               value="1" 
                               {{ ($configurations->get('sms_notifications_enabled')->value ?? '0') == '1' ? 'checked' : '' }}>
                        Enviar notificaciones por SMS
                    </label>
                </div>

                <div class="form-section">
                    <label for="notification_reminder_hours">Recordatorio (horas antes):</label>
                    <input type="number" 
                           id="notification_reminder_hours" 
                           name="notification_reminder_hours" 
                           min="1" 
                           max="72" 
                           value="{{ $configurations->get('notification_reminder_hours')->value ?? '24' }}">
                </div>

                <div class="form-section">
                    <label for="email_template">Plantilla de Email:</label>
                    <textarea id="email_template" 
                              name="email_template" 
                              rows="4" 
                              placeholder="Estimado {nombre}, su cita {codigo} está confirmada...">{{ $configurations->get('email_template')->value ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin: 2rem 0;">
            <button type="submit" class="admin-btn" style="max-width: 300px;">
                <i class="fas fa-save"></i> Guardar Configuraciones
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function testEmail() {
    alert('Función de prueba de email. Se implementará próximamente.');
}
</script>
@endpush
@endsection
