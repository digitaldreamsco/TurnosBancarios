@extends('layouts.app')

@section('title', 'Panel de Administración - Sistema de Turnos')

@push('styles')
<style>
    /* Estilos específicos para admin */
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
         <!-- Acciones Rápidas -->
        <div class="admin-card">
            <h3><i class="fas fa-tools"></i> Acciones Rápidas</h3>
            <div style="display: grid; gap: 1rem;">
                <a href="{{ route('admin.queue') }}" class="btn btn-success">
                    <i class="fas fa-users-cog"></i> Gestionar Cola de Turnos
                </a>
                <a href="{{ route('admin.appointments') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-alt"></i> Gestionar Citas
                </a>
                <a href="{{ route('admin.branches') }}" class="btn btn-secondary">
                    <i class="fas fa-building"></i> Gestionar Sucursales
                </a>
                <a href="{{ route('admin.services') }}" class="btn btn-info">
                    <i class="fas fa-concierge-bell"></i> Gestionar Servicios
                </a>
                <a href="{{ route('admin.configurations') }}" class="btn btn-warning">
                    <i class="fas fa-cog"></i> Configuraciones</a>
            </div>
        </div>0px;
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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: var(--shadow-primary);
        text-align: center;
        border-left: 4px solid var(--primary-color);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: var(--primary-color);
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
        margin-top: 0.5rem;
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

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-pending { background: #fff3cd; color: #856404; }
    .status-confirmed { background: #d1ecf1; color: #0c5460; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }

    .recent-appointments {
        max-height: 400px;
        overflow-y: auto;
    }

    .appointment-item {
        padding: 1rem;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: between;
        align-items: center;
    }

    .appointment-info {
        flex: 1;
    }

    .appointment-time {
        font-weight: bold;
        color: var(--primary-color);
    }

    .chart-container {
        height: 300px;
        margin-top: 1rem;
    }
</style>
@endpush

@section('content')
<div class="admin-container">
    <a href="{{ route('home') }}" class="back-link">
        <i class="fas fa-arrow-left"></i>
        Volver al Sistema de Turnos
    </a>

    <div class="admin-header">
        <h1><i class="fas fa-cogs"></i> Panel de Administración</h1>
        <p>Configuración del Sistema de Turnos - Banco General</p>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_appointments_today'] }}</div>
            <div class="stat-label">Citas Hoy</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['pending_appointments'] }}</div>
            <div class="stat-label">Pendientes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['confirmed_appointments'] }}</div>
            <div class="stat-label">Confirmadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['completed_appointments_today'] }}</div>
            <div class="stat-label">Completadas Hoy</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_customers'] }}</div>
            <div class="stat-label">Total Clientes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_branches'] }}</div>
            <div class="stat-label">Sucursales Activas</div>
        </div>
    </div>

    <div class="admin-grid">
        <!-- Citas Recientes -->
        <div class="admin-card">
            <h3><i class="fas fa-calendar-alt"></i> Citas Recientes</h3>
            <div class="recent-appointments">
                @foreach($recent_appointments as $appointment)
                <div class="appointment-item">
                    <div class="appointment-info">
                        <div class="appointment-time">
                            {{ $appointment->turn_code }} - {{ $appointment->customer->name }}
                        </div>
                        <div>
                            {{ $appointment->service->name }} - {{ $appointment->branch->name }}
                        </div>
                        <div style="font-size: 0.8rem; color: #666;">
                            {{ $appointment->appointment_date->format('d/m/Y') }} a las {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                        </div>
                    </div>
                    <span class="status-badge status-{{ $appointment->status }}">
                        @switch($appointment->status)
                            @case('pending') Pendiente @break
                            @case('confirmed') Confirmada @break
                            @case('completed') Completada @break
                            @case('cancelled') Cancelada @break
                        @endswitch
                    </span>
                </div>
                @endforeach
            </div>
            <a href="{{ route('admin.appointments') }}" class="btn btn-primary" style="margin-top: 1rem;">
                Ver Todas las Citas
            </a>
        </div>

        <!-- Citas por Servicio -->
        <div class="admin-card">
            <h3><i class="fas fa-chart-pie"></i> Citas por Servicio (Hoy)</h3>
            @if($appointments_by_service->count() > 0)
                @foreach($appointments_by_service as $service => $count)
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>{{ $service }}</span>
                    <strong>{{ $count }}</strong>
                </div>
                @endforeach
            @else
                <p style="color: #666; text-align: center;">No hay citas programadas para hoy</p>
            @endif
        </div>

        <!-- Citas por Sucursal -->
        <div class="admin-card">
            <h3><i class="fas fa-building"></i> Citas por Sucursal (Hoy)</h3>
            @if($appointments_by_branch->count() > 0)
                @foreach($appointments_by_branch as $branch => $count)
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>{{ $branch }}</span>
                    <strong>{{ $count }}</strong>
                </div>
                @endforeach
            @else
                <p style="color: #666; text-align: center;">No hay citas programadas para hoy</p>
            @endif
        </div>

        <!-- Acciones Rápidas -->
        <div class="admin-card">
            <h3><i class="fas fa-tools"></i> Acciones Rápidas</h3>
            <div style="display: grid; gap: 1rem;">
                <a href="{{ route('admin.analytics') }}" class="btn btn-success">
                    <i class="fas fa-chart-bar"></i> Dashboard de Analytics
                </a>
                <a href="{{ route('admin.appointments') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-alt"></i> Gestionar Citas
                </a>
                <a href="{{ route('admin.branches') }}" class="btn btn-secondary">
                    <i class="fas fa-building"></i> Gestionar Sucursales
                </a>
                <a href="{{ route('admin.services') }}" class="btn btn-info">
                    <i class="fas fa-concierge-bell"></i> Gestionar Servicios
                </a>
                <a href="{{ route('admin.configurations') }}" class="btn btn-warning">
                    <i class="fas fa-cog"></i> Configuraciones
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
