<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Cita - Banco General</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .header {
            background: linear-gradient(135deg, #0052A3 0%, #0066CC 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 1.8rem;
        }
        .header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
        .content {
            padding: 2rem;
        }
        .turn-display {
            background: linear-gradient(135deg, #E31E24 0%, #FF4444 100%);
            color: white;
            text-align: center;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .turn-code {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .turn-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .detail-item {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #0052A3;
        }
        .detail-label {
            font-weight: bold;
            color: #0052A3;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .detail-value {
            font-size: 1.1rem;
            color: #333;
        }
        .important-info {
            background: #e8f4fd;
            border: 1px solid #0052A3;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .important-info h3 {
            color: #0052A3;
            margin-top: 0;
            margin-bottom: 1rem;
        }
        .important-info ul {
            margin: 0;
            padding-left: 1.5rem;
        }
        .important-info li {
            margin-bottom: 0.5rem;
        }
        .footer {
            background: #f8f9fa;
            padding: 1.5rem;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }
        .qr-section {
            text-align: center;
            padding: 1rem;
            background: white;
            border: 2px dashed #0052A3;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .contact-info {
            background: linear-gradient(135deg, rgba(0, 82, 163, 0.1) 0%, rgba(0, 102, 204, 0.1) 100%);
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
        }
        .contact-info h4 {
            color: #0052A3;
            margin-top: 0;
        }
        @media (max-width: 600px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
            .turn-code {
                font-size: 2.5rem;
            }
            .content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🏦 Banco General</h1>
            <p>Su cita ha sido confirmada exitosamente</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Turn Display -->
            <div class="turn-display">
                <div class="turn-code">{{ $turnCode }}</div>
                <div class="turn-label">Su Código de Turno</div>
            </div>

            <h2 style="color: #0052A3; text-align: center; margin-bottom: 2rem;">
                ¡Hola {{ $customerName }}!
            </h2>

            <!-- Details Grid -->
            <div class="details-grid">
                <div class="detail-item">
                    <div class="detail-label">🗓️ Fecha de la Cita</div>
                    <div class="detail-value">{{ $appointmentDate }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">🕐 Hora de la Cita</div>
                    <div class="detail-value">{{ $appointmentTime }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">🏛️ Servicio</div>
                    <div class="detail-value">{{ $serviceName }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📍 Sucursal</div>
                    <div class="detail-value">{{ $branchName }}</div>
                </div>
            </div>

            <!-- Branch Address -->
            <div class="detail-item" style="margin-bottom: 2rem;">
                <div class="detail-label">📧 Dirección de la Sucursal</div>
                <div class="detail-value">{{ $branchAddress }}</div>
            </div>

            <!-- Important Info -->
            <div class="important-info">
                <h3>📋 Información Importante</h3>
                <ul>
                    <li><strong>Llegue 15 minutos antes</strong> de su hora programada</li>
                    <li><strong>Traiga su cédula de identidad</strong> original</li>
                    <li><strong>Guarde este código de turno:</strong> {{ $turnCode }}</li>
                    <li><strong>El proceso toma aproximadamente</strong> 10-15 minutos</li>
                    <li><strong>Si necesita reprogramar,</strong> contáctenos con 24 horas de anticipación</li>
                </ul>
            </div>

            <!-- QR Section -->
            <div class="qr-section">
                <h4 style="color: #0052A3; margin: 0 0 0.5rem 0;">💡 Consulte su Turno</h4>
                <p style="margin: 0; color: #666;">
                    Visite nuestro sistema en línea e ingrese el código: <strong>{{ $turnCode }}</strong>
                </p>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <h4>📞 ¿Necesita Ayuda?</h4>
                <p style="margin: 0; color: #333;">
                    <strong>Línea de Atención:</strong> 106<br>
                    <strong>WhatsApp:</strong> +507 6000-1060<br>
                    <strong>Horario:</strong> Lunes a Viernes 8:00 AM - 4:00 PM
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <strong>Banco General - Sistema de Turnos</strong><br>
                Este es un mensaje automático, por favor no responda a este email.<br>
                © {{ date('Y') }} Banco General. Todos los derechos reservados.
            </p>
        </div>
    </div>
</body>
</html>
