@extends('layouts.app')

@section('title', 'Banco General - Solicitud de Turno')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 0 20px; min-height: 100vh;">
    <!-- Header -->
    <header style="background: white; padding: 15px 0; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); margin-bottom: 15px; border-radius: 8px;">
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 0 30px;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="https://via.placeholder.com/150x50/0052A3/white?text=Banco+General" alt="Banco General" style="height: 50px;">
            </div>
            <h1 style="color: #0052A3; font-size: 1.8rem; font-weight: 600; text-align: center; flex: 1;">Sistema de Turnos</h1>
        </div>
    </header>

    <!-- Main Content -->
    <main style="flex: 1; padding: 20px 0;">
        <!-- Progress Bar -->
        <div id="progress-container" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); margin-bottom: 20px;">
            <div style="display: flex; justify-content: center; align-items: center; gap: 20px; max-width: 800px; margin: 0 auto;">
                <div class="progress-step active" data-step="1">
                    <div class="progress-circle">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <span>Instrucciones</span>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="2">
                    <div class="progress-circle">
                        <i class="fas fa-user"></i>
                    </div>
                    <span>Datos</span>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="3">
                    <div class="progress-circle">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <span>Servicio</span>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="4">
                    <div class="progress-circle">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <span>Sucursal</span>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="5">
                    <div class="progress-circle">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <span>Fecha</span>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step" data-step="6">
                    <div class="progress-circle">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span>Confirmar</span>
                </div>
            </div>
        </div>

        <!-- Error Display -->
        @if ($errors->any())
            <div class="alert alert-danger" style="max-width: 800px; margin: 20px auto; padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 10px; color: #721c24;">
                <h4><i class="fas fa-exclamation-triangle"></i> Error en el formulario</h4>
                <ul style="margin: 10px 0 0 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" style="max-width: 800px; margin: 20px auto; padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 10px; color: #721c24;">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Form Container -->
        <form id="appointmentForm" action="{{ route('appointments.store') }}" method="POST">
            @csrf
            
            <!-- Step 1: Instructions -->
            <section class="form-section active" id="step-1">
                <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); text-align: center; max-width: 800px; margin: 0 auto;">
                    <div style="color: #0052A3; font-size: 4rem; margin-bottom: 20px;">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h2 style="color: #0052A3; margin-bottom: 20px; font-size: 2rem;">¿Cómo solicitar tu turno?</h2>
                    <div style="text-align: left; max-width: 600px; margin: 0 auto;">
                        <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px; text-align: center;">Bienvenido al Sistema de Turnos del Banco General</p>
                        <ol style="list-style: none; padding: 0; margin-bottom: 30px;">
                            <li style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fas fa-user" style="color: #0052A3; margin-right: 15px; width: 20px;"></i>
                                Completa tus datos personales
                            </li>
                            <li style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fas fa-hand-pointer" style="color: #0052A3; margin-right: 15px; width: 20px;"></i>
                                Selecciona el servicio que necesitas
                            </li>
                            <li style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fas fa-map-marker-alt" style="color: #0052A3; margin-right: 15px; width: 20px;"></i>
                                Elige la sucursal de tu preferencia
                            </li>
                            <li style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fas fa-calendar-alt" style="color: #0052A3; margin-right: 15px; width: 20px;"></i>
                                Escoge fecha y hora disponible
                            </li>
                            <li style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fas fa-check-circle" style="color: #0052A3; margin-right: 15px; width: 20px;"></i>
                                Confirma y recibe tu comprobante
                            </li>
                        </ol>
                        <div style="background: #e8f4fd; padding: 20px; border-radius: 8px; border-left: 4px solid #0052A3;">
                            <p style="margin-bottom: 10px;"><i class="fas fa-lightbulb" style="color: #FFD700;"></i> <strong>Consejos importantes:</strong></p>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 5px;"><i class="fas fa-check" style="color: #28A745; margin-right: 10px;"></i> Llega 15 minutos antes de tu cita</li>
                                <li style="margin-bottom: 5px;"><i class="fas fa-check" style="color: #28A745; margin-right: 10px;"></i> Trae tus documentos de identidad</li>
                                <li style="margin-bottom: 5px;"><i class="fas fa-check" style="color: #28A745; margin-right: 10px;"></i> El proceso toma aproximadamente 2-3 minutos</li>
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="next-btn" onclick="nextStep()" style="background: linear-gradient(135deg, #0052A3 0%, #0066CC 100%); color: white; border: none; padding: 15px 40px; border-radius: 25px; font-size: 1.1rem; cursor: pointer; margin-top: 30px; transition: all 0.3s ease;">
                        <i class="fas fa-arrow-right"></i> Comenzar
                    </button>
                </div>
            </section>

            <!-- Step 2: Customer Information -->
            <section class="form-section" id="step-2">
                <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 600px; margin: 0 auto;">
                    <h3 style="color: #0052A3; margin-bottom: 10px;">Información del cliente</h3>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                        <span style="background: #0052A3; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">2</span>
                        <span style="color: #666;">Paso 2 de 6</span>
                    </div>

                    <!-- Part 1: ID -->
                    <div id="customer-part-1">
                        <div style="text-align: center; margin-bottom: 30px;">
                            <i class="fas fa-id-card" style="font-size: 3rem; color: #0052A3; margin-bottom: 15px;"></i>
                            <h4 style="color: #0052A3; margin-bottom: 10px;">Identificación</h4>
                            <p style="color: #666;">Ingresa tu cédula de identidad</p>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label for="customer-id" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">
                                <i class="fas fa-id-card"></i> Cédula:
                            </label>
                            <input type="text" id="customer-id" name="cedula" placeholder="8-123-4567" style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;" required autocomplete="off" maxlength="10">
                        </div>
                        <button type="button" class="customer-continue" onclick="validateAndContinueCustomer()" style="width: 100%; background: #0052A3; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 1rem; cursor: pointer;">
                            Continuar
                        </button>
                    </div>

                    <!-- Part 2: Personal Info -->
                    <div id="customer-part-2" style="display: none;">
                        <div style="text-align: center; margin-bottom: 30px;">
                            <i class="fas fa-user-edit" style="font-size: 3rem; color: #0052A3; margin-bottom: 15px;"></i>
                            <h4 style="color: #0052A3; margin-bottom: 10px;">Datos Personales</h4>
                            <p style="color: #666;">Completa tu información personal</p>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label for="customer-name" style="display: block; margin-bottom: 8px; font-weight: 500;">
                                <i class="fas fa-user"></i> Nombre completo:
                            </label>
                            <input type="text" id="customer-name" name="name" placeholder="Juan Pérez" style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;" required>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label for="customer-phone" style="display: block; margin-bottom: 8px; font-weight: 500;">
                                <i class="fas fa-phone"></i> Teléfono:
                            </label>
                            <input type="tel" id="customer-phone" name="phone" placeholder="6123-4567" style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;" required maxlength="9">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label for="customer-email" style="display: block; margin-bottom: 8px; font-weight: 500;">
                                <i class="fas fa-envelope"></i> Email:
                            </label>
                            <input type="email" id="customer-email" name="email" placeholder="ejemplo@correo.com" style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;" required>
                        </div>
                        <div style="margin-bottom: 30px;">
                            <label style="display: flex; align-items: center; cursor: pointer; padding: 15px; background: #f8f9fa; border-radius: 8px; border: 2px solid #e0e0e0;">
                                <input type="checkbox" id="is-new-customer" name="is_new_customer" value="1" style="margin-right: 10px; transform: scale(1.2);">
                                <span><i class="fas fa-user-plus" style="margin-right: 8px;"></i> Soy cliente nuevo del banco</span>
                            </label>
                        </div>
                        <div style="display: flex; gap: 15px;">
                            <button type="button" class="prev-btn" onclick="showCustomerPart1()" style="flex: 1; background: #6c757d; color: white; border: none; padding: 15px; border-radius: 8px; cursor: pointer;">
                                <i class="fas fa-arrow-left"></i> Atrás
                            </button>
                            <button type="button" class="next-btn" onclick="validateStep2AndContinue()" style="flex: 2; background: #0052A3; color: white; border: none; padding: 15px; border-radius: 8px; cursor: pointer;">
                                Continuar <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Step 3: Service Selection -->
            <section class="form-section" id="step-3">
                <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 900px; margin: 0 auto;">
                    <h3 style="color: #0052A3; margin-bottom: 10px;">Selección de servicio</h3>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                        <span style="background: #0052A3; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">3</span>
                        <span style="color: #666;">Paso 3 de 6</span>
                    </div>
                    
                    <div style="text-align: center; margin-bottom: 30px;">
                        <i class="fas fa-concierge-bell" style="font-size: 3rem; color: #0052A3; margin-bottom: 15px;"></i>
                        <h4 style="color: #0052A3; margin-bottom: 10px;">¿Qué servicio necesitas?</h4>
                        <p style="color: #666;">Selecciona el tipo de gestión que deseas realizar</p>
                    </div>

                    <div class="service-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 30px;">
                        @foreach($services as $service)
                            <div class="service-card" data-service-id="{{ $service->id }}" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 25px; text-align: center; cursor: pointer; transition: all 0.3s ease; background: white;">
                                <div style="color: #0052A3; font-size: 2.5rem; margin-bottom: 15px;">
                                    <i class="{{ $service->icon ?? 'fas fa-concierge-bell' }}"></i>
                                </div>
                                <h4 style="color: #0052A3; margin-bottom: 10px; font-size: 1.2rem;">{{ $service->name }}</h4>
                                <p style="color: #666; margin-bottom: 15px; font-size: 0.95rem;">{{ $service->description }}</p>
                                <div style="background: #f8f9fa; padding: 8px 12px; border-radius: 5px; color: #0052A3; font-weight: bold; font-size: 0.9rem;">
                                    Código: {{ $service->code }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: center;">
                        <button type="button" class="prev-btn" onclick="prevStep()" style="background: #6c757d; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: pointer;">
                            <i class="fas fa-arrow-left"></i> Anterior
                        </button>
                        <button type="button" class="next-btn" onclick="validateServiceAndContinue()" disabled style="background: #cccccc; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: not-allowed;">
                            Continuar <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Step 4: Branch Selection -->
            <section class="form-section" id="step-4">
                <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 1200px; margin: 0 auto;">
                    <h3 style="color: #0052A3; margin-bottom: 10px;">Selección de sucursal</h3>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                        <span style="background: #0052A3; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">4</span>
                        <span style="color: #666;">Paso 4 de 6</span>
                    </div>

                    <div style="text-align: center; margin-bottom: 30px;">
                        <i class="fas fa-map-marker-alt" style="font-size: 3rem; color: #0052A3; margin-bottom: 15px;"></i>
                        <h4 style="color: #0052A3; margin-bottom: 10px;">¿En qué sucursal prefieres ser atendido?</h4>
                        <p style="color: #666;">Selecciona la sucursal más conveniente para ti</p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 30px;">
                        <!-- Branch List -->
                        <div>
                            <div style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                                @foreach($branches as $branch)
                                    <div class="branch-card" data-branch-id="{{ $branch->id }}" data-lat="{{ $branch->latitude }}" data-lng="{{ $branch->longitude }}" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 20px; margin-bottom: 15px; cursor: pointer; transition: all 0.3s ease;">
                                        <div style="display: flex; justify-content: between; align-items: start; gap: 15px;">
                                            <div style="flex: 1;">
                                                <h5 style="color: #0052A3; margin-bottom: 8px; font-size: 1.1rem;">{{ $branch->name }}</h5>
                                                <p style="color: #666; margin-bottom: 5px; font-size: 0.9rem;">
                                                    <i class="fas fa-map-marker-alt" style="color: #E31E24; margin-right: 5px;"></i>
                                                    {{ $branch->address }}
                                                </p>
                                                <p style="color: #666; margin-bottom: 0; font-size: 0.9rem;">
                                                    <i class="fas fa-clock" style="color: #0052A3; margin-right: 5px;"></i>
                                                    {{ $branch->hours }}
                                                </p>
                                            </div>
                                            <div style="color: #0052A3; font-size: 1.5rem;">
                                                <i class="fas fa-building"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Map -->
                        <div>
                            <div id="map" style="height: 400px; border-radius: 12px; border: 2px solid #e0e0e0;"></div>
                            <div id="branch-info" style="margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 8px; display: none;">
                                <h6 id="branch-name" style="color: #0052A3; margin-bottom: 5px;"></h6>
                                <p id="branch-address" style="margin-bottom: 5px; font-size: 0.9rem;"></p>
                                <p id="branch-hours" style="margin-bottom: 0; font-size: 0.9rem;"></p>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 30px;">
                        <button type="button" class="prev-btn" onclick="prevStep()" style="background: #6c757d; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: pointer;">
                            <i class="fas fa-arrow-left"></i> Anterior
                        </button>
                        <button type="button" class="next-btn" onclick="validateBranchAndContinue()" disabled style="background: #cccccc; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: not-allowed;">
                            Continuar <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Step 5: Date and Time Selection -->
            <section class="form-section" id="step-5">
                <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 800px; margin: 0 auto;">
                    <h3 style="color: #0052A3; margin-bottom: 10px;">Fecha y hora</h3>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                        <span style="background: #0052A3; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">5</span>
                        <span style="color: #666;">Paso 5 de 6</span>
                    </div>

                    <div style="text-align: center; margin-bottom: 30px;">
                        <i class="fas fa-calendar-alt" style="font-size: 3rem; color: #0052A3; margin-bottom: 15px;"></i>
                        <h4 style="color: #0052A3; margin-bottom: 10px;">¿Cuándo te gustaría ser atendido?</h4>
                        <p style="color: #666;">Selecciona la fecha y hora de tu preferencia</p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                        <!-- Date Selection -->
                        <div>
                            <label style="display: block; margin-bottom: 15px; font-weight: 500; color: #0052A3;">
                                <i class="fas fa-calendar"></i> Fecha de la cita:
                            </label>
                            <input type="date" id="appointment-date" name="appointment_date" style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;" required>
                        </div>

                        <!-- Time Selection -->
                        <div>
                            <label style="display: block; margin-bottom: 15px; font-weight: 500; color: #0052A3;">
                                <i class="fas fa-clock"></i> Hora de la cita:
                            </label>
                            <select id="appointment-time" name="appointment_time" style="width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem;" required>
                                <option value="">Seleccione una hora...</option>
                                @for($hour = 8; $hour <= 16; $hour++)
                                    @for($minute = 0; $minute < 60; $minute += 30)
                                        @php
                                            $time = sprintf('%02d:%02d', $hour, $minute);
                                            $timeLabel = date('g:i A', strtotime($time));
                                        @endphp
                                        <option value="{{ $time }}">{{ $timeLabel }}</option>
                                    @endfor
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div style="background: #e8f4fd; padding: 20px; border-radius: 8px; border-left: 4px solid #0052A3; margin-bottom: 30px;">
                        <h6 style="color: #0052A3; margin-bottom: 10px;">
                            <i class="fas fa-info-circle"></i> Información importante:
                        </h6>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 5px; color: #666;">
                                <i class="fas fa-check" style="color: #28A745; margin-right: 8px;"></i>
                                Horario de atención: Lunes a Viernes de 8:00 AM a 4:30 PM
                            </li>
                            <li style="margin-bottom: 5px; color: #666;">
                                <i class="fas fa-check" style="color: #28A745; margin-right: 8px;"></i>
                                Sábados de 8:00 AM a 12:00 PM
                            </li>
                            <li style="color: #666;">
                                <i class="fas fa-check" style="color: #28A745; margin-right: 8px;"></i>
                                Cada cita tiene una duración aproximada de 30 minutos
                            </li>
                        </ul>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: center;">
                        <button type="button" class="prev-btn" onclick="prevStep()" style="background: #6c757d; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: pointer;">
                            <i class="fas fa-arrow-left"></i> Anterior
                        </button>
                        <button type="button" class="next-btn" onclick="validateDateTimeAndContinue()" disabled style="background: #cccccc; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: not-allowed;">
                            Continuar <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Step 6: Confirmation -->
            <section class="form-section" id="step-6">
                <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); max-width: 700px; margin: 0 auto;">
                    <h3 style="color: #0052A3; margin-bottom: 10px;">Confirmación</h3>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                        <span style="background: #0052A3; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">6</span>
                        <span style="color: #666;">Paso 6 de 6</span>
                    </div>

                    <div style="text-align: center; margin-bottom: 30px;">
                        <i class="fas fa-check-circle" style="font-size: 3rem; color: #28A745; margin-bottom: 15px;"></i>
                        <h4 style="color: #0052A3; margin-bottom: 10px;">Confirma tu solicitud</h4>
                        <p style="color: #666;">Revisa que todos los datos sean correctos</p>
                    </div>

                    <div id="confirmation-summary" style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin-bottom: 30px;">
                        <!-- Summary will be populated by JavaScript -->
                    </div>

                    <div style="background: #fff3cd; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107; margin-bottom: 30px;">
                        <h6 style="color: #856404; margin-bottom: 10px;">
                            <i class="fas fa-exclamation-triangle"></i> Antes de confirmar:
                        </h6>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 5px; color: #856404;">
                                <i class="fas fa-check" style="margin-right: 8px;"></i>
                                Verifica que todos los datos sean correctos
                            </li>
                            <li style="margin-bottom: 5px; color: #856404;">
                                <i class="fas fa-check" style="margin-right: 8px;"></i>
                                Asegúrate de poder asistir en la fecha y hora seleccionada
                            </li>
                            <li style="color: #856404;">
                                <i class="fas fa-check" style="margin-right: 8px;"></i>
                                Recibirás confirmación por SMS y email
                            </li>
                        </ul>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: center;">
                        <button type="button" class="prev-btn" onclick="prevStep()" style="background: #6c757d; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: pointer;">
                            <i class="fas fa-arrow-left"></i> Anterior
                        </button>
                        <button type="submit" class="submit-btn" style="background: linear-gradient(135deg, #28A745 0%, #20C997 100%); color: white; border: none; padding: 15px 40px; border-radius: 8px; cursor: pointer; font-size: 1.1rem; font-weight: 500;">
                            <i class="fas fa-calendar-check"></i> Confirmar Cita
                        </button>
                    </div>
                </div>
            </section>

            <!-- Hidden inputs for form submission -->
            <input type="hidden" id="service_id" name="service_id">
            <input type="hidden" id="branch_id" name="branch_id">
            <input type="hidden" id="appointment_date" name="appointment_date">
            <input type="hidden" id="appointment_time" name="appointment_time">
        </form>
    </main>
</div>
@endsection

@push('styles')
<style>
.form-section {
    display: none;
}

.form-section.active {
    display: block;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    opacity: 0.5;
    transition: all 0.3s ease;
}

.progress-step.active {
    opacity: 1;
}

.progress-step.completed {
    opacity: 1;
    color: #28A745;
}

.progress-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.progress-step.active .progress-circle {
    background: #0052A3;
    color: white;
}

.progress-step.completed .progress-circle {
    background: #28A745;
    color: white;
}

.progress-line {
    width: 60px;
    height: 2px;
    background: #e0e0e0;
    transition: all 0.3s ease;
}

.progress-step.completed + .progress-line {
    background: #28A745;
}

.next-btn:hover, .customer-continue:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 82, 163, 0.3);
}

.prev-btn:hover {
    background: #545b62 !important;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

input:focus, select:focus {
    outline: none;
    border-color: #0052A3 !important;
    box-shadow: 0 0 0 3px rgba(0, 82, 163, 0.1);
}

/* Service Cards */
.service-card {
    transition: all 0.3s ease;
}

.service-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 82, 163, 0.2);
    border-color: #0052A3 !important;
}

.service-card.selected {
    border-color: #0052A3 !important;
    background: #f8f9fa !important;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 82, 163, 0.2);
}

/* Branch Cards */
.branch-card {
    transition: all 0.3s ease;
}

.branch-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 82, 163, 0.15);
    border-color: #0052A3 !important;
}

.branch-card.selected {
    border-color: #0052A3 !important;
    background: #f8f9fa !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 82, 163, 0.15);
}

/* Leaflet Map */
#map {
    z-index: 1;
}

.leaflet-popup-content-wrapper {
    border-radius: 8px;
}

.leaflet-popup-content {
    font-family: inherit;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
        max-height: 0;
    }
    to {
        opacity: 1;
        transform: translateY(0);
        max-height: 100px;
    }
}

.form-section.active {
    animation: fadeInUp 0.4s ease-out;
}

/* Button states */
button:disabled {
    opacity: 0.6;
    cursor: not-allowed !important;
    transform: none !important;
}

button:disabled:hover {
    transform: none !important;
    box-shadow: none !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .progress-step span {
        font-size: 0.8rem;
    }
    
    .progress-circle {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .progress-line {
        width: 30px;
    }
    
    .service-grid {
        grid-template-columns: 1fr !important;
    }
    
    #step-4 > div {
        grid-template-columns: 1fr !important;
    }
    
    #step-5 > div > div:nth-child(4) {
        grid-template-columns: 1fr !important;
    }
    
    #map {
        height: 250px !important;
    }
}

@media (max-width: 480px) {
    .progress-container {
        padding: 15px !important;
    }
    
    .form-section > div {
        padding: 25px !important;
    }
    
    .progress-step span {
        display: none;
    }
    
    .progress-line {
        width: 20px;
    }
}

/* Loading animation */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.fa-spinner {
    animation: spin 1s linear infinite;
}

/* Custom scrollbar for branch list */
.branch-list::-webkit-scrollbar {
    width: 6px;
}

.branch-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.branch-list::-webkit-scrollbar-thumb {
    background: #0052A3;
    border-radius: 3px;
}

.branch-list::-webkit-scrollbar-thumb:hover {
    background: #004080;
}
</style>
@endpush

@push('scripts')
<script>
let currentStep = 1;
let selectedService = null;
let selectedBranch = null;
let map = null;
let currentMarker = null;

// Formatting functions
function formatCedula(input) {
    let value = input.value.replace(/\D/g, ''); // Remove all non-digits
    
    // Check for special unregistered customer ID
    if (value === '9999991') {
        input.value = '9-999-991';
        return;
    }
    
    if (value.length >= 1) {
        if (value.length <= 1) {
            value = value;
        } else if (value.length <= 4) {
            value = value.charAt(0) + '-' + value.slice(1);
        } else {
            value = value.charAt(0) + '-' + value.slice(1, 4) + '-' + value.slice(4, 8);
        }
    }
    
    input.value = value;
}

function formatPhoneNumber(input) {
    let value = input.value.replace(/\D/g, ''); // Remove all non-digits
    
    if (value.length >= 4) {
        value = value.slice(0, 4) + '-' + value.slice(4, 8);
    }
    
    input.value = value;
}

function nextStep() {
    console.log('nextStep called, currentStep:', currentStep);
    
    if (currentStep < 6) {
        // Hide current step
        const currentStepElement = document.getElementById(`step-${currentStep}`);
        if (currentStepElement) {
            currentStepElement.classList.remove('active');
        }
        
        // Mark current step as completed
        const currentProgressStep = document.querySelector(`[data-step="${currentStep}"]`);
        if (currentProgressStep) {
            currentProgressStep.classList.add('completed');
            currentProgressStep.classList.remove('active');
        }
        
        // Move to next step
        currentStep++;
        console.log('Moving to step:', currentStep);
        
        // Show next step
        const nextStepElement = document.getElementById(`step-${currentStep}`);
        if (nextStepElement) {
            nextStepElement.classList.add('active');
        }
        
        // Mark next step as active
        const nextProgressStep = document.querySelector(`[data-step="${currentStep}"]`);
        if (nextProgressStep) {
            nextProgressStep.classList.add('active');
        }
        
        // Initialize step-specific functionality
        if (currentStep === 4) {
            initializeMap();
        } else if (currentStep === 6) {
            generateConfirmationSummary();
        }
    }
}

function prevStep() {
    console.log('prevStep called, currentStep:', currentStep);
    
    if (currentStep > 1) {
        // Hide current step
        const currentStepElement = document.getElementById(`step-${currentStep}`);
        if (currentStepElement) {
            currentStepElement.classList.remove('active');
        }
        
        const currentProgressStep = document.querySelector(`[data-step="${currentStep}"]`);
        if (currentProgressStep) {
            currentProgressStep.classList.remove('active');
        }
        
        // Move to previous step
        currentStep--;
        
        // Show previous step
        const prevStepElement = document.getElementById(`step-${currentStep}`);
        if (prevStepElement) {
            prevStepElement.classList.add('active');
        }
        
        const prevProgressStep = document.querySelector(`[data-step="${currentStep}"]`);
        if (prevProgressStep) {
            prevProgressStep.classList.add('active');
            prevProgressStep.classList.remove('completed');
        }
    }
}

function validateAndContinueCustomer() {
    const cedulaInput = document.getElementById('customer-id');
    const cedula = cedulaInput ? cedulaInput.value.trim() : '';
    
    if (!cedula) {
        alert('Por favor ingrese su cédula');
        if (cedulaInput) cedulaInput.focus();
        return;
    }
    
    // Check if it's the special unregistered customer ID
    const isUnregisteredCustomer = (cedula === '9999991' || cedula === '9-999-991');
    
    if (!isUnregisteredCustomer) {
        // Validate normal cedula format - must be X-XXX-XXXX format
        const cedulaPattern = /^\d{1,2}-\d{3,4}-\d{3,4}$/;
        if (!cedulaPattern.test(cedula)) {
            alert('Formato de cédula inválido. Use el formato: 8-123-4567');
            if (cedulaInput) cedulaInput.focus();
            return;
        }
    }
    
    // Store customer type globally
    window.isUnregisteredCustomer = isUnregisteredCustomer;
    
    // Update the form fields based on customer type
    updateCustomerFormFields(isUnregisteredCustomer);
    
    // Hide part 1, show part 2
    showCustomerPart2();
}

function updateCustomerFormFields(isUnregistered) {
    const newCustomerCheckbox = document.getElementById('is-new-customer');
    const nameField = document.getElementById('customer-name');
    const phoneField = document.getElementById('customer-phone');
    const emailField = document.getElementById('customer-email');
    const checkboxContainer = newCustomerCheckbox ? newCustomerCheckbox.closest('label') : null;
    
    if (isUnregistered) {
        // For unregistered customers (9999991), show all fields as required and hide checkbox
        if (nameField) {
            nameField.required = true;
            nameField.placeholder = "Ingrese su nombre completo";
        }
        if (phoneField) {
            phoneField.required = true;
            phoneField.placeholder = "Ingrese su teléfono";
        }
        if (emailField) {
            emailField.required = true;
            emailField.placeholder = "Ingrese su email";
        }
        if (newCustomerCheckbox) {
            newCustomerCheckbox.checked = true;
            newCustomerCheckbox.disabled = true;
        }
        if (checkboxContainer) {
            checkboxContainer.style.display = 'none';
        }
        
        // Update the title and description
        const titleElement = document.querySelector('#customer-part-2 h4');
        const descElement = document.querySelector('#customer-part-2 p');
        if (titleElement) titleElement.textContent = 'Cliente No Registrado';
        if (descElement) descElement.textContent = 'Complete todos sus datos para el registro';
        
    } else {
        // For registered customers, make fields optional and show checkbox
        if (nameField) {
            nameField.required = false;
            nameField.placeholder = "Juan Pérez (opcional)";
        }
        if (phoneField) {
            phoneField.required = true;
            phoneField.placeholder = "6123-4567";
        }
        if (emailField) {
            emailField.required = true;
            emailField.placeholder = "ejemplo@correo.com";
        }
        if (newCustomerCheckbox) {
            newCustomerCheckbox.disabled = false;
        }
        if (checkboxContainer) {
            checkboxContainer.style.display = 'flex';
        }
        
        // Update the title and description
        const titleElement = document.querySelector('#customer-part-2 h4');
        const descElement = document.querySelector('#customer-part-2 p');
        if (titleElement) titleElement.textContent = 'Datos Personales';
        if (descElement) descElement.textContent = 'Complete su información personal';
    }
}

function showUnregisteredCustomerInfo() {
    // Add or update info message
    let infoDiv = document.getElementById('unregistered-info');
    if (!infoDiv) {
        infoDiv = document.createElement('div');
        infoDiv.id = 'unregistered-info';
        infoDiv.style.cssText = `
            background: #e8f4fd; 
            border: 1px solid #0052A3; 
            border-radius: 8px; 
            padding: 15px; 
            margin-top: 15px;
            animation: slideDown 0.3s ease-out;
        `;
        infoDiv.innerHTML = `
            <div style="display: flex; align-items: center; gap: 10px; color: #0052A3;">
                <i class="fas fa-info-circle"></i>
                <span><strong>Cliente No Registrado:</strong> Se solicitarán datos adicionales en el siguiente paso.</span>
            </div>
        `;
        
        const continueButton = document.querySelector('#customer-part-1 .customer-continue');
        if (continueButton && continueButton.parentNode) {
            continueButton.parentNode.insertBefore(infoDiv, continueButton);
        }
    }
}

function hideUnregisteredCustomerInfo() {
    const infoDiv = document.getElementById('unregistered-info');
    if (infoDiv) {
        infoDiv.remove();
    }
}

function validateStep2AndContinue() {
    const isUnregistered = window.isUnregisteredCustomer || false;
    const nameInput = document.getElementById('customer-name');
    const phoneInput = document.getElementById('customer-phone');
    const emailInput = document.getElementById('customer-email');
    
    const name = nameInput ? nameInput.value.trim() : '';
    const phone = phoneInput ? phoneInput.value.trim() : '';
    const email = emailInput ? emailInput.value.trim() : '';
    
    // Validation based on customer type
    if (isUnregistered) {
        // For unregistered customers (9999991), all fields are required
        if (!name) {
            alert('Por favor ingrese su nombre completo');
            if (nameInput) nameInput.focus();
            return;
        }
        if (!phone) {
            alert('Por favor ingrese su teléfono');
            if (phoneInput) phoneInput.focus();
            return;
        }
        if (!email) {
            alert('Por favor ingrese su email');
            if (emailInput) emailInput.focus();
            return;
        }
    } else {
        // For registered customers, only phone and email are required
        if (!phone) {
            alert('Por favor ingrese su teléfono');
            if (phoneInput) phoneInput.focus();
            return;
        }
        if (!email) {
            alert('Por favor ingrese su email');
            if (emailInput) emailInput.focus();
            return;
        }
    }
    
    // Validate email format
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert('Por favor ingrese un email válido');
        if (emailInput) emailInput.focus();
        return;
    }
    
    // Validate phone format (XXXX-XXXX)
    const phonePattern = /^\d{4}-\d{4}$/;
    if (!phonePattern.test(phone)) {
        alert('Por favor ingrese un teléfono válido (formato: 6123-4567)');
        if (phoneInput) phoneInput.focus();
        return;
    }
    
    // All validations passed, proceed to next step
    nextStep();
}

function showCustomerPart1() {
    const part1 = document.getElementById('customer-part-1');
    const part2 = document.getElementById('customer-part-2');
    if (part1) part1.style.display = 'block';
    if (part2) part2.style.display = 'none';
}

function showCustomerPart2() {
    const part1 = document.getElementById('customer-part-1');
    const part2 = document.getElementById('customer-part-2');
    if (part1) part1.style.display = 'none';
    if (part2) part2.style.display = 'block';
}

function validateServiceAndContinue() {
    if (!selectedService) {
        alert('Por favor seleccione un servicio');
        return;
    }
    
    // Set hidden input
    const serviceInput = document.getElementById('service_id');
    if (serviceInput) {
        serviceInput.value = selectedService;
    }
    
    nextStep();
}

function validateBranchAndContinue() {
    if (!selectedBranch) {
        alert('Por favor seleccione una sucursal');
        return;
    }
    
    // Set hidden input
    const branchInput = document.getElementById('branch_id');
    if (branchInput) {
        branchInput.value = selectedBranch;
    }
    
    nextStep();
}

function validateDateTimeAndContinue() {
    const dateInput = document.getElementById('appointment-date');
    const timeInput = document.getElementById('appointment-time');
    
    const date = dateInput ? dateInput.value : '';
    const time = timeInput ? timeInput.value : '';
    
    if (!date || !time) {
        alert('Por favor seleccione fecha y hora');
        return;
    }
    
    // Set hidden inputs
    const appointmentDateInput = document.getElementById('appointment_date');
    const appointmentTimeInput = document.getElementById('appointment_time');
    
    if (appointmentDateInput) appointmentDateInput.value = date;
    if (appointmentTimeInput) appointmentTimeInput.value = time;
    
    nextStep();
}

function initializeMap() {
    if (!map) {
        const mapElement = document.getElementById('map');
        if (mapElement) {
            // Initialize map centered on Panama
            map = L.map('map').setView([9.0765, -79.4825], 10);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
        }
    }
}

function generateConfirmationSummary() {
    const cedulaInput = document.getElementById('customer-id');
    const nameInput = document.getElementById('customer-name');
    const phoneInput = document.getElementById('customer-phone');
    const emailInput = document.getElementById('customer-email');
    const isNewCustomerInput = document.getElementById('is-new-customer');
    const dateInput = document.getElementById('appointment-date');
    const timeInput = document.getElementById('appointment-time');
    
    const cedula = cedulaInput ? cedulaInput.value : '';
    const name = nameInput ? nameInput.value : '';
    const phone = phoneInput ? phoneInput.value : '';
    const email = emailInput ? emailInput.value : '';
    const isNewCustomer = isNewCustomerInput ? isNewCustomerInput.checked : false;
    const date = dateInput ? dateInput.value : '';
    const time = timeInput ? timeInput.value : '';
    
    // Get selected service name
    const selectedServiceCard = document.querySelector('.service-card.selected');
    const serviceName = selectedServiceCard ? selectedServiceCard.querySelector('h4').textContent : '';
    
    // Get selected branch name
    const selectedBranchCard = document.querySelector('.branch-card.selected');
    const branchName = selectedBranchCard ? selectedBranchCard.querySelector('h5').textContent : '';
    const branchAddress = selectedBranchCard ? selectedBranchCard.querySelector('p').textContent.replace(/^\s*.*?\s*/, '') : '';
    
    // Format date
    let formattedDate = date;
    if (date) {
        const dateObj = new Date(date);
        formattedDate = dateObj.toLocaleDateString('es-ES', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
    
    // Format time
    let formattedTime = time;
    if (time) {
        const timeObj = new Date(`2000-01-01T${time}`);
        formattedTime = timeObj.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
    }
    
    const summaryHTML = `
        <div style="display: grid; gap: 20px;">
            <div>
                <h6 style="color: #0052A3; margin-bottom: 10px; display: flex; align-items: center;">
                    <i class="fas fa-user" style="margin-right: 8px;"></i> Datos del Cliente
                </h6>
                <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e0e0e0;">
                    <p style="margin-bottom: 5px;"><strong>Nombre:</strong> ${name}</p>
                    <p style="margin-bottom: 5px;"><strong>Cédula:</strong> ${cedula}</p>
                    <p style="margin-bottom: 5px;"><strong>Teléfono:</strong> ${phone}</p>
                    <p style="margin-bottom: 5px;"><strong>Email:</strong> ${email}</p>
                    <p style="margin-bottom: 0;"><strong>Cliente nuevo:</strong> ${isNewCustomer ? 'Sí' : 'No'}</p>
                </div>
            </div>
            
            <div>
                <h6 style="color: #0052A3; margin-bottom: 10px; display: flex; align-items: center;">
                    <i class="fas fa-concierge-bell" style="margin-right: 8px;"></i> Servicio Solicitado
                </h6>
                <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e0e0e0;">
                    <p style="margin-bottom: 0; font-weight: 500;">${serviceName}</p>
                </div>
            </div>
            
            <div>
                <h6 style="color: #0052A3; margin-bottom: 10px; display: flex; align-items: center;">
                    <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i> Sucursal
                </h6>
                <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e0e0e0;">
                    <p style="margin-bottom: 5px; font-weight: 500;">${branchName}</p>
                    <p style="margin-bottom: 0; color: #666;">${branchAddress}</p>
                </div>
            </div>
            
            <div>
                <h6 style="color: #0052A3; margin-bottom: 10px; display: flex; align-items: center;">
                    <i class="fas fa-calendar-alt" style="margin-right: 8px;"></i> Fecha y Hora
                </h6>
                <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #e0e0e0;">
                    <p style="margin-bottom: 5px;"><strong>Fecha:</strong> ${formattedDate}</p>
                    <p style="margin-bottom: 0;"><strong>Hora:</strong> ${formattedTime}</p>
                </div>
            </div>
        </div>
    `;
    
    const summaryElement = document.getElementById('confirmation-summary');
    if (summaryElement) {
        summaryElement.innerHTML = summaryHTML;
    }
}

// Initialize when document loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    
    // Add cedula formatting
    const cedulaInput = document.getElementById('customer-id');
    if (cedulaInput) {
        cedulaInput.addEventListener('input', function(e) {
            formatCedula(e.target);
            
            // Check if it's the special unregistered customer ID and show info
            const value = e.target.value.trim();
            if (value === '9-999-991' || value === '9999991') {
                showUnregisteredCustomerInfo();
            } else {
                hideUnregisteredCustomerInfo();
            }
        });
        
        cedulaInput.addEventListener('keypress', function(e) {
            // Only allow numbers and existing dashes
            const char = String.fromCharCode(e.which);
            if (!/[0-9-]/.test(char) && e.which !== 8) {
                e.preventDefault();
            }
        });
    }
    
    // Add phone formatting
    const phoneInput = document.getElementById('customer-phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            formatPhoneNumber(e.target);
        });
        
        phoneInput.addEventListener('keypress', function(e) {
            // Only allow numbers and existing dashes
            const char = String.fromCharCode(e.which);
            if (!/[0-9-]/.test(char) && e.which !== 8) {
                e.preventDefault();
            }
        });
    }
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('appointment-date');
    if (dateInput) {
        dateInput.min = today;
        
        // Set default to tomorrow
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        dateInput.value = tomorrow.toISOString().split('T')[0];
    }
    
    // Handle service selection
    const serviceCards = document.querySelectorAll('.service-card');
    const serviceNextBtn = document.querySelector('#step-3 .next-btn');
    
    serviceCards.forEach(card => {
        card.addEventListener('click', function() {
            console.log('Service card clicked:', this.dataset.serviceId);
            
            // Remove previous selection
            serviceCards.forEach(c => {
                c.classList.remove('selected');
                c.style.borderColor = '#e0e0e0';
                c.style.background = 'white';
            });
            
            // Select current
            this.classList.add('selected');
            this.style.borderColor = '#0052A3';
            this.style.background = '#f8f9fa';
            
            selectedService = this.dataset.serviceId;
            console.log('Selected service:', selectedService);
            
            // Enable next button
            if (serviceNextBtn) {
                serviceNextBtn.disabled = false;
                serviceNextBtn.style.background = '#0052A3';
                serviceNextBtn.style.cursor = 'pointer';
                serviceNextBtn.onclick = validateServiceAndContinue;
            }
        });
    });
    
    // Handle branch selection
    const branchCards = document.querySelectorAll('.branch-card');
    const branchNextBtn = document.querySelector('#step-4 .next-btn');
    
    branchCards.forEach(card => {
        card.addEventListener('click', function() {
            console.log('Branch card clicked:', this.dataset.branchId);
            
            // Remove previous selection
            branchCards.forEach(c => {
                c.classList.remove('selected');
                c.style.borderColor = '#e0e0e0';
                c.style.background = 'white';
            });
            
            // Select current
            this.classList.add('selected');
            this.style.borderColor = '#0052A3';
            this.style.background = '#f8f9fa';
            
            selectedBranch = this.dataset.branchId;
            console.log('Selected branch:', selectedBranch);
            
            // Update map
            const lat = parseFloat(this.dataset.lat);
            const lng = parseFloat(this.dataset.lng);
            
            if (map) {
                if (currentMarker) {
                    map.removeLayer(currentMarker);
                }
                
                currentMarker = L.marker([lat, lng]).addTo(map);
                map.setView([lat, lng], 14);
                
                // Show branch info
                const branchInfo = document.getElementById('branch-info');
                const branchName = document.getElementById('branch-name');
                const branchAddress = document.getElementById('branch-address');
                const branchHours = document.getElementById('branch-hours');
                
                if (branchInfo && branchName && branchAddress && branchHours) {
                    branchName.textContent = this.querySelector('h5').textContent;
                    branchAddress.innerHTML = this.querySelector('p').innerHTML;
                    branchHours.innerHTML = this.querySelectorAll('p')[1].innerHTML;
                    branchInfo.style.display = 'block';
                }
            }
            
            // Enable next button
            if (branchNextBtn) {
                branchNextBtn.disabled = false;
                branchNextBtn.style.background = '#0052A3';
                branchNextBtn.style.cursor = 'pointer';
                branchNextBtn.onclick = validateBranchAndContinue;
            }
        });
    });
    
    // Handle date/time validation
    const timeInput = document.getElementById('appointment-time');
    const dateTimeNextBtn = document.querySelector('#step-5 .next-btn');
    
    function validateDateTime() {
        const dateValue = dateInput ? dateInput.value : '';
        const timeValue = timeInput ? timeInput.value : '';
        
        if (dateValue && timeValue && dateTimeNextBtn) {
            dateTimeNextBtn.disabled = false;
            dateTimeNextBtn.style.background = '#0052A3';
            dateTimeNextBtn.style.cursor = 'pointer';
            dateTimeNextBtn.onclick = validateDateTimeAndContinue;
        } else if (dateTimeNextBtn) {
            dateTimeNextBtn.disabled = true;
            dateTimeNextBtn.style.background = '#cccccc';
            dateTimeNextBtn.style.cursor = 'not-allowed';
        }
    }
    
    if (dateInput) dateInput.addEventListener('change', validateDateTime);
    if (timeInput) timeInput.addEventListener('change', validateDateTime);
    
    // Handle form submission
    const form = document.getElementById('appointmentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = document.querySelector('.submit-btn');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
                submitBtn.disabled = true;
            }
            
            // Verificar que el token CSRF esté presente
            const csrfToken = form.querySelector('input[name="_token"]');
            if (!csrfToken || !csrfToken.value) {
                e.preventDefault();
                alert('Error de seguridad. Por favor, recarga la página e intenta nuevamente.');
                if (submitBtn) {
                    submitBtn.innerHTML = 'Generar Turno';
                    submitBtn.disabled = false;
                }
                return false;
            }
        });
        
        // Agregar manejo de errores de respuesta
        form.addEventListener('error', function(e) {
            const submitBtn = document.querySelector('.submit-btn');
            if (submitBtn) {
                submitBtn.innerHTML = 'Generar Turno';
                submitBtn.disabled = false;
            }
        });
    }
    
    console.log('Initialization complete');
});
</script>
@endpush
