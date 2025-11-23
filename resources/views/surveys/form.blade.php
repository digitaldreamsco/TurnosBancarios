<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta de Satisfacción - Banco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .survey-container {
            max-width: 700px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .survey-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .survey-header {
            background: linear-gradient(45deg, #1e3c72, #2a5298);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .survey-body {
            padding: 2rem;
        }
        .rating-group {
            margin-bottom: 2rem;
        }
        .star-rating {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1rem 0;
        }
        .star {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }
        .star:hover,
        .star.active {
            color: #ffc107;
        }
        .number-rating {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1rem 0;
        }
        .number-btn {
            width: 40px;
            height: 40px;
            border: 2px solid #ddd;
            border-radius: 50%;
            background: white;
            color: #666;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .number-btn:hover,
        .number-btn.active {
            background: #2a5298;
            color: white;
            border-color: #2a5298;
        }
        .service-check {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin: 1rem 0;
        }
        .service-option {
            padding: 0.75rem 1.5rem;
            border: 2px solid #ddd;
            border-radius: 50px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
        }
        .service-option:hover,
        .service-option.active {
            background: #2a5298;
            color: white;
            border-color: #2a5298;
        }
        .btn-submit {
            background: linear-gradient(45deg, #1e3c72, #2a5298);
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            background: linear-gradient(45deg, #2a5298, #1e3c72);
        }
        .appointment-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="survey-container">
        <div class="survey-card">
            <div class="survey-header">
                <h1><i class="bi bi-clipboard-heart"></i> Encuesta de Satisfacción</h1>
                <p class="mb-0">Su opinión es muy importante para nosotros</p>
            </div>

            <div class="survey-body">
                <div class="appointment-info">
                    <h5><i class="bi bi-info-circle"></i> Información de su Turno</h5>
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

                <form method="POST" action="{{ route('surveys.store', $appointment->id) }}">
                    @csrf

                    <!-- Calificación del Servicio -->
                    <div class="rating-group">
                        <h5><i class="bi bi-star"></i> ¿Cómo califica la calidad del servicio recibido?</h5>
                        <div class="star-rating" data-rating="service_rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star" data-value="{{ $i }}">★</span>
                            @endfor
                        </div>
                        <input type="hidden" name="service_rating" id="service_rating" required>
                        @error('service_rating')
                            <div class="text-danger text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Calificación del Tiempo de Espera -->
                    <div class="rating-group">
                        <h5><i class="bi bi-clock"></i> ¿Cómo califica el tiempo de espera?</h5>
                        <div class="star-rating" data-rating="wait_time_rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star" data-value="{{ $i }}">★</span>
                            @endfor
                        </div>
                        <input type="hidden" name="wait_time_rating" id="wait_time_rating" required>
                        @error('wait_time_rating')
                            <div class="text-danger text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Calificación del Personal -->
                    <div class="rating-group">
                        <h5><i class="bi bi-people"></i> ¿Cómo califica la atención del personal?</h5>
                        <div class="star-rating" data-rating="staff_rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star" data-value="{{ $i }}">★</span>
                            @endfor
                        </div>
                        <input type="hidden" name="staff_rating" id="staff_rating" required>
                        @error('staff_rating')
                            <div class="text-danger text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Servicio Correcto -->
                    <div class="rating-group">
                        <h5><i class="bi bi-check-circle"></i> ¿El servicio que recibió fue el que necesitaba?</h5>
                        <div class="service-check" data-rating="correct_service">
                            <div class="service-option" data-value="1">
                                <i class="bi bi-check-lg"></i> Sí, era el correcto
                            </div>
                            <div class="service-option" data-value="0">
                                <i class="bi bi-x-lg"></i> No, no era el correcto
                            </div>
                        </div>
                        <input type="hidden" name="correct_service" id="correct_service" required>
                        @error('correct_service')
                            <div class="text-danger text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Experiencia General -->
                    <div class="rating-group">
                        <h5><i class="bi bi-heart"></i> En general, ¿cómo califica su experiencia? (1-10)</h5>
                        <div class="number-rating" data-rating="overall_experience">
                            @for($i = 1; $i <= 10; $i++)
                                <div class="number-btn" data-value="{{ $i }}">{{ $i }}</div>
                            @endfor
                        </div>
                        <input type="hidden" name="overall_experience" id="overall_experience" required>
                        @error('overall_experience')
                            <div class="text-danger text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Recomendación -->
                    <div class="rating-group">
                        <h5><i class="bi bi-share"></i> ¿Recomendaría nuestro banco a otras personas?</h5>
                        <div class="service-check" data-rating="would_recommend">
                            <div class="service-option" data-value="1">
                                <i class="bi bi-thumbs-up"></i> Sí, lo recomendaría
                            </div>
                            <div class="service-option" data-value="0">
                                <i class="bi bi-thumbs-down"></i> No lo recomendaría
                            </div>
                        </div>
                        <input type="hidden" name="would_recommend" id="would_recommend" required>
                        @error('would_recommend')
                            <div class="text-danger text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Comentarios -->
                    <div class="rating-group">
                        <h5><i class="bi bi-chat-text"></i> Comentarios adicionales (opcional)</h5>
                        <textarea name="comments" class="form-control" rows="4" placeholder="Comparta cualquier comentario adicional que nos pueda ayudar a mejorar..."></textarea>
                        @error('comments')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-send"></i> Enviar Encuesta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle star ratings
            document.querySelectorAll('.star-rating').forEach(function(container) {
                const rating = container.getAttribute('data-rating');
                const stars = container.querySelectorAll('.star');
                const input = document.getElementById(rating);

                stars.forEach(function(star, index) {
                    star.addEventListener('click', function() {
                        const value = parseInt(this.getAttribute('data-value'));
                        input.value = value;

                        // Update visual state
                        stars.forEach(function(s, i) {
                            if (i < value) {
                                s.classList.add('active');
                            } else {
                                s.classList.remove('active');
                            }
                        });
                    });

                    star.addEventListener('mouseenter', function() {
                        const value = parseInt(this.getAttribute('data-value'));
                        stars.forEach(function(s, i) {
                            if (i < value) {
                                s.style.color = '#ffc107';
                            } else {
                                s.style.color = '#ddd';
                            }
                        });
                    });
                });

                container.addEventListener('mouseleave', function() {
                    const currentValue = parseInt(input.value) || 0;
                    stars.forEach(function(s, i) {
                        if (i < currentValue) {
                            s.style.color = '#ffc107';
                        } else {
                            s.style.color = '#ddd';
                        }
                    });
                });
            });

            // Handle number ratings
            document.querySelectorAll('.number-rating').forEach(function(container) {
                const rating = container.getAttribute('data-rating');
                const buttons = container.querySelectorAll('.number-btn');
                const input = document.getElementById(rating);

                buttons.forEach(function(button) {
                    button.addEventListener('click', function() {
                        const value = this.getAttribute('data-value');
                        input.value = value;

                        // Update visual state
                        buttons.forEach(function(btn) {
                            btn.classList.remove('active');
                        });
                        this.classList.add('active');
                    });
                });
            });

            // Handle service check options
            document.querySelectorAll('.service-check').forEach(function(container) {
                const rating = container.getAttribute('data-rating');
                const options = container.querySelectorAll('.service-option');
                const input = document.getElementById(rating);

                options.forEach(function(option) {
                    option.addEventListener('click', function() {
                        const value = this.getAttribute('data-value');
                        input.value = value;

                        // Update visual state
                        options.forEach(function(opt) {
                            opt.classList.remove('active');
                        });
                        this.classList.add('active');
                    });
                });
            });
        });
    </script>
</body>
</html>
