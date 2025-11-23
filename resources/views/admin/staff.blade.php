@extends('layouts.app')

@section('title', 'Panel Funcionarios - Sistema de Turnos')

@push('styles')
<style>
    .staff-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
        background: var(--gradient-bg);
        min-height: 100vh;
    }

    .staff-header {
        background: linear-gradient(135deg, #0052A3 0%, #0066CC 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 82, 163, 0.3);
    }

    .quick-access {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .access-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .access-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        border-color: var(--primary-color);
    }

    .access-card .icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .access-card h3 {
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .access-card p {
        color: #666;
        margin-bottom: 1.5rem;
    }

    .branch-selector-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .branch-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .branch-option {
        padding: 1.5rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .branch-option:hover {
        border-color: var(--primary-color);
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 82, 163, 0.1);
    }

    .branch-option.selected {
        border-color: var(--primary-color);
        background: linear-gradient(135deg, rgba(0, 82, 163, 0.1) 0%, rgba(0, 102, 204, 0.1) 100%);
    }

    .branch-option h4 {
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .branch-option p {
        color: #666;
        font-size: 0.9rem;
        margin: 0;
    }

    .action-buttons {
        text-align: center;
        margin-top: 2rem;
    }

    .btn-large {
        padding: 1rem 2rem;
        font-size: 1.2rem;
        border-radius: 10px;
        margin: 0 0.5rem;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-queue {
        background: linear-gradient(135deg, #28A745 0%, #20C997 100%);
        color: white;
        border: none;
    }

    .btn-queue:hover {
        background: linear-gradient(135deg, #218838 0%, #1E7E34 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-admin {
        background: linear-gradient(135deg, #0052A3 0%, #0066CC 100%);
        color: white;
        border: none;
    }

    .btn-admin:hover {
        background: linear-gradient(135deg, #004494 0%, #0052A3 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 82, 163, 0.3);
    }

    .stats-preview {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-top: 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary-color);
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .time-display {
        background: linear-gradient(135deg, #E31E24 0%, #FF4444 100%);
        color: white;
        padding: 1rem;
        border-radius: 10px;
        text-align: center;
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .quick-access {
            grid-template-columns: 1fr;
        }
        
        .branch-grid {
            grid-template-columns: 1fr;
        }
        
        .btn-large {
            display: block;
            margin: 0.5rem 0;
        }
    }
</style>
@endpush

@section('content')
<div class="staff-container">
    <!-- Header -->
    <div class="staff-header">
        <h1><i class="fas fa-user-tie"></i> Panel de Funcionarios</h1>
        <p>Gestión de turnos y atención al cliente - Banco General</p>
    </div>

    <!-- Time Display -->
    <div class="time-display">
        <i class="fas fa-clock"></i> 
        <span id="current-time"></span> - 
        <span id="current-date"></span>
    </div>

    <!-- Quick Access Cards -->
    <div class="quick-access">
        <div class="access-card">
            <div class="icon">
                <i class="fas fa-users-cog"></i>
            </div>
            <h3>Gestión de Cola</h3>
            <p>Administre la cola de turnos en tiempo real, llame clientes y marque turnos como completados</p>
            <a href="{{ route('admin.queue') }}" class="btn btn-success">
                <i class="fas fa-play"></i> Acceder a Cola
            </a>
        </div>

        <div class="access-card">
            <div class="icon">
                <i class="fas fa-tv"></i>
            </div>
            <h3>Pantalla de Turnos</h3>
            <p>Pantalla de visualización para mostrar turnos actuales a los clientes en la sucursal</p>
            <a href="{{ route('display.screen') }}?selector=true" class="btn btn-info" target="_blank">
                <i class="fas fa-external-link-alt"></i> Abrir Pantalla
            </a>
        </div>

        <div class="access-card">
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h3>Gestión de Citas</h3>
            <p>Vea todas las citas programadas, modifique estados y administre la agenda</p>
            <a href="{{ route('admin.appointments') }}" class="btn btn-primary">
                <i class="fas fa-list"></i> Ver Citas
            </a>
        </div>

        <div class="access-card">
            <div class="icon">
                <i class="fas fa-chart-bar"></i>
            </div>
            <h3>Estadísticas</h3>
            <p>Vea reportes y estadísticas del día, por sucursal y servicios</p>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning">
                <i class="fas fa-analytics"></i> Ver Reportes
            </a>
        </div>

        <div class="access-card">
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3>Encuestas y Analíticas</h3>
            <p>Dashboard con métricas de satisfacción del cliente y análisis de datos</p>
            <a href="{{ route('admin.analytics') }}" class="btn btn-info">
                <i class="fas fa-chart-pie"></i> Ver Analíticas
            </a>
        </div>
    </div>

    <!-- Branch Selector -->
    <div class="branch-selector-card">
        <h3><i class="fas fa-building"></i> Seleccionar Sucursal de Trabajo</h3>
        <p>Elija la sucursal donde trabajará hoy para acceder directamente a su cola de turnos</p>
        
        <div class="branch-grid">
            @foreach($branches as $branch)
            <div class="branch-option" data-branch-id="{{ $branch->id }}" onclick="selectBranch({{ $branch->id }}, '{{ $branch->name }}')">
                <h4>{{ $branch->name }}</h4>
                <p><i class="fas fa-map-marker-alt"></i> {{ $branch->address }}</p>
                <p><i class="fas fa-clock"></i> {{ $branch->hours }}</p>
            </div>
            @endforeach
        </div>

        <div class="action-buttons">
            <button class="btn-large btn-queue" id="go-to-queue-btn" onclick="goToQueueWithBranch()" disabled>
                <i class="fas fa-users-cog"></i> Ir a Cola de Turnos
            </button>
            <a href="{{ route('admin.manual') }}" class="btn-large btn-admin">
                <i class="fas fa-book"></i> Manual de Usuario
            </a>
        </div>
    </div>

    <!-- Stats Preview -->
    <div class="stats-preview">
        <h3><i class="fas fa-chart-pie"></i> Resumen del Día</h3>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ $stats['total_today'] }}</div>
                <div class="stat-label">Turnos Hoy</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['pending'] }}</div>
                <div class="stat-label">Pendientes</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['completed'] }}</div>
                <div class="stat-label">Completados</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['active_branches'] }}</div>
                <div class="stat-label">Sucursales Activas</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedBranch = null;

document.addEventListener('DOMContentLoaded', function() {
    updateDateTime();
    setInterval(updateDateTime, 1000);
});

function updateDateTime() {
    const now = new Date();
    
    document.getElementById('current-time').textContent = now.toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
    
    document.getElementById('current-date').textContent = now.toLocaleDateString('es-ES', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function selectBranch(branchId, branchName) {
    // Remove previous selection
    document.querySelectorAll('.branch-option').forEach(option => {
        option.classList.remove('selected');
    });
    
    // Select current branch
    event.target.closest('.branch-option').classList.add('selected');
    selectedBranch = branchId;
    
    // Enable button
    const button = document.getElementById('go-to-queue-btn');
    button.disabled = false;
    button.innerHTML = `<i class="fas fa-users-cog"></i> Ir a Cola - ${branchName}`;
}

function goToQueueWithBranch() {
    if (selectedBranch) {
        // Store selected branch in session storage for the queue page
        sessionStorage.setItem('selectedBranch', selectedBranch);
        window.location.href = '{{ route("admin.queue") }}';
    }
}
</script>
@endpush
