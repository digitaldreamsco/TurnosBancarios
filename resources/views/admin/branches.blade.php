@extends('layouts.app')

@section('title', 'Gestión de Sucursales - Panel de Administración')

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

    .branches-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2rem;
    }

    .branch-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border: 1px solid #e0e0e0;
    }

    .branch-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .branch-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-color);
    }

    .branch-status {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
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

    .branch-info {
        margin-bottom: 1rem;
    }

    .branch-info-item {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        color: #666;
    }

    .branch-info-item i {
        color: var(--primary-color);
        margin-top: 0.2rem;
    }

    .branch-map {
        height: 200px;
        background: #f8f9fa;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        margin-top: 1rem;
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
</style>
@endpush

@section('content')
<div class="admin-container">
    <a href="{{ route('admin.dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i>
        Volver al Dashboard
    </a>

    <div class="admin-header">
        <h1><i class="fas fa-building"></i> Gestión de Sucursales</h1>
        <p>Administración de todas las sucursales del banco</p>
    </div>

    <div class="branches-grid">
        @foreach($branches as $branch)
        <div class="branch-card">
            <div class="branch-header">
                <div class="branch-name">{{ $branch->name }}</div>
                <span class="branch-status {{ $branch->active ? 'status-active' : 'status-inactive' }}">
                    {{ $branch->active ? 'Activa' : 'Inactiva' }}
                </span>
            </div>

            <div class="branch-info">
                <div class="branch-info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <div><strong>Dirección:</strong></div>
                        <div>{{ $branch->address }}</div>
                    </div>
                </div>

                <div class="branch-info-item">
                    <i class="fas fa-map"></i>
                    <div>
                        <div><strong>Distrito:</strong></div>
                        <div>{{ $branch->district }}</div>
                    </div>
                </div>

                <div class="branch-info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <div><strong>Horarios:</strong></div>
                        <div>{{ $branch->hours }}</div>
                    </div>
                </div>

                <div class="branch-info-item">
                    <i class="fas fa-globe"></i>
                    <div>
                        <div><strong>Coordenadas:</strong></div>
                        <div>{{ $branch->latitude }}, {{ $branch->longitude }}</div>
                    </div>
                </div>
            </div>

            <div class="branch-map" id="map-{{ $branch->id }}">
                <i class="fas fa-map"></i>
                Mapa de ubicación
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Aquí se pueden inicializar los mapas individuales si es necesario
    console.log('Gestión de sucursales cargada');
});
</script>
@endpush
@endsection
