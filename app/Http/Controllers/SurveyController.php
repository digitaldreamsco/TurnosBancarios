<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SurveyController extends Controller
{
    /**
     * Show survey form for a specific appointment
     */
    public function show($appointmentId)
    {
        $appointment = Appointment::with(['customer', 'service', 'branch'])
            ->findOrFail($appointmentId);

        // Check if survey already exists
        if ($appointment->survey) {
            return view('surveys.completed', compact('appointment'));
        }

        return view('surveys.form', compact('appointment'));
    }

    /**
     * Store a new survey
     */
    public function store(Request $request, $appointmentId)
    {
        $appointment = Appointment::findOrFail($appointmentId);

        // Check if survey already exists
        if ($appointment->survey) {
            return redirect()->back()->with('error', 'Esta encuesta ya ha sido completada.');
        }

        $validated = $request->validate([
            'service_rating' => 'required|integer|min:1|max:5',
            'wait_time_rating' => 'required|integer|min:1|max:5',
            'staff_rating' => 'required|integer|min:1|max:5',
            'correct_service' => 'required|boolean',
            'overall_experience' => 'required|integer|min:1|max:10',
            'would_recommend' => 'required|boolean',
            'comments' => 'nullable|string|max:1000'
        ]);

        $survey = Survey::create([
            'appointment_id' => $appointment->id,
            'customer_id' => $appointment->customer_id,
            'branch_id' => $appointment->branch_id,
            'service_id' => $appointment->service_id,
            'service_rating' => $validated['service_rating'],
            'wait_time_rating' => $validated['wait_time_rating'],
            'staff_rating' => $validated['staff_rating'],
            'correct_service' => $validated['correct_service'],
            'overall_experience' => $validated['overall_experience'],
            'would_recommend' => $validated['would_recommend'],
            'comments' => $validated['comments'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return view('surveys.thankyou', compact('appointment', 'survey'));
    }

    /**
     * Show analytics dashboard
     */
    public function analytics(Request $request)
    {
        $branch_id = $request->get('branch_id');
        $date_from = $request->get('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $date_to = $request->get('date_to', Carbon::now()->format('Y-m-d'));

        // Base query with filters
        $query = Survey::with(['branch', 'service', 'customer', 'appointment'])
            ->dateRange($date_from, $date_to);

        if ($branch_id) {
            $query->byBranch($branch_id);
        }

        // Key metrics
        $totalSurveys = $query->count();
        $averageRatings = [
            'service' => round($query->avg('service_rating'), 1),
            'wait_time' => round($query->avg('wait_time_rating'), 1),
            'staff' => round($query->avg('staff_rating'), 1),
            'overall' => round($query->avg('overall_experience'), 1)
        ];

        // Satisfaction distribution - fixed approach
        $surveysForDistribution = $query->get();
        $satisfactionCounts = [
            'Excelente' => 0,
            'Bueno' => 0,
            'Regular' => 0,
            'Malo' => 0
        ];

        foreach ($surveysForDistribution as $survey) {
            if ($survey->overall_experience >= 9) {
                $satisfactionCounts['Excelente']++;
            } elseif ($survey->overall_experience >= 7) {
                $satisfactionCounts['Bueno']++;
            } elseif ($survey->overall_experience >= 5) {
                $satisfactionCounts['Regular']++;
            } else {
                $satisfactionCounts['Malo']++;
            }
        }

        // Convert to the format expected by the view
        $satisfactionLevels = collect([
            ['level' => 'Excelente', 'count' => $satisfactionCounts['Excelente']],
            ['level' => 'Bueno', 'count' => $satisfactionCounts['Bueno']],
            ['level' => 'Regular', 'count' => $satisfactionCounts['Regular']],
            ['level' => 'Malo', 'count' => $satisfactionCounts['Malo']]
        ]);

        // Service correctness - create new query instances
        $correctQuery = Survey::dateRange($date_from, $date_to);
        $incorrectQuery = Survey::dateRange($date_from, $date_to);
        
        if ($branch_id) {
            $correctQuery->byBranch($branch_id);
            $incorrectQuery->byBranch($branch_id);
        }
        
        $serviceCorrectness = [
            'correct' => $correctQuery->where('correct_service', true)->count(),
            'incorrect' => $incorrectQuery->where('correct_service', false)->count()
        ];

        // Recommendation rate - create new query instances
        $recommendQuery = Survey::dateRange($date_from, $date_to);
        $notRecommendQuery = Survey::dateRange($date_from, $date_to);
        
        if ($branch_id) {
            $recommendQuery->byBranch($branch_id);
            $notRecommendQuery->byBranch($branch_id);
        }
        
        $recommendationRate = [
            'would_recommend' => $recommendQuery->where('would_recommend', true)->count(),
            'would_not_recommend' => $notRecommendQuery->where('would_recommend', false)->count()
        ];

        // Ratings by service - create new query
        $serviceQuery = Survey::dateRange($date_from, $date_to);
        if ($branch_id) {
            $serviceQuery->byBranch($branch_id);
        }
        
        $serviceRatings = $serviceQuery->join('services', 'surveys.service_id', '=', 'services.id')
            ->select(
                'services.name',
                DB::raw('AVG(service_rating) as service_avg'),
                DB::raw('AVG(wait_time_rating) as wait_avg'),
                DB::raw('AVG(staff_rating) as staff_avg'),
                DB::raw('COUNT(*) as total_surveys')
            )
            ->groupBy('services.id', 'services.name')
            ->get();

        // Ratings by branch - create new query
        $branchQuery = Survey::dateRange($date_from, $date_to);
        if ($branch_id) {
            $branchQuery->byBranch($branch_id);
        }
        
        $branchRatings = $branchQuery->join('branches', 'surveys.branch_id', '=', 'branches.id')
            ->select(
                'branches.name',
                DB::raw('AVG(overall_experience) as avg_rating'),
                DB::raw('COUNT(*) as total_surveys')
            )
            ->groupBy('branches.id', 'branches.name')
            ->get();

        // Daily trends - create new query
        $trendsQuery = Survey::dateRange($date_from, $date_to);
        if ($branch_id) {
            $trendsQuery->byBranch($branch_id);
        }
        
        $dailyTrends = $trendsQuery->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as surveys_count'),
            DB::raw('AVG(overall_experience) as avg_rating')
        )
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('date')
        ->get();

        // Recent comments - create new query
        $commentsQuery = Survey::with(['branch', 'service', 'customer', 'appointment'])
            ->dateRange($date_from, $date_to);
        if ($branch_id) {
            $commentsQuery->byBranch($branch_id);
        }
        
        $recentComments = $commentsQuery->whereNotNull('comments')
            ->where('comments', '!=', '')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $branches = Branch::all();

        return view('admin.analytics', compact(
            'totalSurveys',
            'averageRatings',
            'satisfactionLevels',
            'serviceCorrectness',
            'recommendationRate',
            'serviceRatings',
            'branchRatings',
            'dailyTrends',
            'recentComments',
            'branches',
            'branch_id',
            'date_from',
            'date_to'
        ));
    }

    /**
     * Quick survey for staff to fill after completing a service
     */
    public function quickSurvey($appointmentId)
    {
        $appointment = Appointment::with(['customer', 'service', 'branch'])
            ->findOrFail($appointmentId);

        // Check if survey already exists
        if ($appointment->survey) {
            return response()->json(['error' => 'Encuesta ya completada']);
        }

        return view('admin.quick-survey', compact('appointment'));
    }

    /**
     * Store quick survey from staff
     */
    public function storeQuickSurvey(Request $request, $appointmentId)
    {
        $appointment = Appointment::findOrFail($appointmentId);

        if ($appointment->survey) {
            return response()->json(['error' => 'Encuesta ya completada']);
        }

        $validated = $request->validate([
            'service_rating' => 'required|integer|min:1|max:5',
            'wait_time_rating' => 'required|integer|min:1|max:5',
            'staff_rating' => 'required|integer|min:1|max:5',
            'correct_service' => 'required|boolean',
            'overall_experience' => 'required|integer|min:1|max:10'
        ]);

        Survey::create([
            'appointment_id' => $appointment->id,
            'customer_id' => $appointment->customer_id,
            'branch_id' => $appointment->branch_id,
            'service_id' => $appointment->service_id,
            'service_rating' => $validated['service_rating'],
            'wait_time_rating' => $validated['wait_time_rating'],
            'staff_rating' => $validated['staff_rating'],
            'correct_service' => $validated['correct_service'],
            'overall_experience' => $validated['overall_experience'],
            'would_recommend' => true, // Default for staff surveys
            'comments' => 'Encuesta completada por el staff',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return response()->json(['success' => true]);
    }
}
