<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta ya Completada - Banco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .completed-container {
            max-width: 600px;
            margin: 4rem auto;
            padding: 0 1rem;
        }
        .completed-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
        }
        .completed-header {
            background: linear-gradient(45deg, #ffc107, #ff8c00);
            color: white;
            padding: 3rem 2rem;
        }
        .completed-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .completed-body {
            padding: 3rem 2rem;
        }
        .btn-home {
            background: linear-gradient(45deg, #1e3c72, #2a5298);
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            background: linear-gradient(45deg, #2a5298, #1e3c72);
            color: white;
            text-decoration: none;
        }
        .info-box {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
        }
    </style>
</head>
<body>
    <div class="completed-container">
        <div class="completed-card">
            <div class="completed-header">
                <div class="completed-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h1>Encuesta ya Completada</h1>
                <p class="mb-0">Esta encuesta ya ha sido respondida</p>
            </div>

            <div class="completed-body">
                <div class="info-box">
                    <h5><i class="bi bi-info-circle"></i> Información del Turno</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Código:</strong> {{ $appointment->turn_code }}<br>
                            <strong>Cliente:</strong> {{ $appointment->customer->name }}<br>
                            <strong>Sucursal:</strong> {{ $appointment->branch->name }}
                        </div>
                        <div class="col-md-6">
                            <strong>Servicio:</strong> {{ $appointment->service->name }}<br>
                            <strong>Fecha:</strong> {{ $appointment->appointment_date->format('d/m/Y') }}<br>
                            <strong>Hora:</strong> {{ $appointment->appointment_time }}
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h5><i class="bi bi-check-circle-fill text-success"></i> Encuesta Completada</h5>
                    <p class="text-muted">
                        Ya hemos registrado su opinión sobre este servicio. 
                        Cada turno puede ser evaluado una sola vez para mantener 
                        la integridad de nuestros datos.
                    </p>
                    
                    @if($appointment->survey)
                    <small class="text-muted">
                        <strong>Fecha de completado:</strong> 
                        {{ $appointment->survey->created_at->format('d/m/Y \a \l\a\s H:i') }}
                    </small>
                    @endif
                </div>

                <div class="mb-4">
                    <h6><i class="bi bi-heart-fill text-danger"></i> ¡Gracias por su Feedback!</h6>
                    <p class="text-muted">
                        Su opinión es muy valiosa para nosotros y nos ayuda a 
                        mejorar continuamente nuestros servicios.
                    </p>
                </div>

                <a href="{{ route('home') }}" class="btn-home">
                    <i class="bi bi-house"></i> Volver al Inicio
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
