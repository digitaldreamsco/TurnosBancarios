@extends('installer.layout', ['currentStep' => 2])

@section('content')
<div>
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Verificación de Requisitos del Sistema</h2>

    <!-- PHP Version -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-3">Versión de PHP</h3>
        <div class="bg-gray-50 p-4 rounded-lg">
            <div class="flex items-center justify-between">
                <span class="text-gray-700">{{ $requirements['php']['name'] }}</span>
                <div class="flex items-center">
                    <span class="text-sm text-gray-500 mr-3">Actual: {{ $requirements['php']['current'] }}</span>
                    @if($requirements['php']['met'])
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    @else
                        <i class="fas fa-times-circle text-red-500 text-xl"></i>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Extensions -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-3">Extensiones de PHP</h3>
        <div class="bg-gray-50 p-4 rounded-lg space-y-2">
            @foreach($requirements['extensions'] as $key => $extension)
                <div class="flex items-center justify-between py-2">
                    <span class="text-gray-700">{{ $extension['name'] }}</span>
                    @if($extension['met'])
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    @else
                        <i class="fas fa-times-circle text-red-500 text-xl"></i>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Permissions -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-700 mb-3">Permisos de Carpetas</h3>
        <div class="bg-gray-50 p-4 rounded-lg space-y-2">
            @foreach($requirements['permissions'] as $key => $permission)
                <div class="flex items-center justify-between py-2">
                    <span class="text-gray-700">{{ $permission['name'] }}</span>
                    @if($permission['met'])
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    @else
                        <i class="fas fa-times-circle text-red-500 text-xl"></i>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if(!$allMet)
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <p class="text-red-700">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Algunos requisitos no se cumplen. Por favor, corrige los problemas antes de continuar.
            </p>
        </div>
    @endif

    <!-- Navigation -->
    <div class="flex justify-between">
        <a href="{{ route('installer.welcome') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded-lg transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i> Atrás
        </a>
        @if($allMet)
            <a href="{{ route('installer.database') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                Continuar <i class="fas fa-arrow-right ml-2"></i>
            </a>
        @else
            <button disabled class="bg-gray-400 text-white font-bold py-3 px-6 rounded-lg cursor-not-allowed">
                Continuar <i class="fas fa-arrow-right ml-2"></i>
            </button>
        @endif
    </div>
</div>
@endsection
