<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Administrativo') - Banco</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1e3c72;
            --primary-gradient: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #3498db;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-header {
            background: var(--primary-gradient);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .admin-nav {
            background: white;
            border-bottom: 1px solid #dee2e6;
            padding: 0.75rem 0;
            margin-bottom: 2rem;
        }

        .admin-nav .nav-link {
            color: var(--dark-color);
            font-weight: 500;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .admin-nav .nav-link:hover {
            background-color: var(--light-color);
            color: var(--primary-color);
        }

        .admin-nav .nav-link.active {
            background: var(--primary-gradient);
            color: white;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
        }

        .card-header h3,
        .card-header h4,
        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
            transform: translateY(-1px);
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background-color: var(--light-color);
            border: none;
            font-weight: 600;
            color: var(--dark-color);
        }

        .admin-footer {
            margin-top: 3rem;
            padding: 2rem 0;
            border-top: 1px solid #dee2e6;
            background: white;
            text-align: center;
            color: #6c757d;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-weight: 500;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1rem;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            color: var(--primary-color);
            content: "›";
        }

        .alert {
            border: none;
            border-radius: 10px;
        }

        /* Fix para gráficos Chart.js */
        canvas {
            max-height: 400px !important;
            position: relative !important;
        }

        .chart-container {
            position: relative;
            height: 400px;
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .admin-header h1 {
                font-size: 1.5rem;
            }
            
            .admin-nav .nav-link {
                margin: 0.2rem 0;
                display: block;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-0">
                        <i class="fas fa-cog"></i> 
                        Panel Administrativo
                    </h1>
                    <p class="mb-0 opacity-75">Sistema de Gestión Bancaria</p>
                </div>
                <div>
                    <span class="text-white-50">
                        <i class="fas fa-calendar"></i> 
                        {{ now()->format('d/m/Y') }}
                    </span>
                    <span class="text-white-50 ms-3">
                        <i class="fas fa-clock"></i> 
                        <span id="current-time-header"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Navigation -->
    <div class="admin-nav">
        <div class="container-fluid">
            <nav class="nav">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.staff') ? 'active' : '' }}" href="{{ route('admin.staff') }}">
                    <i class="fas fa-user-tie"></i> Panel Funcionarios
                </a>
                <a class="nav-link {{ request()->routeIs('admin.queue') ? 'active' : '' }}" href="{{ route('admin.queue') }}">
                    <i class="fas fa-users-cog"></i> Gestión Cola
                </a>
                <a class="nav-link {{ request()->routeIs('admin.appointments') ? 'active' : '' }}" href="{{ route('admin.appointments') }}">
                    <i class="fas fa-calendar-alt"></i> Citas
                </a>
                <a class="nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}">
                    <i class="fas fa-chart-line"></i> Analíticas
                </a>
                <a class="nav-link {{ request()->routeIs('admin.branches') ? 'active' : '' }}" href="{{ route('admin.branches') }}">
                    <i class="fas fa-building"></i> Sucursales
                </a>
                <a class="nav-link {{ request()->routeIs('admin.services') ? 'active' : '' }}" href="{{ route('admin.services') }}">
                    <i class="fas fa-gear"></i> Servicios
                </a>
                <a class="nav-link {{ request()->routeIs('admin.configurations') ? 'active' : '' }}" href="{{ route('admin.configurations') }}">
                    <i class="fas fa-cogs"></i> Configuración
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Admin Footer -->
    <footer class="admin-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <p class="mb-0">
                        © {{ date('Y') }} Sistema de Turnos Bancarios - 
                        <strong>Versión 2.0</strong>
                    </p>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <p class="mb-0">
                        <i class="fas fa-heart text-danger"></i> 
                        Desarrollado para la excelencia en el servicio
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

    <!-- Header Clock Script -->
    <script>
        function updateHeaderTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-ES', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            
            const clockElement = document.getElementById('current-time-header');
            if (clockElement) {
                clockElement.textContent = timeString;
            }
        }

        // Update time every second
        setInterval(updateHeaderTime, 1000);
        updateHeaderTime(); // Initial call
    </script>

    @stack('scripts')
</body>
</html>
