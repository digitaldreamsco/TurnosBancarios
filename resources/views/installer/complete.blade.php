@extends('installer.layout', ['currentStep' => 5])

@section('content')
<div class="text-center">
    <i class="fas fa-check-circle text-6xl text-green-500 mb-6"></i>
    <h2 class="text-3xl font-bold text-gray-800 mb-4">¡Instalación Completada!</h2>
    <p class="text-lg text-gray-600 mb-8">
        El sistema ha sido instalado exitosamente. Ya puedes comenzar a usar tu Sistema de Turnos SaaS.
    </p>

    <div class="bg-green-50 border-l-4 border-green-500 p-6 mb-8 text-left">
        <h3 class="font-bold text-green-900 mb-3 flex items-center">
            <i class="fas fa-info-circle mr-2"></i> Próximos Pasos
        </h3>
        <ul class="space-y-2 text-gray-700">
            <li><i class="fas fa-check text-green-500 mr-2"></i> Inicia sesión con las credenciales que creaste</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Configura tus sucursales y servicios</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Personaliza el logo y colores de tu marca</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Configura las notificaciones por email</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i> Invita a tu equipo de trabajo</li>
        </ul>
    </div>

    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8 text-left">
        <h3 class="font-bold text-blue-900 mb-3 flex items-center">
            <i class="fas fa-cog mr-2"></i> Configuración de Subdominios (Producción)
        </h3>
        <p class="text-gray-700 mb-3">
            Para que funcionen los subdominios en producción, necesitas configurar un wildcard DNS:
        </p>
        <pre class="bg-gray-800 text-green-400 p-4 rounded-lg text-sm">*.tudominio.com  A  TU_IP_SERVIDOR</pre>
        <p class="text-sm text-gray-600 mt-3">
            Consulta la documentación completa para más detalles sobre la configuración de subdominios.
        </p>
    </div>

    <div class="flex justify-center gap-4">
        <a href="/" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200 flex items-center">
            <i class="fas fa-home mr-2"></i> Ir al Panel Principal
        </a>
        <a href="/admin" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200 flex items-center">
            <i class="fas fa-user-shield mr-2"></i> Ir al Panel Admin
        </a>
    </div>
</div>
@endsection
