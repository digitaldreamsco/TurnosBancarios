<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador - Sistema de Turnos SaaS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <i class="fas fa-clock text-6xl text-indigo-600 mb-4"></i>
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Sistema de Turnos SaaS</h1>
                <p class="text-gray-600">Instalador Multi-Tenant</p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex justify-between items-center">
                    @php
                        $steps = [
                            ['name' => 'Bienvenida', 'route' => 'installer.welcome', 'icon' => 'home'],
                            ['name' => 'Requisitos', 'route' => 'installer.requirements', 'icon' => 'check-circle'],
                            ['name' => 'Base de Datos', 'route' => 'installer.database', 'icon' => 'database'],
                            ['name' => 'Configuración', 'route' => 'installer.tenant', 'icon' => 'cog'],
                            ['name' => 'Completado', 'route' => 'installer.complete', 'icon' => 'flag-checkered'],
                        ];
                        $currentStep = $currentStep ?? 1;
                    @endphp

                    @foreach($steps as $index => $step)
                        <div class="flex items-center {{ $index > 0 ? 'flex-1' : '' }}">
                            @if($index > 0)
                                <div class="flex-1 h-1 {{ $index < $currentStep ? 'bg-indigo-600' : 'bg-gray-300' }}"></div>
                            @endif
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $index < $currentStep ? 'bg-indigo-600 text-white' : ($index == $currentStep ? 'bg-indigo-500 text-white' : 'bg-gray-300 text-gray-600') }}">
                                    <i class="fas fa-{{ $step['icon'] }}"></i>
                                </div>
                                <span class="text-xs mt-2 text-gray-600">{{ $step['name'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Content Card -->
            <div class="bg-white rounded-lg shadow-xl p-8">
                @yield('content')
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 text-gray-600 text-sm">
                <p>&copy; {{ date('Y') }} Sistema de Turnos SaaS. Todos los derechos reservados.</p>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
