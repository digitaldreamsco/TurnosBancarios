@extends('layouts.admin')

@section('title', 'Analytics Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header with Filters -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-graph-up"></i> Dashboard de Analíticas</h2>
        <div class="d-flex gap-3">
            <form method="GET" action="{{ route('admin.analytics') }}" class="d-flex gap-2">
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">Todas las Sucursales</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ $branch_id == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ $date_from }}" class="form-control form-control-sm">
                <input type="date" name="date_to" value="{{ $date_to }}" class="form-control form-control-sm">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-funnel"></i> Filtrar
                </button>
            </form>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Encuestas</h6>
                            <h2 class="mb-0">{{ $totalSurveys }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-clipboard-data fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Experiencia Promedio</h6>
                            <h2 class="mb-0">{{ $averageRatings['overall'] }}/10</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-heart-fill fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Servicios Correctos</h6>
                            <h2 class="mb-0">{{ round(($serviceCorrectness['correct'] / max($totalSurveys, 1)) * 100, 1) }}%</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle-fill fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Recomendarían</h6>
                            <h2 class="mb-0">{{ round(($recommendationRate['would_recommend'] / max($totalSurveys, 1)) * 100, 1) }}%</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-thumbs-up-fill fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Average Ratings Chart -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5><i class="bi bi-bar-chart"></i> Calificaciones Promedio</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="ratingsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Satisfaction Distribution -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5><i class="bi bi-pie-chart"></i> Distribución de Satisfacción</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="satisfactionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Service Performance -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-gear"></i> Rendimiento por Servicio</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Servicio</th>
                                    <th>Encuestas</th>
                                    <th>Calidad</th>
                                    <th>Tiempo</th>
                                    <th>Personal</th>
                                    <th>Promedio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($serviceRatings as $service)
                                <tr>
                                    <td><strong>{{ $service->name }}</strong></td>
                                    <td><span class="badge bg-secondary">{{ $service->total_surveys }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2">{{ round($service->service_avg, 1) }}</span>
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-primary" 
                                                     style="width: {{ ($service->service_avg / 5) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2">{{ round($service->wait_avg, 1) }}</span>
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-info" 
                                                     style="width: {{ ($service->wait_avg / 5) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2">{{ round($service->staff_avg, 1) }}</span>
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-success" 
                                                     style="width: {{ ($service->staff_avg / 5) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ round(($service->service_avg + $service->wait_avg + $service->staff_avg) / 3, 1) >= 4 ? 'bg-success' : (round(($service->service_avg + $service->wait_avg + $service->staff_avg) / 3, 1) >= 3 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ round(($service->service_avg + $service->wait_avg + $service->staff_avg) / 3, 1) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No hay datos de servicios disponibles</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Branch Performance -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5><i class="bi bi-building"></i> Rendimiento por Sucursal</h5>
                </div>
                <div class="card-body">
                    @forelse($branchRatings as $branch)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>{{ $branch->name }}</strong>
                            <span class="badge bg-primary">{{ $branch->total_surveys }} encuestas</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-2">{{ round($branch->avg_rating, 1) }}/10</span>
                            <div class="progress flex-grow-1">
                                <div class="progress-bar {{ $branch->avg_rating >= 8 ? 'bg-success' : ($branch->avg_rating >= 6 ? 'bg-warning' : 'bg-danger') }}" 
                                     style="width: {{ ($branch->avg_rating / 10) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">No hay datos de sucursales disponibles</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Trends -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-graph-up-arrow"></i> Tendencias Diarias</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="dailyTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Comments -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-chat-text"></i> Comentarios Recientes</h5>
                </div>
                <div class="card-body">
                    @forelse($recentComments as $comment)
                    <div class="border-start border-primary border-3 ps-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-1">"{{ $comment->comments }}"</p>
                                <small class="text-muted">
                                    <strong>{{ $comment->customer->name }}</strong> - 
                                    {{ $comment->service->name }} - 
                                    {{ $comment->branch->name }} - 
                                    {{ $comment->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <span class="badge {{ $comment->overall_experience >= 8 ? 'bg-success' : ($comment->overall_experience >= 6 ? 'bg-warning' : 'bg-danger') }}">
                                {{ $comment->overall_experience }}/10
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">No hay comentarios disponibles</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Average Ratings Chart
const ratingsCtx = document.getElementById('ratingsChart').getContext('2d');
new Chart(ratingsCtx, {
    type: 'radar',
    data: {
        labels: ['Servicio', 'Tiempo de Espera', 'Personal', 'Experiencia General'],
        datasets: [{
            label: 'Calificación Promedio',
            data: [
                {{ $averageRatings['service'] }}, 
                {{ $averageRatings['wait_time'] }}, 
                {{ $averageRatings['staff'] }}, 
                {{ $averageRatings['overall'] / 2 }}
            ],
            backgroundColor: 'rgba(30, 60, 114, 0.2)',
            borderColor: 'rgba(30, 60, 114, 1)',
            pointBackgroundColor: 'rgba(30, 60, 114, 1)',
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: 'rgba(30, 60, 114, 1)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 0
        },
        scales: {
            r: {
                beginAtZero: true,
                max: 5
            }
        }
    }
});

// Satisfaction Distribution Chart
const satisfactionCtx = document.getElementById('satisfactionChart').getContext('2d');
const satisfactionData = @json($satisfactionLevels);
new Chart(satisfactionCtx, {
    type: 'doughnut',
    data: {
        labels: satisfactionData.map(item => item.level),
        datasets: [{
            data: satisfactionData.map(item => item.count),
            backgroundColor: [
                '#1e3c72', // Excelente - Azul oscuro
                '#2a5298', // Bueno - Azul medio
                '#4472C4', // Regular - Azul claro
                '#6495ED'  // Malo - Azul muy claro
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 0
        },
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Daily Trends Chart
const dailyTrendsCtx = document.getElementById('dailyTrendsChart').getContext('2d');
const dailyData = @json($dailyTrends);
new Chart(dailyTrendsCtx, {
    type: 'line',
    data: {
        labels: dailyData.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('es-ES', { month: 'short', day: 'numeric' });
        }),
        datasets: [
            {
                label: 'Número de Encuestas',
                data: dailyData.map(item => item.surveys_count),
                borderColor: 'rgba(30, 60, 114, 1)',
                backgroundColor: 'rgba(30, 60, 114, 0.2)',
                yAxisID: 'y'
            },
            {
                label: 'Calificación Promedio',
                data: dailyData.map(item => item.avg_rating),
                borderColor: 'rgba(42, 82, 152, 1)',
                backgroundColor: 'rgba(42, 82, 152, 0.2)',
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 0
        },
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            x: {
                display: true,
                title: {
                    display: true,
                    text: 'Fecha'
                }
            },
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Número de Encuestas'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Calificación Promedio'
                },
                grid: {
                    drawOnChartArea: false,
                },
                min: 0,
                max: 10
            }
        }
    }
});
</script>
@endsection
