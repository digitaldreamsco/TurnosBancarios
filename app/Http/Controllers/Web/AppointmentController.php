<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Service;
use App\Models\Customer;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AppointmentController extends Controller
{
    public function create()
    {
        $branches = Branch::where('active', true)->orderBy('name')->get();
        $services = Service::where('active', true)->orderBy('name')->get();
        
        return view('appointments.create', compact('branches', 'services'));
    }

    public function store(Request $request)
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

        try {
            // Crear o actualizar cliente
            $customer = Customer::updateOrCreate(
                ['cedula' => $request->cedula],
                [
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'is_new_customer' => $request->boolean('is_new_customer')
                ]
            );

            // Obtener el servicio para generar el código
            $service = Service::findOrFail($request->service_id);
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

            $appointment->load(['customer', 'service', 'branch']);

            // Enviar email de confirmación
            try {
                $notificationService = new NotificationService();
                $notificationService->sendAppointmentConfirmation($appointment);
            } catch (\Exception $e) {
                // Log error but don't fail the appointment creation
                \Log::error('Failed to send confirmation email: ' . $e->getMessage());
            }

            return redirect()->route('appointments.success', $appointment->id)
                ->with('success', 'Cita creada exitosamente')
                ->with('turn_code', $turnCode);

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al crear la cita: ' . $e->getMessage());
        }
    }

    public function success($id)
    {
        $appointment = Appointment::with(['customer', 'service', 'branch'])->findOrFail($id);
        return view('appointments.success', compact('appointment'));
    }

    public function search()
    {
        return view('appointments.search');
    }

    public function find(Request $request)
    {
        $request->validate([
            'turn_code' => 'required|string'
        ]);

        $appointment = Appointment::with(['customer', 'service', 'branch'])
            ->where('turn_code', $request->turn_code)
            ->first();

        if (!$appointment) {
            return back()->with('error', 'No se encontró ningún turno con ese código.');
        }

        return view('appointments.details', compact('appointment'));
    }

    // AJAX endpoints
    public function getBranchData($id): JsonResponse
    {
        $branch = Branch::findOrFail($id);
        return response()->json($branch);
    }

    public function getTodayAppointments($branchId): JsonResponse
    {
        $appointments = Appointment::with(['customer', 'service'])
            ->where('branch_id', $branchId)
            ->whereDate('appointment_date', today())
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_time')
            ->get()
            ->groupBy('service.code');

        return response()->json($appointments);
    }
}
