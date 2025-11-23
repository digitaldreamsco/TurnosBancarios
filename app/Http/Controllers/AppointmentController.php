<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Log::info('Store method called', ['request_data' => $request->all()]);
        
        try {
            // Validar los datos
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'cedula' => 'required|string|max:20',
                'telefono' => 'required|string|max:20',
                'email' => 'required|email|max:255',
                'service_id' => 'required|exists:services,id',
                'branch_id' => 'required|exists:branches,id',
            ]);
            
            Log::info('Validation passed', ['validated_data' => $validated]);
            
            // Buscar o crear el cliente
            $customer = Customer::firstOrCreate(
                ['cedula' => $validated['cedula']],
                [
                    'nombre' => $validated['nombre'],
                    'telefono' => $validated['telefono'],
                    'email' => $validated['email'],
                ]
            );
            
            Log::info('Customer created/found', ['customer_id' => $customer->id]);
            
            // Crear la cita
            $appointment = Appointment::create([
                'customer_id' => $customer->id,
                'service_id' => $validated['service_id'],
                'branch_id' => $validated['branch_id'],
                'appointment_date' => now()->toDateString(),
                'appointment_time' => now()->toTimeString(),
                'status' => 'pending',
            ]);
            
            Log::info('Appointment created', ['appointment_id' => $appointment->id, 'turn_code' => $appointment->turn_code]);
            
            return redirect()->route('appointments.show', $appointment)
                ->with('success', 'Turno creado exitosamente');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating appointment', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Error al crear el turno: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        //
    }
}
