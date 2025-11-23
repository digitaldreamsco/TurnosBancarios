<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_branches' => Branch::where('active', true)->count(),
            'total_services' => Service::where('active', true)->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count()
        ];

        $recent_appointments = Appointment::with(['customer', 'service', 'branch'])
            ->whereDate('appointment_date', today())
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('home', compact('stats', 'recent_appointments'));
    }
}
