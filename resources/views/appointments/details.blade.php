@extends('layouts.app')

@section('title', 'Detalles del Turno - Sistema de Turnos')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="turn-display">
            <div class="turn-code">{{ $appointment->turn_code }}</div>
            <p>Código de Turno</p>
            <div style="margin-top: 1rem;">
                @php
                    $statusColors = [
                        'pending' => 'warning',
                        'confirmed' => 'info', 
                        'completed' => 'success',
                        'cancelled' => 'danger'
                    ];
                    $statusLabels = [
                        'pending' => 'Pendiente',
                        'confirmed' => 'Confirmado',
                        'completed' => 'Completado', 
                        'cancelled' => 'Cancelado'
                    ];
                @endphp
                <span class="badge" style="background-color: var(--{{ $statusColors[$appointment->status] }}-color); color: white; font-size: 1rem; padding: 0.5rem 1rem;">
                    {{ $statusLabels[$appointment->status] }}
                </span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Información de la Cita
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> Cliente</h5>
                        <p><strong>Nombre:</strong> {{ $appointment->customer->name }}</p>
                        <p><strong>Cédula:</strong> {{ $appointment->customer->cedula }}</p>
                        <p><strong>Teléfono:</strong> {{ $appointment->customer->phone }}</p>
                        <p><strong>Email:</strong> {{ $appointment->customer->email }}</p>
                        @if($appointment->customer->is_new_customer)
                            <p><span class="badge" style="background-color: var(--info-color); color: white;">
                                <i class="fas fa-user-plus"></i> Cliente Nuevo
                            </span></p>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        <h5><i class="fas fa-calendar"></i> Detalles de la Cita</h5>
                        <p><strong>Servicio:</strong> {{ $appointment->service->name }}</p>
                        <p><strong>Descripción:</strong> {{ $appointment->service->description }}</p>
                        <p><strong>Sucursal:</strong> {{ $appointment->branch->name }}</p>
                        <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, d F Y') }}</p>
                        <p><strong>Hora:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
                        <p><strong>Creado:</strong> {{ $appointment->created_at->format('d/m/Y g:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-map-marker-alt"></i> Ubicación de la Sucursal
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>{{ $appointment->branch->name }}</h6>
                        <p><i class="fas fa-map-marker-alt"></i> {{ $appointment->branch->address }}</p>
                        <p><i class="fas fa-clock"></i> {{ $appointment->branch->hours }}</p>
                        
                        @if($appointment->status === 'pending')
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Recordatorio:</strong> Llegue 15 minutos antes de su hora programada y traiga su cédula de identidad.
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div id="map" style="height: 300px; border-radius: 5px;"></div>
                    </div>
                </div>
            </div>
        </div>

        @if($appointment->status === 'pending')
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-bell"></i> Notificaciones
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div style="text-align: center; padding: 1rem;">
                                @if($appointment->email_sent_at)
                                    <i class="fas fa-envelope-open" style="font-size: 2rem; color: var(--success-color); margin-bottom: 0.5rem;"></i>
                                    <h6>Email Enviado</h6>
                                    <p>{{ $appointment->email_sent_at->format('d/m/Y g:i A') }}</p>
                                @else
                                    <i class="fas fa-envelope" style="font-size: 2rem; color: var(--warning-color); margin-bottom: 0.5rem;"></i>
                                    <h6>Email Pendiente</h6>
                                    <p>Se enviará confirmación próximamente</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="text-align: center; padding: 1rem;">
                                @if($appointment->notification_sent_at)
                                    <i class="fas fa-sms" style="font-size: 2rem; color: var(--success-color); margin-bottom: 0.5rem;"></i>
                                    <h6>SMS Enviado</h6>
                                    <p>{{ $appointment->notification_sent_at->format('d/m/Y g:i A') }}</p>
                                @else
                                    <i class="fas fa-mobile-alt" style="font-size: 2rem; color: var(--warning-color); margin-bottom: 0.5rem;"></i>
                                    <h6>SMS Pendiente</h6>
                                    <p>Recibirá recordatorio antes de su cita</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div style="text-align: center; margin: 2rem 0;">
            @if($appointment->status === 'pending')
                <button class="btn btn-warning btn-lg" onclick="printTicket()">
                    <i class="fas fa-print"></i> Imprimir Comprobante
                </button>
            @endif
            
            <a href="{{ route('appointments.search') }}" class="btn btn-info btn-lg">
                <i class="fas fa-search"></i> Buscar Otro Turno
            </a>
            <a href="{{ route('appointments.create') }}" class="btn btn-success btn-lg">
                <i class="fas fa-plus"></i> Nueva Cita
            </a>
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-home"></i> Inicio
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar mapa con la ubicación de la sucursal
    const lat = {{ $appointment->branch->latitude }};
    const lng = {{ $appointment->branch->longitude }};
    const branchName = @json($appointment->branch->name);
    const branchAddress = @json($appointment->branch->address);
    
    const map = L.map('map').setView([lat, lng], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup(`<b>${branchName}</b><br>${branchAddress}`)
        .openPopup();
});

function printTicket() {
    const printContent = `
        <div style="font-family: Arial, sans-serif; max-width: 400px; margin: 0 auto; padding: 20px;">
            <div style="text-align: center; border-bottom: 2px solid #002c5f; padding-bottom: 1rem; margin-bottom: 1rem;">
                <h2 style="color: #002c5f; margin: 0;">Banco General</h2>
                <p style="margin: 0;">Sistema de Turnos</p>
            </div>
            
            <div style="text-align: center; margin: 2rem 0;">
                <div style="font-size: 3rem; font-weight: bold; color: #002c5f;">{{ $appointment->turn_code }}</div>
                <p>Código de Turno</p>
            </div>
            
            <div style="margin: 1rem 0;">
                <p><strong>Cliente:</strong> {{ $appointment->customer->name }}</p>
                <p><strong>Cédula:</strong> {{ $appointment->customer->cedula }}</p>
                <p><strong>Servicio:</strong> {{ $appointment->service->name }}</p>
                <p><strong>Sucursal:</strong> {{ $appointment->branch->name }}</p>
                <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</p>
                <p><strong>Hora:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
            </div>
            
            <div style="border-top: 1px solid #ccc; padding-top: 1rem; margin-top: 1rem; font-size: 0.9rem;">
                <p><strong>Instrucciones:</strong></p>
                <p>• Llegue 15 minutos antes de su cita</p>
                <p>• Traiga su cédula de identidad</p>
                <p>• Conserve este comprobante</p>
            </div>
            
            <div style="text-align: center; margin-top: 2rem; font-size: 0.8rem; color: #666;">
                <p>Impreso el {{ now()->format('d/m/Y g:i A') }}</p>
            </div>
        </div>
    `;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.print();
}
</script>
@endpush
