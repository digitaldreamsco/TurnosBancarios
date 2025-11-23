@extends('layouts.app')

@section('title', 'Sistema de Turnos Bancarios - Banco General')

@section('content')
<div class="row">
    <div class="col">
        <div class="turn-display">
            <h1><i class="fas fa-university"></i> Banco General</h1>
            <p>Sistema de Turnos Bancarios</p>
            <div style="margin-top: 2rem;">
                <a href="{{ route('appointments.create') }}" class="btn btn-warning btn-lg">
                    <i class="fas fa-calendar-plus"></i> Solicitar Turno
                </a>
                <a href="{{ route('appointments.search') }}" class="btn btn-info btn-lg">
                    <i class="fas fa-search"></i> Consultar Turno
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-bar"></i> Estadísticas del Sistema
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="stat-card" style="background: linear-gradient(135deg, #17a2b8, #138496); color: white; padding: 1.5rem; border-radius: 10px; text-align: center; margin-bottom: 1rem;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-building"></i>
                            </div>
                            <div style="font-size: 2rem; font-weight: bold;">{{ $stats['total_branches'] }}</div>
                            <div>Sucursales Activas</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #1e7e34); color: white; padding: 1.5rem; border-radius: 10px; text-align: center; margin-bottom: 1rem;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-concierge-bell"></i>
                            </div>
                            <div style="font-size: 2rem; font-weight: bold;">{{ $stats['total_services'] }}</div>
                            <div>Servicios Disponibles</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card" style="background: linear-gradient(135deg, #ffc107, #e0a800); color: #212529; padding: 1.5rem; border-radius: 10px; text-align: center; margin-bottom: 1rem;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div style="font-size: 2rem; font-weight: bold;">{{ $stats['today_appointments'] }}</div>
                            <div>Turnos Hoy</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card" style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; padding: 1.5rem; border-radius: 10px; text-align: center; margin-bottom: 1rem;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div style="font-size: 2rem; font-weight: bold;">{{ $stats['pending_appointments'] }}</div>
                            <div>Turnos Pendientes</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clock"></i> Turnos Recientes
            </div>
            <div class="card-body">
                @if($recent_appointments->count() > 0)
                    @foreach($recent_appointments as $appointment)
                        <div style="border-bottom: 1px solid #eee; padding: 0.75rem 0;">
                            <div style="font-weight: bold; color: var(--primary-color);">
                                {{ $appointment->turn_code }}
                            </div>
                            <div style="font-size: 0.9rem; color: #666;">
                                {{ $appointment->customer->name }}<br>
                                {{ $appointment->service->name }}<br>
                                <small>{{ $appointment->branch->name }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div style="text-align: center; color: #666; padding: 2rem;">
                        <i class="fas fa-calendar-times" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <p>No hay turnos programados para hoy</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Información Importante
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div style="text-align: center; padding: 1rem;">
                            <i class="fas fa-mobile-alt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                            <h4>Notificaciones SMS</h4>
                            <p>Recibirás una confirmación por SMS cuando tu turno esté próximo.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="text-align: center; padding: 1rem;">
                            <i class="fas fa-envelope" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                            <h4>Confirmación Email</h4>
                            <p>Te enviaremos los detalles de tu cita por correo electrónico.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="text-align: center; padding: 1rem;">
                            <i class="fas fa-clock" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                            <h4>Puntualidad</h4>
                            <p>Te recomendamos llegar 15 minutos antes de tu hora programada.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
