@extends('layouts.app')

@section('title', 'Gestión de Servicios - Panel de Administración')

@push('styles')
<style>
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .admin-header {
        background: var(--primary-color);
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        text-align: center;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
    }

    .service-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border: 1px solid #e0e0e0;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-5px);
    }

    .service-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .service-name {
        font-size: 1.3rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 1rem;
    }

    .service-code {
        display: inline-block;
        background: var(--primary-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50%;
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 1rem;
        min-width: 50px;
        height: 50px;
        line-height: 30px;
    }

    .service-description {
        color: #666;
        line-height: 1.5;
        margin-bottom: 1.5rem;
    }

    .service-status {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-inactive {
        background: #f8d7da;
        color: #721c24;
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
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .back-link:hover {
        background: var(--primary-color);
        color: white;
    }

    .service-stats {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary-color);
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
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
        <h1><i class="fas fa-concierge-bell"></i> Gestión de Servicios</h1>
        <p>Administración de todos los servicios bancarios</p>
    </div>

    <!-- Estadísticas de Servicios -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $services->where('active', true)->count() }}</div>
            <div class="stat-label">Servicios Activos</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $services->where('active', false)->count() }}</div>
            <div class="stat-label">Servicios Inactivos</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $services->count() }}</div>
            <div class="stat-label">Total Servicios</div>
        </div>
    </div>

    <!-- Grid de Servicios -->
    <div class="services-grid">
        @foreach($services as $service)
        <div class="service-card">
            <div class="service-icon">
                <i class="fas fa-{{ $service->icon ?? 'concierge-bell' }}"></i>
            </div>
            
            <div class="service-name">{{ $service->name }}</div>
            
            <div class="service-code">{{ $service->code }}</div>
            
            <div class="service-description">
                {{ $service->description ?? 'Sin descripción disponible' }}
            </div>
            
            <div class="service-stats">
                <strong>Citas de hoy:</strong> 
                <span id="appointments-count-{{ $service->id }}">
                    {{ $service->appointments()->whereDate('appointment_date', today())->count() }}
                </span>
            </div>
            
            <div style="margin-top: 1rem;">
                <span class="service-status {{ $service->active ? 'status-active' : 'status-inactive' }}">
                    {{ $service->active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Gestión de servicios cargada');
    
    // Actualizar contadores cada 30 segundos
    setInterval(updateServiceStats, 30000);
});

function updateServiceStats() {
    // Aquí se puede implementar una actualización AJAX de las estadísticas
    console.log('Actualizando estadísticas de servicios...');
}
</script>
@endpush
@endsection
