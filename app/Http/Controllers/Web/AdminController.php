<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Service;
use App\Models\Customer;
use App\Models\Configuration;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Estadísticas del día
        $today = Carbon::today();
        
        $stats = [
            'total_appointments_today' => Appointment::whereDate('appointment_date', $today)->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'completed_appointments_today' => Appointment::whereDate('appointment_date', $today)
                ->where('status', 'completed')->count(),
            'total_customers' => Customer::count(),
            'total_branches' => Branch::where('active', true)->count(),
            'total_services' => Service::where('active', true)->count(),
        ];

        // Citas recientes
        $recent_appointments = Appointment::with(['customer', 'service', 'branch'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Citas por servicio hoy
        $appointments_by_service = Appointment::with('service')
            ->whereDate('appointment_date', $today)
            ->get()
            ->groupBy('service.name')
            ->map->count();

        // Citas por sucursal hoy
        $appointments_by_branch = Appointment::with('branch')
            ->whereDate('appointment_date', $today)
            ->get()
            ->groupBy('branch.name')
            ->map->count();

        return view('admin.dashboard', compact(
            'stats', 
            'recent_appointments', 
            'appointments_by_service', 
            'appointments_by_branch'
        ));
    }

    public function appointments()
    {
        $appointments = Appointment::with(['customer', 'service', 'branch'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);

        return view('admin.appointments', compact('appointments'));
    }

    public function branches()
    {
        $branches = Branch::orderBy('name')->get();
        return view('admin.branches', compact('branches'));
    }

    public function services()
    {
        $services = Service::orderBy('name')->get();
        return view('admin.services', compact('services'));
    }

    public function configurations()
    {
        $configurations = Configuration::all()->keyBy('key');
        return view('admin.configurations', compact('configurations'));
    }

    public function updateConfigurations(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Configuration::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.configurations')
            ->with('success', 'Configuraciones actualizadas correctamente');
    }

    public function testSMTP()
    {
        try {
            $notificationService = new NotificationService();
            $result = $notificationService->testSMTPConnection();
            
            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Configuración SMTP correcta. Email de prueba enviado.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Error en la configuración SMTP. Verifique los datos.'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al probar SMTP: ' . $e->getMessage()
            ]);
        }
    }

    public function queue()
    {
        $branches = Branch::where('active', true)->orderBy('name')->get();
        return view('admin.queue', compact('branches'));
    }

    public function staff()
    {
        $branches = Branch::where('active', true)->orderBy('name')->get();
        
        // Statistics for today
        $today = Carbon::today();
        $stats = [
            'total_today' => Appointment::whereDate('appointment_date', $today)->count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'completed' => Appointment::whereDate('appointment_date', $today)
                ->where('status', 'completed')->count(),
            'active_branches' => Branch::where('active', true)->count(),
        ];
        
        return view('admin.staff', compact('branches', 'stats'));
    }

    public function manual()
    {
        return view('admin.manual');
    }
}
