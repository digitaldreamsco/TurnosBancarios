@extends('installer.layout', ['currentStep' => 4])

@section('content')
<div>
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Configuración de tu Primera Organización</h2>

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('installer.tenant.create') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Información de la Organización -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                <i class="fas fa-building text-indigo-600 mr-2"></i> Información de la Organización
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nombre de la Organización *</label>
                    <input type="text" name="name" value="{{ old('name') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Ej: Banco Nacional" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Subdominio *</label>
                    <div class="flex items-center">
                        <input type="text" name="subdomain" value="{{ old('subdomain') }}" 
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                               placeholder="miempresa" pattern="[a-z0-9-]+" required>
                        <span class="px-4 py-2 bg-gray-200 border border-l-0 border-gray-300 rounded-r-lg">.tudominio.com</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">Solo letras minúsculas, números y guiones. Ejemplo: banco-nacional</p>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Logo (opcional)</label>
                    <input type="file" name="logo" accept="image/*" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p class="text-sm text-gray-500 mt-1">Formatos: JPG, PNG. Máximo 2MB</p>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nombre de Base de Datos *</label>
                    <input type="text" name="db_name" value="{{ old('db_name', 'tenant_'.uniqid()) }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           pattern="[a-z0-9_]+" required>
                    <p class="text-sm text-gray-500 mt-1">Solo letras minúsculas, números y guiones bajos</p>
                </div>
            </div>
        </div>

        <!-- Usuario Administrador -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                <i class="fas fa-user-shield text-indigo-600 mr-2"></i> Cuenta de Administrador
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nombre Completo *</label>
                    <input type="text" name="admin_name" value="{{ old('admin_name') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email *</label>
                    <input type="email" name="admin_email" value="{{ old('admin_email') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Contraseña *</label>
                    <input type="password" name="admin_password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           minlength="8" required>
                    <p class="text-sm text-gray-500 mt-1">Mínimo 8 caracteres</p>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Confirmar Contraseña *</label>
                    <input type="password" name="admin_password_confirmation" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           minlength="8" required>
                </div>
            </div>
        </div>

        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <p class="text-green-700">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>¡Casi listo!</strong> Se creará tu organización con una base de datos independiente y datos de ejemplo.
            </p>
        </div>

        <!-- Navigation -->
        <div class="flex justify-between">
            <a href="{{ route('installer.database') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded-lg transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Atrás
            </a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                Finalizar Instalación <i class="fas fa-check ml-2"></i>
            </button>
        </div>
    </form>
</div>
@endsection
