@extends('layouts.app')

@section('title', 'Consultar Turno - Sistema de Turnos')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-search"></i> Consultar mi Turno
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('appointments.find') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="turn_code">
                            <i class="fas fa-ticket-alt"></i> Código de Turno
                        </label>
                        <input type="text" 
                               class="form-control @error('turn_code') is-invalid @enderror" 
                               id="turn_code" 
                               name="turn_code" 
                               placeholder="Ejemplo: C01, A15, P03"
                               value="{{ old('turn_code') }}"
                               style="font-size: 1.2rem; text-align: center; font-weight: bold;"
                               required>
                        @error('turn_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Ingrese el código de turno que recibió al crear su cita.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-search"></i> Buscar Turno
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-question-circle"></i> ¿No encuentra su turno?
            </div>
            <div class="card-body">
                <p>Si no recuerda su código de turno o tiene algún problema, puede:</p>
                <ul>
                    <li>Revisar su correo electrónico de confirmación</li>
                    <li>Verificar sus mensajes SMS</li>
                    <li>Contactar directamente a la sucursal</li>
                    <li>Crear una nueva cita si es necesario</li>
                </ul>
                
                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="{{ route('appointments.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Nueva Cita
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Formatear código de turno mientras se escribe
    const turnCodeInput = document.getElementById('turn_code');
    
    turnCodeInput.addEventListener('input', function() {
        // Convertir a mayúsculas y remover espacios
        this.value = this.value.toUpperCase().replace(/\s/g, '');
    });
});
</script>
@endpush
