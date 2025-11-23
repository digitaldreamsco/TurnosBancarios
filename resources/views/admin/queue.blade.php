@extends('layouts.app')

@section('title', 'Gestión de Cola de Turnos - Sistema de Turnos')

@push('styles')
<style>
    .queue-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
        background: var(--gradient-bg);
        min-height: 100vh;
    }

    .queue-header {
        background: var(--primary-color);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 82, 163, 0.3);
    }

    .queue-controls {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .control-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .current-turn {
        background: linear-gradient(135deg, #0052A3 0%, #0066CC 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        text-align: center;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0, 82, 163, 0.3);
    }

    .turn-number {
        font-size: 4rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .turn-info {
        font-size: 1.2rem;
        opacity: 0.9;
    }

    .queue-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
    }

    .queue-list {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .queue-item {
        padding: 1.5rem;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .queue-item:hover {
        background: #f8f9fa;
    }

    .queue-item.current {
        background: linear-gradient(135deg, #E31E24 0%, #FF4444 100%);
        color: white;
        border: none;
    }

    .queue-item.next {
        background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
        color: #333;
        border: none;
    }

    .turn-code {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary-color);
    }

    .queue-item.current .turn-code,
    .queue-item.next .turn-code {
        color: inherit;
    }

    .customer-info {
        flex: 1;
        margin-left: 1rem;
    }

    .customer-name {
        font-weight: bold;
        margin-bottom: 0.25rem;
    }

    .customer-service {
        color: #666;
        font-size: 0.9rem;
    }

    .queue-item.current .customer-service,
    .queue-item.next .customer-service {
        color: rgba(255, 255, 255, 0.8);
    }

    .queue-item.next .customer-service {
        color: rgba(0, 0, 0, 0.6);
    }

    .turn-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-call {
        background: #28A745;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .btn-call:hover {
        background: #218838;
        transform: translateY(-1px);
    }

    .btn-complete {
        background: #0052A3;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .btn-complete:hover {
        background: #004494;
        transform: translateY(-1px);
    }

    .btn-skip {
        background: #FFC107;
        color: #333;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .btn-skip:hover {
        background: #E0A800;
        transform: translateY(-1px);
    }

    .stats-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .branch-selector {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .refresh-btn {
        background: #17A2B8;
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .refresh-btn:hover {
        background: #138496;
        transform: translateY(-1px);
    }

    .empty-queue {
        text-align: center;
        padding: 3rem;
        color: #666;
    }

    .empty-queue i {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #ddd;
    }

    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        color: white;
        font-weight: bold;
        z-index: 9999;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    }

    .notification.show {
        transform: translateX(0);
    }

    .notification.success {
        background: #28A745;
    }

    .notification.info {
        background: #17A2B8;
    }

    .notification.warning {
        background: #FFC107;
        color: #333;
    }

    @media (max-width: 768px) {
        .queue-grid {
            grid-template-columns: 1fr;
        }
        
        .queue-controls {
            grid-template-columns: 1fr;
        }
        
        .turn-number {
            font-size: 3rem;
        }
    }
</style>
@endpush

@section('content')
<div class="queue-container">
    <!-- Back Link -->
    <a href="{{ route('admin.staff') }}" style="display: inline-block; margin-bottom: 1rem; color: var(--primary-color); text-decoration: none; font-weight: bold;">
        <i class="fas fa-arrow-left"></i> Volver al Panel de Funcionarios
    </a>

    <!-- Header -->
    <div class="queue-header">
        <h1><i class="fas fa-users-cog"></i> Gestión de Cola de Turnos</h1>
        <p>Panel de control para funcionarios - <span id="current-time"></span></p>
    </div>

    <!-- Branch Selector -->
    <div class="branch-selector">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <label for="branch-select" style="font-weight: bold; margin-bottom: 0.5rem; display: block;">
                    <i class="fas fa-building"></i> Sucursal Activa:
                </label>
                <select id="branch-select" class="form-control" style="width: 300px;">
                    <option value="">Seleccionar sucursal...</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <button class="btn btn-info" onclick="showKeyboardHelp()" title="Ver atajos de teclado">
                    <i class="fas fa-keyboard"></i> Ayuda (Atajos)
                </button>
                <button class="refresh-btn" onclick="refreshQueue()">
                    <i class="fas fa-sync-alt"></i> Actualizar Cola
                </button>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="queue-controls">
        <div class="control-card">
            <h4><i class="fas fa-play"></i> Iniciar Jornada</h4>
            <button class="btn btn-success" onclick="startDay()" id="start-day-btn">
                <i class="fas fa-power-off"></i> Iniciar Atención
            </button>
        </div>
        
        <div class="control-card">
            <h4><i class="fas fa-forward"></i> Siguiente Turno</h4>
            <button class="btn btn-primary" onclick="callNext()" id="call-next-btn" disabled>
                <i class="fas fa-phone"></i> Llamar Siguiente
            </button>
        </div>
        
        <div class="control-card">
            <h4><i class="fas fa-pause"></i> Pausar Atención</h4>
            <button class="btn btn-warning" onclick="pauseService()" id="pause-btn" disabled>
                <i class="fas fa-pause"></i> Pausar
            </button>
        </div>
        
        <div class="control-card">
            <h4><i class="fas fa-stop"></i> Finalizar Jornada</h4>
            <button class="btn btn-danger" onclick="endDay()" id="end-day-btn" disabled>
                <i class="fas fa-stop"></i> Finalizar
            </button>
        </div>
    </div>

    <!-- Current Turn Display -->
    <div class="current-turn" id="current-turn-display" style="display: none;">
        <div class="turn-number" id="current-turn-number">-</div>
        <div class="turn-info" id="current-turn-info">No hay turno activo</div>
        <div style="margin-top: 1rem;">
            <button class="btn btn-success btn-lg" onclick="completeCurrent()" id="complete-current-btn">
                <i class="fas fa-check"></i> Marcar como Completado
            </button>
            <button class="btn btn-info btn-lg" onclick="quickSurvey()" id="quick-survey-btn" style="margin-left: 1rem;">
                <i class="fas fa-clipboard-check"></i> Encuesta Rápida
            </button>
            <button class="btn btn-warning btn-lg" onclick="skipCurrent()" style="margin-left: 1rem;">
                <i class="fas fa-forward"></i> Saltar Turno
            </button>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="queue-grid">
        <!-- Queue List -->
        <div class="queue-list">
            <div style="background: var(--primary-color); color: white; padding: 1rem; font-weight: bold;">
                <i class="fas fa-list"></i> Cola de Turnos - <span id="queue-date"></span>
            </div>
            <div id="queue-container">
                <div class="empty-queue">
                    <i class="fas fa-clock"></i>
                    <h4>Seleccione una sucursal para comenzar</h4>
                    <p>Elija la sucursal en la que trabajará hoy</p>
                </div>
            </div>
        </div>

        <!-- Statistics Sidebar -->
        <div class="stats-sidebar">
            <div class="stat-card">
                <div class="stat-number" id="total-today">0</div>
                <div class="stat-label">Turnos Hoy</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number" id="completed-today">0</div>
                <div class="stat-label">Completados</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number" id="pending-today">0</div>
                <div class="stat-label">Pendientes</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number" id="average-time">0</div>
                <div class="stat-label">Tiempo Promedio (min)</div>
            </div>

            <div class="stat-card">
                <div class="stat-number" id="current-position">-</div>
                <div class="stat-label">Posición Actual</div>
            </div>

            <!-- Service Breakdown -->
            <div class="stat-card">
                <h4 style="margin-bottom: 1rem; color: var(--primary-color);">
                    <i class="fas fa-chart-pie"></i> Por Servicio
                </h4>
                <div id="services-breakdown">
                    <p style="color: #666;">Seleccione una sucursal</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification Container -->
<div id="notification-container"></div>
@endsection

@push('scripts')
<script>
let currentBranch = null;
let currentTurn = null;
let queueData = [];
let isServiceActive = false;
let refreshInterval = null;

document.addEventListener('DOMContentLoaded', function() {
    initializeQueue();
    updateCurrentTime();
    setInterval(updateCurrentTime, 1000);
    
    // Check if branch was pre-selected from staff panel
    const preSelectedBranch = sessionStorage.getItem('selectedBranch');
    if (preSelectedBranch) {
        document.getElementById('branch-select').value = preSelectedBranch;
        selectBranch(preSelectedBranch);
        sessionStorage.removeItem('selectedBranch'); // Clear after use
    }
});

function initializeQueue() {
    // Update date display
    const today = new Date();
    document.getElementById('queue-date').textContent = today.toLocaleDateString('es-ES', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    // Branch selector handler
    document.getElementById('branch-select').addEventListener('change', function() {
        const branchId = this.value;
        if (branchId) {
            selectBranch(branchId);
        } else {
            clearQueue();
        }
    });
}

function updateCurrentTime() {
    const now = new Date();
    document.getElementById('current-time').textContent = now.toLocaleTimeString('es-ES');
}

function selectBranch(branchId) {
    currentBranch = branchId;
    document.getElementById('start-day-btn').disabled = false;
    loadQueue();
    
    // Show notification
    showNotification('Sucursal seleccionada', 'info');
}

function loadQueue() {
    if (!currentBranch) return;

    fetch(`/appointments/branch/${currentBranch}/today`)
        .then(response => response.json())
        .then(data => {
            queueData = data || {};
            updateQueueDisplay();
            updateStats();
        })
        .catch(error => {
            console.error('Error loading queue:', error);
            showNotification('Error al cargar la cola', 'warning');
        });
}

function updateQueueDisplay() {
    const container = document.getElementById('queue-container');
    
    // Convert grouped data to flat array
    let allAppointments = [];
    Object.keys(queueData).forEach(serviceCode => {
        if (queueData[serviceCode] && Array.isArray(queueData[serviceCode])) {
            allAppointments = allAppointments.concat(queueData[serviceCode]);
        }
    });

    // Sort by appointment time
    allAppointments.sort((a, b) => {
        return new Date(`2000-01-01 ${a.appointment_time}`) - new Date(`2000-01-01 ${b.appointment_time}`);
    });

    if (allAppointments.length === 0) {
        container.innerHTML = `
            <div class="empty-queue">
                <i class="fas fa-coffee"></i>
                <h4>No hay turnos programados</h4>
                <p>No hay citas para hoy en esta sucursal</p>
            </div>
        `;
        return;
    }

    let html = '';
    allAppointments.forEach((appointment, index) => {
        const isCurrent = currentTurn && currentTurn.id === appointment.id;
        const isNext = !currentTurn && index === 0;
        
        let itemClass = 'queue-item';
        if (isCurrent) itemClass += ' current';
        else if (isNext) itemClass += ' next';

        html += `
            <div class="${itemClass}" data-appointment-id="${appointment.id}">
                <div class="turn-code">${appointment.turn_code}</div>
                <div class="customer-info">
                    <div class="customer-name">${appointment.customer.nombre}</div>
                    <div class="customer-service">
                        <i class="fas fa-concierge-bell"></i> ${appointment.service.name}
                        <br>
                        <i class="fas fa-clock"></i> ${formatTime(appointment.appointment_time)}
                    </div>
                </div>
                <div class="turn-actions">
                    ${!isCurrent ? `
                        <button class="btn-call" onclick="callTurn(${appointment.id})" title="Llamar este turno">
                            <i class="fas fa-phone"></i> Llamar
                        </button>
                    ` : `
                        <button class="btn-complete" onclick="completeTurn(${appointment.id})" title="Marcar como completado">
                            <i class="fas fa-check"></i> Completar
                        </button>
                        <button class="btn btn-sm btn-info" onclick="openQuickSurvey(${appointment.id})" title="Encuesta rápida" style="margin: 0 0.5rem;">
                            <i class="fas fa-clipboard-check"></i>
                        </button>
                        <button class="btn-skip" onclick="skipTurn(${appointment.id})" title="Saltar este turno">
                            <i class="fas fa-forward"></i> Saltar
                        </button>
                    `}
                    ${appointment.status === 'pending' ? `
                        <button class="btn btn-sm btn-outline-secondary" onclick="editAppointment(${appointment.id})" title="Editar cita">
                            <i class="fas fa-edit"></i>
                        </button>
                    ` : ''}
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function updateStats() {
    if (!queueData || Object.keys(queueData).length === 0) return;

    // Convert to flat array for calculations
    let allAppointments = [];
    Object.keys(queueData).forEach(serviceCode => {
        if (queueData[serviceCode] && Array.isArray(queueData[serviceCode])) {
            allAppointments = allAppointments.concat(queueData[serviceCode]);
        }
    });

    const totalToday = allAppointments.length;
    const completedToday = allAppointments.filter(apt => apt.status === 'completed').length;
    const pendingToday = allAppointments.filter(apt => apt.status === 'pending').length;

    document.getElementById('total-today').textContent = totalToday;
    document.getElementById('completed-today').textContent = completedToday;
    document.getElementById('pending-today').textContent = pendingToday;

    // Update services breakdown
    const servicesBreakdown = {};
    Object.keys(queueData).forEach(serviceCode => {
        if (queueData[serviceCode] && Array.isArray(queueData[serviceCode])) {
            const serviceName = queueData[serviceCode][0]?.service?.name || serviceCode;
            servicesBreakdown[serviceName] = queueData[serviceCode].length;
        }
    });

    let breakdownHtml = '';
    Object.keys(servicesBreakdown).forEach(service => {
        breakdownHtml += `
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <span style="font-size: 0.9rem;">${service}</span>
                <strong>${servicesBreakdown[service]}</strong>
            </div>
        `;
    });

    document.getElementById('services-breakdown').innerHTML = breakdownHtml || '<p style="color: #666;">No hay datos</p>';
}

function startDay() {
    if (!currentBranch) {
        showNotification('Seleccione una sucursal primero', 'warning');
        return;
    }

    isServiceActive = true;
    document.getElementById('start-day-btn').disabled = true;
    document.getElementById('call-next-btn').disabled = false;
    document.getElementById('pause-btn').disabled = false;
    document.getElementById('end-day-btn').disabled = false;

    // Start auto-refresh
    refreshInterval = setInterval(loadQueue, 30000); // Refresh every 30 seconds

    showNotification('Jornada iniciada - ¡Listo para atender!', 'success');
}

function callNext() {
    if (!isServiceActive || !currentBranch) return;

    // Find next available appointment
    let allAppointments = [];
    Object.keys(queueData).forEach(serviceCode => {
        if (queueData[serviceCode] && Array.isArray(queueData[serviceCode])) {
            allAppointments = allAppointments.concat(queueData[serviceCode]);
        }
    });

    const pendingAppointments = allAppointments.filter(apt => apt.status === 'pending');
    if (pendingAppointments.length === 0) {
        showNotification('No hay más turnos pendientes', 'info');
        return;
    }

    // Sort by time and get first
    pendingAppointments.sort((a, b) => {
        return new Date(`2000-01-01 ${a.appointment_time}`) - new Date(`2000-01-01 ${b.appointment_time}`);
    });

    const nextAppointment = pendingAppointments[0];
    callTurn(nextAppointment.id);
}

function callTurn(appointmentId) {
    const appointment = findAppointmentById(appointmentId);
    if (!appointment) return;

    // Update appointment status to confirmed
    updateAppointmentStatus(appointmentId, 'confirmed')
        .then(() => {
            currentTurn = appointment;
            updateCurrentTurnDisplay();
            showNotification(`Turno ${appointment.turn_code} llamado`, 'info');
            loadQueue(); // Refresh queue
        });
}

function completeTurn(appointmentId) {
    updateAppointmentStatus(appointmentId, 'completed')
        .then(() => {
            currentTurn = null;
            updateCurrentTurnDisplay();
            showNotification('Turno completado exitosamente', 'success');
            loadQueue(); // Refresh queue
        });
}

function completeCurrent() {
    if (currentTurn) {
        completeTurn(currentTurn.id);
    }
}

function skipTurn(appointmentId) {
    // For now, we'll just move to next without changing status
    currentTurn = null;
    updateCurrentTurnDisplay();
    showNotification('Turno saltado', 'warning');
    loadQueue();
}

function skipCurrent() {
    if (currentTurn) {
        skipTurn(currentTurn.id);
    }
}

function updateAppointmentStatus(appointmentId, status) {
    return fetch(`/api/v1/admin/appointments/${appointmentId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .catch(error => {
        console.error('Error updating appointment:', error);
        showNotification('Error al actualizar el turno', 'warning');
    });
}

function updateCurrentTurnDisplay() {
    const display = document.getElementById('current-turn-display');
    const numberEl = document.getElementById('current-turn-number');
    const infoEl = document.getElementById('current-turn-info');

    if (currentTurn) {
        display.style.display = 'block';
        numberEl.textContent = currentTurn.turn_code;
        infoEl.innerHTML = `
            ${currentTurn.customer.nombre} - ${currentTurn.service.name}
            <br>
            <small><i class="fas fa-clock"></i> ${formatTime(currentTurn.appointment_time)}</small>
        `;
    } else {
        display.style.display = 'none';
        numberEl.textContent = '-';
        infoEl.textContent = 'No hay turno activo';
    }
}

function pauseService() {
    isServiceActive = false;
    document.getElementById('call-next-btn').disabled = true;
    document.getElementById('pause-btn').disabled = true;
    document.getElementById('start-day-btn').disabled = false;
    
    if (refreshInterval) {
        clearInterval(refreshInterval);
        refreshInterval = null;
    }

    showNotification('Atención pausada', 'warning');
}

function endDay() {
    isServiceActive = false;
    currentTurn = null;
    currentBranch = null;
    
    // Reset UI
    document.getElementById('branch-select').value = '';
    document.getElementById('start-day-btn').disabled = true;
    document.getElementById('call-next-btn').disabled = true;
    document.getElementById('pause-btn').disabled = true;
    document.getElementById('end-day-btn').disabled = true;
    
    updateCurrentTurnDisplay();
    clearQueue();
    
    if (refreshInterval) {
        clearInterval(refreshInterval);
        refreshInterval = null;
    }

    showNotification('Jornada finalizada', 'info');
}

function refreshQueue() {
    if (currentBranch) {
        loadQueue();
        showNotification('Cola actualizada', 'info');
    }
}

function clearQueue() {
    document.getElementById('queue-container').innerHTML = `
        <div class="empty-queue">
            <i class="fas fa-clock"></i>
            <h4>Seleccione una sucursal para comenzar</h4>
            <p>Elija la sucursal en la que trabajará hoy</p>
        </div>
    `;
    
    // Reset stats
    document.getElementById('total-today').textContent = '0';
    document.getElementById('completed-today').textContent = '0';
    document.getElementById('pending-today').textContent = '0';
    document.getElementById('services-breakdown').innerHTML = '<p style="color: #666;">Seleccione una sucursal</p>';
}

function findAppointmentById(id) {
    let allAppointments = [];
    Object.keys(queueData).forEach(serviceCode => {
        if (queueData[serviceCode] && Array.isArray(queueData[serviceCode])) {
            allAppointments = allAppointments.concat(queueData[serviceCode]);
        }
    });
    
    return allAppointments.find(apt => apt.id === id);
}

function formatTime(timeString) {
    return new Date(`2000-01-01 ${timeString}`).toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit'
    });
}

function showNotification(message, type = 'info') {
    const container = document.getElementById('notification-container');
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
        ${message}
    `;
    
    container.appendChild(notification);
    
    // Show notification
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Play notification sound
    if (type === 'success') {
        playNotificationSound('success');
    } else if (type === 'warning') {
        playNotificationSound('warning');
    } else {
        playNotificationSound('info');
    }
    
    // Hide and remove notification
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => container.removeChild(notification), 300);
    }, 3000);
}

function playNotificationSound(type) {
    // Create simple notification sounds using Web Audio API
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    // Different frequencies for different notification types
    const frequencies = {
        'success': [523.25, 659.25, 783.99], // C5, E5, G5 (major chord)
        'warning': [466.16, 466.16], // Bb4 (repeated)
        'info': [523.25, 523.25] // C5 (repeated)
    };
    
    const freq = frequencies[type] || frequencies.info;
    
    // Play sequence
    freq.forEach((frequency, index) => {
        setTimeout(() => {
            const osc = audioContext.createOscillator();
            const gain = audioContext.createGain();
            
            osc.connect(gain);
            gain.connect(audioContext.destination);
            
            osc.frequency.setValueAtTime(frequency, audioContext.currentTime);
            gain.gain.setValueAtTime(0.1, audioContext.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
            
            osc.start(audioContext.currentTime);
            osc.stop(audioContext.currentTime + 0.2);
        }, index * 200);
    });
}

function editAppointment(appointmentId) {
    const appointment = findAppointmentById(appointmentId);
    if (!appointment) return;
    
    const newTime = prompt(`Editar hora para ${appointment.customer.nombre} (formato HH:MM):`, appointment.appointment_time);
    if (newTime && /^([01]?[0-9]|2[0-3]):[0-5][0-9]$/.test(newTime)) {
        updateAppointmentTime(appointmentId, newTime);
    } else if (newTime) {
        showNotification('Formato de hora inválido. Use HH:MM', 'warning');
    }
}

function updateAppointmentTime(appointmentId, newTime) {
    fetch(`/api/v1/admin/appointments/${appointmentId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ appointment_time: newTime })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Hora actualizada exitosamente', 'success');
            loadQueue();
        } else {
            showNotification('Error al actualizar la hora', 'warning');
        }
    })
    .catch(error => {
        console.error('Error updating appointment time:', error);
        showNotification('Error al actualizar la hora', 'warning');
    });
}

// Add keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Only trigger if not typing in an input
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT') return;
    
    switch(e.key) {
        case 'n': // Next
        case 'N':
            if (isServiceActive) callNext();
            break;
        case 'c': // Complete
        case 'C':
            if (currentTurn) completeCurrent();
            break;
        case 's': // Skip
        case 'S':
            if (currentTurn) skipCurrent();
            break;
        case 'r': // Refresh
        case 'R':
            refreshQueue();
            break;
        case 'p': // Pause
        case 'P':
            if (isServiceActive) pauseService();
            break;
    }
});

// Add help text for keyboard shortcuts
function showKeyboardHelp() {
    const helpText = `
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); max-width: 400px;">
            <h4 style="color: var(--primary-color); margin-bottom: 1rem;">
                <i class="fas fa-keyboard"></i> Atajos de Teclado
            </h4>
            <div style="text-align: left;">
                <p><kbd>N</kbd> - Llamar siguiente turno</p>
                <p><kbd>C</kbd> - Completar turno actual</p>
                <p><kbd>S</kbd> - Saltar turno actual</p>
                <p><kbd>R</kbd> - Actualizar cola</p>
                <p><kbd>P</kbd> - Pausar atención</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" style="margin-top: 1rem; padding: 0.5rem 1rem; background: var(--primary-color); color: white; border: none; border-radius: 5px;">
                Cerrar
            </button>
        </div>
    `;
    
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
    `;
    overlay.innerHTML = helpText;
    document.body.appendChild(overlay);
    
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            overlay.remove();
        }
    });
}

// Quick survey function
function quickSurvey() {
    if (!currentTurn) {
        alert('No hay un turno activo para hacer la encuesta');
        return;
    }
    
    const surveyUrl = `/surveys/quick/${currentTurn.id}`;
    window.open(surveyUrl, 'quickSurvey', 'width=800,height=900,scrollbars=yes,resizable=yes');
}

// Open quick survey for specific appointment
function openQuickSurvey(appointmentId) {
    const surveyUrl = `/surveys/quick/${appointmentId}`;
    window.open(surveyUrl, 'quickSurvey', 'width=800,height=900,scrollbars=yes,resizable=yes');
}
</script>
@endpush
