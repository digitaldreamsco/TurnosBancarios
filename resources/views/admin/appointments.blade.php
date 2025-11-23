@extends('layouts.app')

@section('title', 'Gestión de Citas - Panel de Administración')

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

    .filters-card {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .appointments-table {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background: var(--primary-color);
        color: white;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
    }

    .table td {
        padding: 1rem;
        border-bottom: 1px solid #eee;
    }

    .table tr:hover {
        background: #f8f9fa;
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

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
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
        <h1><i class="fas fa-calendar-alt"></i> Gestión de Citas</h1>
        <p>Administración de todas las citas del sistema</p>
    </div>

    <!-- Filtros -->
    <div class="filters-card">
        <h4><i class="fas fa-filter"></i> Filtros</h4>
        <form method="GET" action="{{ route('admin.appointments') }}">
            <div class="filters-grid">
                <div class="form-group">
                    <label for="status">Estado:</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmada</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completada</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="date_from">Desde:</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="form-group">
                    <label for="date_to">Hasta:</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabla de Citas -->
    <div class="appointments-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Sucursal</th>
                    <th>Fecha y Hora</th>
                    <th>Estado</th>
                    <th>Creada</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appointment)
                <tr>
                    <td><strong>{{ $appointment->turn_code }}</strong></td>
                    <td>
                        <div>{{ $appointment->customer->name }}</div>
                        <small style="color: #666;">{{ $appointment->customer->cedula }}</small>
                    </td>
                    <td>{{ $appointment->service->name }}</td>
                    <td>{{ $appointment->branch->name }}</td>
                    <td>
                        <div>{{ $appointment->appointment_date->format('d/m/Y') }}</div>
                        <small>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</small>
                    </td>
                    <td>
                        <span class="status-badge status-{{ $appointment->status }}">
                            @switch($appointment->status)
                                @case('pending') Pendiente @break
                                @case('confirmed') Confirmada @break
                                @case('completed') Completada @break
                                @case('cancelled') Cancelada @break
                            @endswitch
                        </span>
                    </td>
                    <td>
                        <small>{{ $appointment->created_at->format('d/m/Y H:i') }}</small>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="pagination-wrapper">
        {{ $appointments->links() }}
    </div>
</div>
@endsection
