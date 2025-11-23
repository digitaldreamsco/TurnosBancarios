<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Tenant;
use App\Models\User;

class SuperAdminController extends Controller
{
    /**
     * Dashboard principal
     */
    public function dashboard()
    {
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('status', 'active')->count(),
            'trial_tenants' => Tenant::where('status', 'trial')->count(),
            'suspended_tenants' => Tenant::where('status', 'suspended')->count(),
        ];

        $recentTenants = Tenant::latest()->take(10)->get();

        return view('superadmin.dashboard', compact('stats', 'recentTenants'));
    }

    /**
     * Listar todos los tenants
     */
    public function tenants()
    {
        $tenants = Tenant::withCount(['tenantSettings'])->paginate(20);
        return view('superadmin.tenants.index', compact('tenants'));
    }

    /**
     * Mostrar formulario para crear tenant
     */
    public function createTenant()
    {
        return view('superadmin.tenants.create');
    }

    /**
     * Crear nuevo tenant
     */
    public function storeTenant(Request $request)
    {
        $request->validate([
            'subdomain' => 'required|alpha_dash|unique:tenants,subdomain',
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'plan' => 'required|in:basic,premium,enterprise',
            'status' => 'required|in:active,trial,suspended,cancelled',
            'database_name' => 'required|alpha_dash|unique:tenants,database_name',
        ]);

        $tenant = Tenant::create([
            'subdomain' => $request->subdomain,
            'name' => $request->name,
            'database_name' => $request->database_name,
            'database_host' => env('DB_HOST', '127.0.0.1'),
            'database_port' => env('DB_PORT', '3306'),
            'database_username' => env('DB_USERNAME', 'root'),
            'database_password' => env('DB_PASSWORD', ''),
            'plan' => $request->plan,
            'status' => $request->status,
            'trial_ends_at' => $request->status === 'trial' ? now()->addDays(30) : null,
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('tenants/logos', 'public');
            $tenant->update(['logo' => $logoPath]);
        }

        // Crear base de datos y ejecutar migraciones
        $tenant->createDatabase();
        $tenant->runMigrations();
        $tenant->runSeeders();

        return redirect()->route('superadmin.tenants')->with('success', 'Tenant creado exitosamente');
    }

    /**
     * Editar tenant
     */
    public function editTenant(Tenant $tenant)
    {
        return view('superadmin.tenants.edit', compact('tenant'));
    }

    /**
     * Actualizar tenant
     */
    public function updateTenant(Request $request, Tenant $tenant)
    {
        $request->validate([
            'subdomain' => 'required|alpha_dash|unique:tenants,subdomain,' . $tenant->id,
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'plan' => 'required|in:basic,premium,enterprise',
            'status' => 'required|in:active,trial,suspended,cancelled',
        ]);

        $tenant->update([
            'subdomain' => $request->subdomain,
            'name' => $request->name,
            'plan' => $request->plan,
            'status' => $request->status,
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('tenants/logos', 'public');
            $tenant->update(['logo' => $logoPath]);
        }

        return redirect()->route('superadmin.tenants')->with('success', 'Tenant actualizado exitosamente');
    }

    /**
     * Eliminar tenant
     */
    public function destroyTenant(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('superadmin.tenants')->with('success', 'Tenant eliminado exitosamente');
    }

    /**
     * Ver detalles de un tenant
     */
    public function showTenant(Tenant $tenant)
    {
        $tenant->load('tenantSettings');
        
        // Obtener estadísticas del tenant
        $tenant->configure();
        
        $stats = [
            'total_users' => User::on('tenant')->count(),
            'total_appointments' => \App\Models\Appointment::on('tenant')->count(),
            'total_branches' => \App\Models\Branch::on('tenant')->count(),
            'total_services' => \App\Models\Service::on('tenant')->count(),
        ];

        return view('superadmin.tenants.show', compact('tenant', 'stats'));
    }

    /**
     * Suspender tenant
     */
    public function suspendTenant(Tenant $tenant)
    {
        $tenant->update(['status' => 'suspended']);
        return back()->with('success', 'Tenant suspendido');
    }

    /**
     * Activar tenant
     */
    public function activateTenant(Tenant $tenant)
    {
        $tenant->update(['status' => 'active']);
        return back()->with('success', 'Tenant activado');
    }

    /**
     * Configuración global del sistema
     */
    public function settings()
    {
        return view('superadmin.settings');
    }

    /**
     * Estadísticas generales
     */
    public function analytics()
    {
        $data = [
            'tenants_by_plan' => Tenant::selectRaw('plan, count(*) as count')
                ->groupBy('plan')
                ->get(),
            'tenants_by_status' => Tenant::selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->get(),
            'recent_signups' => Tenant::whereDate('created_at', '>=', now()->subDays(30))
                ->count(),
        ];

        return view('superadmin.analytics', compact('data'));
    }
}
