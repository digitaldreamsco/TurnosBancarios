@extends('installer.layout', ['currentStep' => 1])

@section('content')
<div class="text-center">
    <i class="fas fa-rocket text-6xl text-indigo-600 mb-6"></i>
    <h2 class="text-3xl font-bold text-gray-800 mb-4">¡Bienvenido al Instalador!</h2>
    <p class="text-lg text-gray-600 mb-8">
        Este asistente te guiará a través del proceso de instalación del <strong>Sistema de Turnos Multi-Tenant</strong>.
    </p>

    <div class="bg-indigo-50 border-l-4 border-indigo-500 p-6 mb-8 text-left">
        <h3 class="font-bold text-indigo-900 mb-3 flex items-center">
            <i class="fas fa-info-circle mr-2"></i> Características del Sistema
        </h3>
        <ul class="space-y-2 text-gray-700">
            <li><i class="fas fa-check text-green-500 mr-2"></i> Multi-tenant (múltiples organizaciones)</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Gestión de citas y turnos</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Personalización de logo y marca</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Múltiples sucursales y servicios</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Notificaciones por email</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Panel de administración completo</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Sistema de encuestas de satisfacción</li>
        </ul>
    </div>

    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 mb-8 text-left">
        <h3 class="font-bold text-yellow-900 mb-3 flex items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i> Antes de comenzar
        </h3>
        <ul class="space-y-2 text-gray-700">
            <li><i class="fas fa-database text-blue-500 mr-2"></i> Asegúrate de tener acceso a un servidor MySQL</li>
            <li><i class="fas fa-server text-blue-500 mr-2"></i> PHP 8.2 o superior instalado</li>
            <li><i class="fas fa-folder text-blue-500 mr-2"></i> Permisos de escritura en las carpetas del sistema</li>
            <li><i class="fas fa-globe text-blue-500 mr-2"></i> Configuración de subdominios (opcional para producción)</li>
        </ul>
    </div>

    <div class="flex justify-center gap-4">
        <a href="{{ route('installer.requirements') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200 flex items-center">
            Comenzar Instalación
            <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</div>
@endsection
