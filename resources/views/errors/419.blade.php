@extends('layouts.app')

@section('title', 'Sesión Expirada')

@section('content')
<div class="container" style="padding: 50px 20px; text-align: center;">
    <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 600px; margin: 0 auto;">
        <div style="color: #e74c3c; font-size: 4rem; margin-bottom: 20px;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        
        <h1 style="color: #e74c3c; margin-bottom: 20px; font-size: 2rem;">Sesión Expirada</h1>
        
        <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px;">
            Tu sesión ha expirado por motivos de seguridad. Esto puede ocurrir cuando:
        </p>
        
        <ul style="list-style: none; padding: 0; margin-bottom: 30px; text-align: left;">
            <li style="margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                <i class="fas fa-clock" style="color: #e74c3c; margin-right: 10px;"></i>
                El formulario estuvo abierto por mucho tiempo
            </li>
            <li style="margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                <i class="fas fa-refresh" style="color: #e74c3c; margin-right: 10px;"></i>
                La página necesita ser recargada
            </li>
            <li style="margin-bottom: 10px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                <i class="fas fa-shield-alt" style="color: #e74c3c; margin-right: 10px;"></i>
                Medidas de seguridad del sistema
            </li>
        </ul>
        
        <div style="margin-top: 30px;">
            <a href="{{ route('appointments.create') }}" 
               style="background: #0052A3; color: white; padding: 15px 30px; border: none; border-radius: 25px; font-size: 1.1rem; text-decoration: none; display: inline-block; margin: 10px;">
                <i class="fas fa-redo"></i> Intentar Nuevamente
            </a>
            
            <a href="{{ route('home') }}" 
               style="background: #6c757d; color: white; padding: 15px 30px; border: none; border-radius: 25px; font-size: 1.1rem; text-decoration: none; display: inline-block; margin: 10px;">
                <i class="fas fa-home"></i> Ir al Inicio
            </a>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #e8f4f8; border-radius: 10px; border-left: 4px solid #0052A3;">
            <h4 style="color: #0052A3; margin-bottom: 10px;">💡 Consejo</h4>
            <p style="color: #0052A3; margin: 0;">
                Para evitar este error, completa el formulario sin interrupciones largas. 
                El proceso normalmente toma entre 3-5 minutos.
            </p>
        </div>
    </div>
</div>
@endsection
