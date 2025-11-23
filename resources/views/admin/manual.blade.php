@extends('layouts.app')

@section('title', 'Manual de Usuario - Sistema de Turnos')

@push('styles')
<style>
    .manual-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
        background: var(--gradient-bg);
        min-height: 100vh;
    }

       <!-- Survey System -->
    <div class="manual-section">
        <div class="section-header">
            <i class="fas fa-clipboard-check"></i> Sistema de Encuestas de Satisfacción
        </div>
        <div class="section-content">
            <p class="section-description">
                El sistema de encuestas permite recopilar feedback valioso de los clientes para 
                mejorar continuamente la calidad del servicio bancario.
            </p>

            <div class="process-steps">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Acceso a Encuesta Rápida</h4>
                        <p>Durante la atención al cliente, encontrará el botón azul <strong>"Encuesta Rápida"</strong> 
                        en el panel de cola para completar una evaluación inmediata.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Evaluación de Servicios</h4>
                        <p>Califique con estrellas (1-5): <strong>Calidad del servicio</strong>, 
                        <strong>Tiempo de espera</strong> y <strong>Atención del personal</strong>.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Validación de Servicio Correcto</h4>
                        <p>Confirme si el cliente recibió el servicio que realmente necesitaba 
                        según su solicitud original.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Experiencia General</h4>
                        <p>Evalúe la experiencia completa del cliente en una escala de 1-10 puntos 
                        considerando todos los aspectos del servicio.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h4>Dashboard de Analíticas</h4>
                        <p>Acceda al <strong>Dashboard de Analíticas</strong> desde el panel de funcionarios 
                        para revisar métricas, tendencias y comentarios de clientes.</p>
                    </div>
                </div>
            </div>

            <div class="important-note">
                <h4><i class="fas fa-star"></i> Beneficios del Sistema</h4>
                <div class="tips-grid">
                    <div class="tip-item">
                        <div><i class="fas fa-chart-line icon"></i><strong>Mejora Continua:</strong></div>
                        <p>Los datos ayudan a identificar áreas específicas que requieren atención.</p>
                    </div>
                    <div class="tip-item">
                        <div><i class="fas fa-heart icon"></i><strong>Satisfacción:</strong></div>
                        <p>Mide el nivel real de satisfacción de nuestros clientes.</p>
                    </div>
                    <div class="tip-item">
                        <div><i class="fas fa-brain icon"></i><strong>Decisiones:</strong></div>
                        <p>Proporciona datos concretos para tomar mejores decisiones gerenciales.</p>
                    </div>
                    <div class="tip-item">
                        <div><i class="fas fa-trophy icon"></i><strong>Reconocimiento:</strong></div>
                        <p>Identifica servicios y personal con mejor desempeño.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tips and Best Practices -->
    <div class="manual-section">
        <div class="section-header">
            <i class="fas fa-lightbulb"></i> Consejos y Mejores Prácticas</div>nual-header {
        background: linear-gradient(135deg, #0052A3 0%, #0066CC 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 82, 163, 0.3);
    }

    .manual-section {
        background: white;
        margin-bottom: 2rem;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .section-header {
        background: var(--primary-color);
        color: white;
        padding: 1rem;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .section-content {
        padding: 2rem;
    }

    .step-list {
        list-style: none;
        padding: 0;
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid var(--primary-color);
    }

    .step-number {
        background: var(--primary-color);
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .step-content h4 {
        margin: 0 0 0.5rem 0;
        color: var(--primary-color);
    }

    .step-content p {
        margin: 0;
        color: #666;
    }

    .keyboard-shortcuts {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .shortcut-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 6px;
        border: 1px solid #e9ecef;
    }

    .shortcut-key {
        background: #333;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-family: monospace;
        font-weight: bold;
    }

    .tips-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .tip-item {
        padding: 1rem;
        background: #e8f4fd;
        border-radius: 8px;
        border-left: 4px solid #0052A3;
    }

    .tip-item .icon {
        color: var(--primary-color);
        margin-right: 0.5rem;
    }

    .back-links {
        text-align: center;
        margin: 2rem 0;
    }

    .back-links a {
        display: inline-block;
        margin: 0 1rem;
        padding: 1rem 2rem;
        background: var(--primary-color);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .back-links a:hover {
        background: #004494;
        transform: translateY(-2px);
    }
</style>
@endpush

@section('content')
<div class="manual-container">
    <!-- Header -->
    <div class="manual-header">
        <h1><i class="fas fa-book"></i> Manual de Usuario</h1>
        <p>Guía completa para funcionarios del Sistema de Turnos - Banco General</p>
    </div>

    <!-- Getting Started -->
    <div class="manual-section">
        <div class="section-header">
            <i class="fas fa-play"></i> Primeros Pasos
        </div>
        <div class="section-content">
            <ol class="step-list">
                <li class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Acceder al Panel de Funcionarios</h4>
                        <p>Desde la navegación principal, haga clic en "Funcionarios" para acceder al panel principal donde puede ver todas las opciones disponibles.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Seleccionar Sucursal</h4>
                        <p>En el panel de funcionarios, seleccione la sucursal donde trabajará hoy. Esto configurará automáticamente su cola de turnos.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Iniciar Gestión de Cola</h4>
                        <p>Haga clic en "Ir a Cola de Turnos" para acceder al panel de gestión en tiempo real donde atenderá a los clientes.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>

    <!-- Queue Management -->
    <div class="manual-section">
        <div class="section-header">
            <i class="fas fa-users-cog"></i> Gestión de Cola de Turnos
        </div>
        <div class="section-content">
            <ol class="step-list">
                <li class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Iniciar Jornada</h4>
                        <p>Haga clic en "Iniciar Atención" para comenzar a recibir turnos. Esto activará todos los controles de gestión.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Llamar Siguiente Turno</h4>
                        <p>Use "Llamar Siguiente" para llamar automáticamente al próximo cliente en la cola, o haga clic en "Llamar" junto a un turno específico.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Marcar como Completado</h4>
                        <p>Una vez terminada la atención, marque el turno como "Completado" para que el cliente pueda retirarse y se llame al siguiente.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Pausar/Finalizar</h4>
                        <p>Use "Pausar" para descansos temporales y "Finalizar Jornada" al terminar el día de trabajo.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>

    <!-- Keyboard Shortcuts -->
    <div class="manual-section">
        <div class="section-header">
            <i class="fas fa-keyboard"></i> Atajos de Teclado
        </div>
        <div class="section-content">
            <p>Para mayor eficiencia, puede usar estos atajos de teclado en el panel de gestión de cola:</p>
            <div class="keyboard-shortcuts">
                <div class="shortcut-item">
                    <span>Llamar siguiente turno</span>
                    <span class="shortcut-key">N</span>
                </div>
                <div class="shortcut-item">
                    <span>Completar turno actual</span>
                    <span class="shortcut-key">C</span>
                </div>
                <div class="shortcut-item">
                    <span>Saltar turno actual</span>
                    <span class="shortcut-key">S</span>
                </div>
                <div class="shortcut-item">
                    <span>Actualizar cola</span>
                    <span class="shortcut-key">R</span>
                </div>
                <div class="shortcut-item">
                    <span>Pausar atención</span>
                    <span class="shortcut-key">P</span>
                </div>
                <div class="shortcut-item">
                    <span>Ver ayuda</span>
                    <span class="shortcut-key">?</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Display Screen -->
    <div class="manual-section">
        <div class="section-header">
            <i class="fas fa-tv"></i> Pantalla de Visualización
        </div>
        <div class="section-content">
            <ol class="step-list">
                <li class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Abrir Pantalla</h4>
                        <p>Desde el panel de funcionarios, haga clic en "Abrir Pantalla" para mostrar los turnos en una ventana nueva.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Seleccionar Sucursal</h4>
                        <p>En la pantalla de visualización, seleccione la sucursal correspondiente para mostrar sus turnos.</p>
                    </div>
                </li>
                <li class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Pantalla Completa</h4>
                        <p>Presione F11 para poner la pantalla en modo pantalla completa, ideal para mostrar en una TV en la sucursal.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>

    <!-- Tips and Best Practices -->
    <div class="manual-section">
        <div class="section-header">
            <i class="fas fa-lightbulb"></i> Consejos y Mejores Prácticas
        </div>
        <div class="section-content">
            <div class="tips-grid">
                <div class="tip-item">
                    <div><i class="fas fa-clock icon"></i><strong>Puntualidad:</strong></div>
                    <p>Atienda a los clientes en el orden de llegada y respete los horarios programados.</p>
                </div>
                <div class="tip-item">
                    <div><i class="fas fa-sync-alt icon"></i><strong>Actualización:</strong></div>
                    <p>La cola se actualiza automáticamente cada 30 segundos, pero puede usar "R" para actualizar manualmente.</p>
                </div>
                <div class="tip-item">
                    <div><i class="fas fa-volume-up icon"></i><strong>Notificaciones:</strong></div>
                    <p>El sistema emite sonidos al llamar turnos y completar acciones para mantenerlo informado.</p>
                </div>
                <div class="tip-item">
                    <div><i class="fas fa-edit icon"></i><strong>Edición:</strong></div>
                    <p>Puede editar la hora de las citas pendientes haciendo clic en el ícono de edición.</p>
                </div>
                <div class="tip-item">
                    <div><i class="fas fa-pause icon"></i><strong>Pausas:</strong></div>
                    <p>Use la función pausar durante descansos para evitar llamar turnos automáticamente.</p>
                </div>
                <div class="tip-item">
                    <div><i class="fas fa-chart-bar icon"></i><strong>Estadísticas:</strong></div>
                    <p>Consulte las estadísticas del día para conocer el rendimiento y flujo de clientes.</p>
                </div>
                <div class="tip-item">
                    <div><i class="fas fa-clipboard-check icon"></i><strong>Encuestas:</strong></div>
                    <p>Complete encuestas después de cada servicio para contribuir a la mejora continua de la calidad.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Links -->
    <div class="back-links">
        <a href="{{ route('admin.staff') }}">
            <i class="fas fa-user-tie"></i> Panel de Funcionarios
        </a>
        <a href="{{ route('admin.queue') }}">
            <i class="fas fa-users-cog"></i> Gestión de Cola
        </a>
        <a href="{{ route('admin.dashboard') }}">
            <i class="fas fa-cog"></i> Administración
        </a>
    </div>
</div>
@endsection
