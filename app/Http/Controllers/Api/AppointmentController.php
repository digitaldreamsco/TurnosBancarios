<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Branch;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Appointment::with(['customer', 'service', 'branch']);

        // Filtrar por fecha si se proporciona
        if ($request->has('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        // Filtrar por sucursal si se proporciona
        if ($request->has('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filtrar por estado si se proporciona
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'cedula' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'service_id' => 'required|exists:services,id',
            'branch_id' => 'required|exists:branches,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'is_new_customer' => 'boolean'
        ]);

        // Buscar o crear cliente
        $customer = Customer::firstOrCreate(
            ['cedula' => $request->cedula],
            [
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'is_new_customer' => $request->is_new_customer ?? false
            ]
        );

        // Si el cliente ya existe, actualizar datos si es necesario
        if (!$customer->wasRecentlyCreated) {
            $customer->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email
            ]);
        }

        // Obtener el servicio para generar el código
        $service = Service::find($request->service_id);
        $turnCode = Appointment::generateTurnCode($service->code);

        // Crear la cita
        $appointment = Appointment::create([
            'customer_id' => $customer->id,
            'service_id' => $request->service_id,
            'branch_id' => $request->branch_id,
            'turn_code' => $turnCode,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending'
        ]);

        // Cargar las relaciones para la respuesta
        $appointment->load(['customer', 'service', 'branch']);

        return response()->json([
            'success' => true,
            'message' => 'Cita creada exitosamente',
            'data' => $appointment
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $appointment = Appointment::with(['customer', 'service', 'branch'])->find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Cita no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $appointment
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Cita no encontrada'
            ], 404);
        }

        $request->validate([
            'appointment_date' => 'date|after_or_equal:today',
            'appointment_time' => 'date_format:H:i',
            'status' => 'in:pending,confirmed,completed,cancelled'
        ]);

        $oldStatus = $appointment->status;

        $appointment->update($request->only([
            'appointment_date',
            'appointment_time',
            'status'
        ]));

        // Enviar notificación si cambió el estado
        if ($request->has('status') && $oldStatus !== $request->status) {
            try {
                $notificationService = new NotificationService();
                $notificationService->sendStatusChangeNotification($appointment, $oldStatus, $request->status);
            } catch (\Exception $e) {
                \Log::error('Failed to send status change notification: ' . $e->getMessage());
            }
        }

        $appointment->load(['customer', 'service', 'branch']);

        return response()->json([
            'success' => true,
            'message' => 'Cita actualizada exitosamente',
            'data' => $appointment
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Cita no encontrada'
            ], 404);
        }

        // Cancelar en lugar de eliminar
        $appointment->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Cita cancelada exitosamente'
        ]);
    }

    /**
     * Buscar cita por código de turno
     */
    public function findByTurnCode(string $turnCode): JsonResponse
    {
        $appointment = Appointment::with(['customer', 'service', 'branch'])
            ->where('turn_code', $turnCode)
            ->whereDate('appointment_date', today())
            ->first();

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Turno no encontrado para hoy'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $appointment
        ]);
    }

    /**
     * Obtener turnos para hoy por sucursal
     */
    public function todayByBranch(string $branchId): JsonResponse
    {
        $appointments = Appointment::with(['customer', 'service'])
            ->where('branch_id', $branchId)
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get()
            ->groupBy('service.code');

        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }
}
