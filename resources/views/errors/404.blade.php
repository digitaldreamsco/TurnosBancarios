@extends('layouts.app')

@section('title', 'Página no encontrada')

@section('content')
<div class="container" style="padding: 50px 20px; text-align: center;">
    <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 600px; margin: 0 auto;">
        <div style="color: #e74c3c; font-size: 4rem; margin-bottom: 20px;">
            <i class="fas fa-search-minus"></i>
        </div>
        
        <h1 style="color: #e74c3c; margin-bottom: 20px; font-size: 2rem;">Página no encontrada</h1>
        
        <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px;">
            Lo sentimos, la página que buscas no existe o ha sido movida.
        </p>
        
        <div style="margin-top: 30px;">
            <a href="{{ route('home') }}" 
               style="background: #0052A3; color: white; padding: 15px 30px; border: none; border-radius: 25px; font-size: 1.1rem; text-decoration: none; display: inline-block; margin: 10px;">
                <i class="fas fa-plus"></i> Crear Nueva Cita
            </a>
            
            <a href="{{ route('appointments.search') }}" 
               style="background: #17a2b8; color: white; padding: 15px 30px; border: none; border-radius: 25px; font-size: 1.1rem; text-decoration: none; display: inline-block; margin: 10px;">
                <i class="fas fa-search"></i> Buscar mi Turno
            </a>
            
            <a href="{{ route('dashboard') }}" 
               style="background: #6c757d; color: white; padding: 15px 30px; border: none; border-radius: 25px; font-size: 1.1rem; text-decoration: none; display: inline-block; margin: 10px;">
                <i class="fas fa-chart-bar"></i> Panel Administrativo
            </a>
        </div>
    </div>
</div>
@endsection
