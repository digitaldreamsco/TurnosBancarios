@extends('layouts.app')

@section('title', 'Cita Confirmada - Sistema de Turnos')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="turn-display">
            <div style="font-size: 4rem; margin-bottom: 1rem;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>¡Cita Confirmada!</h2>
            <div class="turn-code">{{ $appointment->turn_code }}</div>
            <p>Su código de turno</p>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Detalles de su Cita
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> Información Personal</h5>
                        <p><strong>Nombre:</strong> {{ $appointment->customer->name }}</p>
                        <p><strong>Cédula:</strong> {{ $appointment->customer->cedula }}</p>
                        <p><strong>Teléfono:</strong> {{ $appointment->customer->phone }}</p>
                        <p><strong>Email:</strong> {{ $appointment->customer->email }}</p>
                    </div>
                    
                    <div class="col-md-6">
                        <h5><i class="fas fa-calendar"></i> Información de la Cita</h5>
                        <p><strong>Servicio:</strong> {{ $appointment->service->name }}</p>
                        <p><strong>Sucursal:</strong> {{ $appointment->branch->name }}</p>
                        <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, d F Y') }}</p>
                        <p><strong>Hora:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</p>
                        <p><strong>Estado:</strong> 
                            <span class="badge" style="background-color: var(--warning-color); color: var(--dark-color);">
                                Pendiente
                            </span>
                        </p>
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
                    </div>
                    <div class="col-md-6">
                        <div id="map" style="height: 300px; border-radius: 5px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-exclamation-triangle"></i> Instrucciones Importantes
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div style="text-align: center; padding: 1rem;">
                            <i class="fas fa-clock" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 0.5rem;"></i>
                            <h6>Puntualidad</h6>
                            <p>Llegue 15 minutos antes de su hora programada.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="text-align: center; padding: 1rem;">
                            <i class="fas fa-id-card" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 0.5rem;"></i>
                            <h6>Documentación</h6>
                            <p>Traiga su cédula de identidad original.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="text-align: center; padding: 1rem;">
                            <i class="fas fa-mobile-alt" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 0.5rem;"></i>
                            <h6>Notificaciones</h6>
                            <p>Recibirá recordatorios por SMS y email.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin: 2rem 0;">
            <a href="{{ route('appointments.search') }}" class="btn btn-info btn-lg">
                <i class="fas fa-search"></i> Consultar mi Turno
            </a>
            <a href="{{ route('appointments.create') }}" class="btn btn-secondary btn-lg">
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
</script>
@endpush
