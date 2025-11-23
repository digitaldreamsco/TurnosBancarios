<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias por su Encuesta! - Banco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .thank-you-container {
            max-width: 600px;
            margin: 4rem auto;
            padding: 0 1rem;
        }
        .thank-you-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
        }
        .thank-you-header {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 3rem 2rem;
        }
        .thank-you-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .thank-you-body {
            padding: 3rem 2rem;
        }
        .rating-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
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
        .star-display {
            color: #ffc107;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="thank-you-container">
        <div class="thank-you-card">
            <div class="thank-you-header">
                <div class="thank-you-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h1>¡Gracias por su Encuesta!</h1>
                <p class="mb-0">Su opinión es muy valiosa para nosotros</p>
            </div>

            <div class="thank-you-body">
                <div class="rating-summary">
                    <h5><i class="bi bi-clipboard-data"></i> Resumen de su Calificación</h5>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Servicio:</strong><br>
                                <span class="star-display">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $survey->service_rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </span>
                            </div>
                            <div class="mb-3">
                                <strong>Tiempo de Espera:</strong><br>
                                <span class="star-display">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $survey->wait_time_rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Personal:</strong><br>
                                <span class="star-display">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $survey->staff_rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </span>
                            </div>
                            <div class="mb-3">
                                <strong>Experiencia General:</strong><br>
                                <span class="badge bg-primary fs-5">{{ $survey->overall_experience }}/10</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Servicio Correcto:</strong><br>
                                @if($survey->correct_service)
                                    <span class="text-success"><i class="bi bi-check-lg"></i> Sí</span>
                                @else
                                    <span class="text-warning"><i class="bi bi-x-lg"></i> No</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <strong>Nos Recomendaría:</strong><br>
                                @if($survey->would_recommend)
                                    <span class="text-success"><i class="bi bi-thumbs-up"></i> Sí</span>
                                @else
                                    <span class="text-warning"><i class="bi bi-thumbs-down"></i> No</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($survey->comments)
                    <div class="mt-4">
                        <strong>Sus Comentarios:</strong><br>
                        <em>"{{ $survey->comments }}"</em>
                    </div>
                    @endif
                </div>

                <div class="mb-4">
                    <h5><i class="bi bi-heart-fill text-danger"></i> Su Opinión Nos Ayuda a Mejorar</h5>
                    <p class="text-muted">
                        Trabajamos constantemente para brindarle el mejor servicio. 
                        Su feedback nos permite identificar áreas de mejora y celebrar nuestros logros.
                    </p>
                </div>

                <div class="mb-4">
                    <h6><i class="bi bi-star-fill text-warning"></i> Datos de la Encuesta</h6>
                    <div class="row text-start">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <strong>Turno:</strong> {{ $appointment->turn_code }}<br>
                                <strong>Sucursal:</strong> {{ $appointment->branch->name }}<br>
                                <strong>Servicio:</strong> {{ $appointment->service->name }}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <strong>Fecha:</strong> {{ $appointment->appointment_date->format('d/m/Y') }}<br>
                                <strong>Encuesta completada:</strong> {{ $survey->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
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
