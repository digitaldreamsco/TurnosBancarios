@extends('installer.layout', ['currentStep' => 3])

@section('content')
<div>
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Configuración de Base de Datos</h2>

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('installer.database.save') }}" method="POST" id="databaseForm">
        @csrf

        <div class="space-y-4 mb-6">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-server text-indigo-600 mr-2"></i> Host de Base de Datos
                </label>
                <input type="text" name="db_host" value="{{ old('db_host', '127.0.0.1') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
                <p class="text-sm text-gray-500 mt-1">Generalmente localhost o 127.0.0.1</p>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-network-wired text-indigo-600 mr-2"></i> Puerto
                </label>
                <input type="number" name="db_port" value="{{ old('db_port', '3306') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-database text-indigo-600 mr-2"></i> Nombre de Base de Datos Principal
                </label>
                <input type="text" name="db_database" value="{{ old('db_database', 'turnos_saas_main') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
                <p class="text-sm text-gray-500 mt-1">Esta BD almacenará la información de todos los tenants</p>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-user text-indigo-600 mr-2"></i> Usuario de MySQL
                </label>
                <input type="text" name="db_username" value="{{ old('db_username', 'root') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-lock text-indigo-600 mr-2"></i> Contraseña
                </label>
                <input type="password" name="db_password" value="{{ old('db_password') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="text-sm text-gray-500 mt-1">Dejar vacío si no tiene contraseña</p>
            </div>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
            <p class="text-blue-700">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Nota:</strong> Este usuario debe tener permisos para crear bases de datos, ya que se crearán bases de datos separadas para cada tenant.
            </p>
        </div>

        <!-- Test Connection -->
        <div class="mb-6">
            <button type="button" id="testConnection" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                <i class="fas fa-plug mr-2"></i> Probar Conexión
            </button>
            <span id="connectionResult" class="ml-4"></span>
        </div>

        <!-- Navigation -->
        <div class="flex justify-between">
            <a href="{{ route('installer.requirements') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded-lg transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Atrás
            </a>
            <button type="submit" id="continueBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200" disabled>
                Continuar <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('testConnection').addEventListener('click', function() {
    const btn = this;
    const result = document.getElementById('connectionResult');
    const continueBtn = document.getElementById('continueBtn');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Probando...';
    result.innerHTML = '';

    const formData = new FormData(document.getElementById('databaseForm'));

    fetch('{{ route("installer.database.test") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            result.innerHTML = '<span class="text-green-600"><i class="fas fa-check-circle mr-2"></i>' + data.message + '</span>';
            continueBtn.disabled = false;
        } else {
            result.innerHTML = '<span class="text-red-600"><i class="fas fa-times-circle mr-2"></i>' + data.message + '</span>';
            continueBtn.disabled = true;
        }
    })
    .catch(error => {
        result.innerHTML = '<span class="text-red-600"><i class="fas fa-times-circle mr-2"></i>Error al probar conexión</span>';
        continueBtn.disabled = true;
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-plug mr-2"></i> Probar Conexión';
    });
});
</script>
@endpush
