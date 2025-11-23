@extends('layouts.admin')

@section('title', 'Encuesta Rápida')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-clipboard-pulse"></i> 
                        Encuesta Rápida - Turno {{ $appointment->turn_code }}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="bi bi-person"></i> Cliente</h6>
                            <p class="mb-2"><strong>{{ $appointment->customer->name }}</strong></p>
                            <p class="text-muted mb-0">{{ $appointment->customer->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-gear"></i> Servicio</h6>
                            <p class="mb-2"><strong>{{ $appointment->service->name }}</strong></p>
                            <p class="text-muted mb-0">{{ $appointment->branch->name }}</p>
                        </div>
                    </div>

                    <form id="quickSurveyForm">
                        @csrf
                        <div class="row">
                            <!-- Calidad del Servicio -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label"><strong>Calidad del Servicio (1-5)</strong></label>
                                <div class="rating-stars" data-rating="service_rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star" data-value="{{ $i }}">★</span>
                                    @endfor
                                </div>
                                <input type="hidden" name="service_rating" id="service_rating" required>
                            </div>

                            <!-- Tiempo de Espera -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label"><strong>Tiempo de Espera (1-5)</strong></label>
                                <div class="rating-stars" data-rating="wait_time_rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star" data-value="{{ $i }}">★</span>
                                    @endfor
                                </div>
                                <input type="hidden" name="wait_time_rating" id="wait_time_rating" required>
                            </div>

                            <!-- Atención del Personal -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label"><strong>Atención del Personal (1-5)</strong></label>
                                <div class="rating-stars" data-rating="staff_rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star" data-value="{{ $i }}">★</span>
                                    @endfor
                                </div>
                                <input type="hidden" name="staff_rating" id="staff_rating" required>
                            </div>

                            <!-- Servicio Correcto -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label"><strong>¿Servicio Correcto?</strong></label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="correct_service" id="correct_yes" value="1" required>
                                    <label class="btn btn-outline-success" for="correct_yes">
                                        <i class="bi bi-check-lg"></i> Sí
                                    </label>
                                    <input type="radio" class="btn-check" name="correct_service" id="correct_no" value="0" required>
                                    <label class="btn btn-outline-warning" for="correct_no">
                                        <i class="bi bi-x-lg"></i> No
                                    </label>
                                </div>
                            </div>

                            <!-- Experiencia General -->
                            <div class="col-12 mb-4">
                                <label class="form-label"><strong>Experiencia General (1-10)</strong></label>
                                <div class="rating-numbers" data-rating="overall_experience">
                                    @for($i = 1; $i <= 10; $i++)
                                        <span class="number-btn" data-value="{{ $i }}">{{ $i }}</span>
                                    @endfor
                                </div>
                                <input type="hidden" name="overall_experience" id="overall_experience" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="window.close()">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Guardar Encuesta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating-stars {
    display: flex;
    gap: 0.5rem;
    margin: 0.5rem 0;
}

.star {
    font-size: 1.5rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.star:hover,
.star.active {
    color: #ffc107;
}

.rating-numbers {
    display: flex;
    gap: 0.5rem;
    margin: 0.5rem 0;
    flex-wrap: wrap;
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
    background: #0d6efd;
    color: white;
    border-color: #0d6efd;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle star ratings
    document.querySelectorAll('.rating-stars').forEach(function(container) {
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
        });
    });

    // Handle number ratings
    document.querySelectorAll('.rating-numbers').forEach(function(container) {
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

    // Handle form submission
    document.getElementById('quickSurveyForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('{{ route("surveys.quick.store", $appointment->id) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Encuesta guardada correctamente');
                window.close();
            } else {
                alert('Error: ' + (data.error || 'No se pudo guardar la encuesta'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al guardar la encuesta');
        });
    });
});
</script>
@endsection
