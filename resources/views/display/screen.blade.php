@extends('layouts.app')

@section('title', 'Pantalla de Turnos - Sistema de Turnos')

@push('styles')
<style>
    body {
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #0052A3 0%, #0066CC 100%);
        color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow: hidden;
    }

    .display-container {
        height: 100vh;
        display: flex;
        flex-direction: column;
        padding: 20px;
    }

    .display-header {
        text-align: center;
        padding: 2rem 0;
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
        margin-bottom: 2rem;
    }

    .display-header h1 {
        font-size: 3rem;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .display-header p {
        font-size: 1.5rem;
        opacity: 0.9;
    }

    .current-turn-display {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-template-rows: repeat(2, 1fr);
        gap: 1.5rem;
        padding: 1rem 0;
    }

    .service-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 1.5rem;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
        position: relative;
    }

    .service-box.active {
        border-color: #FFD700;
        background: rgba(255, 215, 0, 0.2);
        animation: pulse 2s infinite;
    }

    .service-header {
        font-size: 1.1rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        opacity: 0.9;
    }

    .service-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        opacity: 0.8;
    }

    .current-turn-number {
        font-size: 3rem;
        font-weight: bold;
        margin: 0.5rem 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .current-turn-customer {
        font-size: 1rem;
        opacity: 0.8;
        margin-bottom: 0.5rem;
    }

    .waiting-count {
        font-size: 0.9rem;
        opacity: 0.7;
        background: rgba(255, 255, 255, 0.1);
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        margin-top: 0.5rem;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .turn-change {
        animation: turnChange 1s ease-in-out;
    }

    @keyframes turnChange {
        0% { transform: scale(1); background: rgba(255, 255, 255, 0.1); }
        50% { transform: scale(1.1); background: rgba(255, 215, 0, 0.3); }
        100% { transform: scale(1); background: rgba(255, 255, 255, 0.1); }
    }

    .status-indicator {
        position: fixed;
        top: 20px;
        right: 20px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        z-index: 1000;
    }

    .status-active { background: rgba(40, 167, 69, 0.9); }
    .status-waiting { background: rgba(255, 193, 7, 0.9); }
    .status-paused { background: rgba(108, 117, 125, 0.9); }

    .footer-info {
        text-align: center;
        padding: 1rem;
        font-size: 1.1rem;
        opacity: 0.8;
        border-top: 1px solid rgba(255, 255, 255, 0.3);
        margin-top: 2rem;
    }

    .next-turns h3 {
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        padding-bottom: 0.5rem;
    }

    .next-turn-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .next-turn-item:last-child {
        border-bottom: none;
    }

    .next-turn-code {
        font-size: 1.5rem;
        font-weight: bold;
    }

    .next-turn-service {
        font-size: 1rem;
        opacity: 0.8;
    }

    .branch-info {
        background: rgba(227, 30, 36, 0.2);
        border-radius: 15px;
        padding: 2rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(227, 30, 36, 0.3);
        text-align: center;
    }

    .branch-info h3 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .branch-info p {
        font-size: 1.1rem;
        margin: 0.5rem 0;
        opacity: 0.9;
    }

    .time-display {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .time-display .time {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .time-display .date {
        font-size: 1.2rem;
        opacity: 0.8;
    }

    .status-indicator {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem;
        border-radius: 10px;
        font-weight: bold;
        text-align: center;
        min-width: 150px;
    }

    .status-active {
        background: rgba(40, 167, 69, 0.9);
    }

    .status-paused {
        background: rgba(255, 193, 7, 0.9);
        color: #333;
    }

    .status-closed {
        background: rgba(220, 53, 69, 0.9);
    }

    .no-turns {
        text-align: center;
        opacity: 0.8;
        font-size: 1.5rem;
        margin-top: 3rem;
    }

    .footer-info {
        text-align: center;
        padding: 1rem 0;
        font-size: 1.1rem;
        opacity: 0.7;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        margin-top: 2rem;
    }

    /* Animation for turn changes */
    .turn-change {
        animation: turnChange 1s ease-in-out;
    }

    @keyframes turnChange {
        0% { transform: scale(1) rotate(0deg); opacity: 1; }
        50% { transform: scale(1.1) rotate(5deg); opacity: 0.7; }
        100% { transform: scale(1) rotate(0deg); opacity: 1; }
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .current-turn-display {
            flex-direction: column;
        }
        
        .turn-number {
            font-size: 6rem;
        }
        
        .display-header h1 {
            font-size: 2.5rem;
        }
    }

    @media (max-width: 768px) {
        .turn-number {
            font-size: 4rem;
        }
        
        .display-header h1 {
            font-size: 2rem;
        }
        
        .main-turn {
            padding: 2rem;
        }
    }
</style>
@endpush

@section('content')
<div class="display-container">
    <!-- Status Indicator -->
    <div class="status-indicator" id="status-indicator">
        <div id="status-text">Cargando...</div>
    </div>

    <!-- Header -->
    <div class="display-header">
        <h1><i class="fas fa-university"></i> Banco General</h1>
        <p>Sistema de Turnos - <span id="branch-name">Seleccione Sucursal</span></p>
    </div>

    <!-- Branch Selector -->
    <div id="branch-selector" style="text-align: center; margin-bottom: 2rem; background: rgba(255, 255, 255, 0.15); padding: 2rem; border-radius: 15px; backdrop-filter: blur(10px);">
        <h3 style="margin-bottom: 1.5rem; color: white;"><i class="fas fa-building"></i> Seleccione la Sucursal</h3>
        <select id="branch-select" style="padding: 1rem 2rem; font-size: 1.2rem; border-radius: 10px; border: none; background: white; color: #333; min-width: 300px; cursor: pointer;">
            <option value="">Seleccionar sucursal...</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Main Display - 6 Service Boxes -->
    <div class="current-turn-display">
        <!-- Caja General -->
        <div class="service-box" data-service-id="1">
            <div class="service-header">
                <div class="service-icon"><i class="fas fa-cash-register"></i></div>
                CAJA GENERAL
            </div>
            <div class="current-turn-number" id="turn-1">---</div>
            <div class="current-turn-customer" id="customer-1">En espera...</div>
            <div class="waiting-count" id="waiting-1">0 en espera</div>
        </div>

        <!-- Atención Preferencial -->
        <div class="service-box" data-service-id="2">
            <div class="service-header">
                <div class="service-icon"><i class="fas fa-star"></i></div>
                PREFERENCIAL
            </div>
            <div class="current-turn-number" id="turn-2">---</div>
            <div class="current-turn-customer" id="customer-2">En espera...</div>
            <div class="waiting-count" id="waiting-2">0 en espera</div>
        </div>

        <!-- Asesor Comercial -->
        <div class="service-box" data-service-id="3">
            <div class="service-header">
                <div class="service-icon"><i class="fas fa-handshake"></i></div>
                ASESOR COMERCIAL
            </div>
            <div class="current-turn-number" id="turn-3">---</div>
            <div class="current-turn-customer" id="customer-3">En espera...</div>
            <div class="waiting-count" id="waiting-3">0 en espera</div>
        </div>

        <!-- Plataforma de Servicios -->
        <div class="service-box" data-service-id="4">
            <div class="service-header">
                <div class="service-icon"><i class="fas fa-file-alt"></i></div>
                PLATAFORMA
            </div>
            <div class="current-turn-number" id="turn-4">---</div>
            <div class="current-turn-customer" id="customer-4">En espera...</div>
            <div class="waiting-count" id="waiting-4">0 en espera</div>
        </div>

        <!-- Cambio de Divisas -->
        <div class="service-box" data-service-id="5">
            <div class="service-header">
                <div class="service-icon"><i class="fas fa-exchange-alt"></i></div>
                DIVISAS
            </div>
            <div class="current-turn-number" id="turn-5">---</div>
            <div class="current-turn-customer" id="customer-5">En espera...</div>
            <div class="waiting-count" id="waiting-5">0 en espera</div>
        </div>

        <!-- Gerencia -->
        <div class="service-box" data-service-id="6">
            <div class="service-header">
                <div class="service-icon"><i class="fas fa-user-tie"></i></div>
                GERENCIA
            </div>
            <div class="current-turn-number" id="turn-6">---</div>
            <div class="current-turn-customer" id="customer-6">En espera...</div>
            <div class="waiting-count" id="waiting-6">0 en espera</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-info">
        <i class="fas fa-info-circle"></i> 
        Para crear una nueva cita, visite nuestro sistema en línea o acérquese a ventanilla
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentBranch = null;
let displayInterval = null;
let lastTurnCode = null;

document.addEventListener('DOMContentLoaded', function() {
    initializeDisplay();
    
    // Check URL parameters for branch
    const urlParams = new URLSearchParams(window.location.search);
    const branchId = urlParams.get('branch');
    
    if (branchId) {
        // Si viene branch por URL, seleccionar directamente
        selectBranch(branchId);
    } else {
        // Siempre mostrar selector al inicio si no hay branch en URL
        showBranchSelector();
    }
    
    // Setup branch selector event listener
    document.getElementById('branch-select').addEventListener('change', function() {
        if (this.value) {
            selectBranch(this.value);
        }
    });
});

function initializeDisplay() {
    updateStatus('Inicializando...');
}

function selectBranch(branchId) {
    currentBranch = branchId;
    localStorage.setItem('displayBranch', branchId);
    
    // Hide branch selector once selected
    document.getElementById('branch-selector').style.display = 'none';
    
    // Load branch info
    fetch(`/appointments/branch/${branchId}/data`)
        .then(response => response.json())
        .then(branch => {
            document.getElementById('branch-name').textContent = branch.name;
        })
        .catch(error => {
            console.error('Error loading branch:', error);
        });
    
    // Start loading turns
    loadTurns();
    displayInterval = setInterval(loadTurns, 5000); // Update every 5 seconds
    
    updateStatus('Activo', 'active');
}

function loadTurns() {
    if (!currentBranch) return;
    
    fetch(`/appointments/branch/${currentBranch}/today`)
        .then(response => response.json())
        .then(data => {
            updateTurnsDisplay(data);
        })
        .catch(error => {
            console.error('Error loading turns:', error);
            updateStatus('Error de conexión', 'closed');
        });
}

function updateTurnsDisplay(queueData) {
    // Reset all service boxes
    for (let i = 1; i <= 6; i++) {
        const serviceBox = document.querySelector(`[data-service-id="${i}"]`);
        const turnElement = document.getElementById(`turn-${i}`);
        const customerElement = document.getElementById(`customer-${i}`);
        const waitingElement = document.getElementById(`waiting-${i}`);
        
        turnElement.textContent = '---';
        customerElement.textContent = 'En espera...';
        waitingElement.textContent = '0 en espera';
        serviceBox.classList.remove('active');
    }

    // Process each service
    Object.keys(queueData).forEach(serviceCode => {
        const serviceAppointments = queueData[serviceCode];
        if (!serviceAppointments || !Array.isArray(serviceAppointments)) return;

        // Find service ID by code
        const serviceMap = {
            'C': 1, // Caja General
            'P': 2, // Preferencial
            'A': 3, // Asesor Comercial
            'S': 4, // Plataforma
            'D': 5, // Divisas
            'G': 6  // Gerencia
        };

        const serviceId = serviceMap[serviceCode];
        if (!serviceId) return;

        // Sort appointments by time
        serviceAppointments.sort((a, b) => {
            return new Date(`2000-01-01 ${a.appointment_time}`) - new Date(`2000-01-01 ${b.appointment_time}`);
        });

        // Find current turn (confirmed status)
        const currentTurn = serviceAppointments.find(apt => apt.status === 'confirmed');
        
        // Count waiting appointments
        const waitingCount = serviceAppointments.filter(apt => apt.status === 'pending').length;

        const serviceBox = document.querySelector(`[data-service-id="${serviceId}"]`);
        const turnElement = document.getElementById(`turn-${serviceId}`);
        const customerElement = document.getElementById(`customer-${serviceId}`);
        const waitingElement = document.getElementById(`waiting-${serviceId}`);

        if (currentTurn) {
            // Show current turn
            turnElement.textContent = currentTurn.turn_code;
            customerElement.textContent = currentTurn.customer.nombre;
            serviceBox.classList.add('active');
            
            // Check if turn changed for animation effect
            const lastTurnKey = `lastTurn_${serviceId}`;
            if (localStorage.getItem(lastTurnKey) !== currentTurn.turn_code) {
                turnElement.classList.add('turn-change');
                setTimeout(() => turnElement.classList.remove('turn-change'), 1000);
                localStorage.setItem(lastTurnKey, currentTurn.turn_code);
            }
        } else if (waitingCount > 0) {
            // Show next turn if available
            const nextTurn = serviceAppointments.find(apt => apt.status === 'pending');
            if (nextTurn) {
                turnElement.textContent = nextTurn.turn_code;
                customerElement.textContent = 'Próximo turno';
            }
        }

        // Update waiting count
        waitingElement.textContent = `${waitingCount} en espera`;
    });

    // Update global status
    const hasActiveTurns = Object.values(queueData).some(appointments => 
        appointments && appointments.some(apt => apt.status === 'confirmed')
    );
    
    updateStatus(hasActiveTurns ? 'Atendiendo' : 'En espera', hasActiveTurns ? 'active' : 'waiting');
}

function updateStatus(text, type = 'active') {
    const indicator = document.getElementById('status-indicator');
    const statusText = document.getElementById('status-text');
    
    statusText.textContent = text;
    
    // Remove all status classes
    indicator.className = 'status-indicator';
    
    // Add new status class
    if (type) {
        indicator.classList.add(`status-${type}`);
    }
}

function formatTime(timeString) {
    return new Date(`2000-01-01 ${timeString}`).toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit'
    });
}

function showBranchSelector() {
    document.getElementById('branch-selector').style.display = 'block';
    updateStatus('Seleccione Sucursal', 'paused');
}

// Keyboard shortcuts for fullscreen
document.addEventListener('keydown', function(e) {
    if (e.key === 'F11' || (e.key === 'f' && e.ctrlKey)) {
        e.preventDefault();
        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else {
            document.documentElement.requestFullscreen();
        }
    }
});
</script>
@endpush
