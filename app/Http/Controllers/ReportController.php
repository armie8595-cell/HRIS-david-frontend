<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JobPosting;
use App\Models\Applicant;
use App\Models\Interview;
use App\Models\NewHire;
use App\Models\PromotionRequest;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year  = $request->get('year', now()->year);
        $years = range(now()->year, now()->year - 4);

        // Headcount by department
        $headcountByDept = Department::withCount('employees')
            ->orderByDesc('employees_count')
            ->get();

        // Monthly new hires (current year)
        $monthlyHires = NewHire::selectRaw('MONTH(start_date) as month, COUNT(*) as total')
            ->whereYear('start_date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $hiresChartData = array_map(fn($m) => $monthlyHires[$m] ?? 0, range(1, 12));

        // Applicant pipeline funnel
        $pipeline = Applicant::selectRaw('stage, COUNT(*) as total')
            ->whereYear('created_at', $year)
            ->groupBy('stage')
            ->pluck('total', 'stage')
            ->toArray();

        // Offer letter acceptance rate
        $totalOffers    = \App\Models\OfferLetter::whereYear('created_at', $year)->count();
        $acceptedOffers = \App\Models\OfferLetter::whereYear('created_at', $year)->where('status', 'accepted')->count();
        $offerRate      = $totalOffers > 0 ? round($acceptedOffers / $totalOffers * 100) : 0;

        // Promotions by month
        $promotionsByMonth = PromotionRequest::selectRaw('MONTH(effective_date) as month, COUNT(*) as total')
            ->whereYear('effective_date', $year)
            ->where('status', 'approved')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $promotionsChartData = array_map(fn($m) => $promotionsByMonth[$m] ?? 0, range(1, 12));

        // Quick stats
        $stats = [
            'total_employees'      => User::active()->where('role', '!=', 'Super Admin')->count(),
            'open_positions'       => JobPosting::where('status', 'open')->count(),
            'applications_ytd'     => Applicant::whereYear('created_at', $year)->count(),
            'new_hires_ytd'        => NewHire::whereYear('start_date', $year)->count(),
            'promotions_ytd'       => PromotionRequest::whereYear('effective_date', $year)->where('status', 'approved')->count(),
            'offer_acceptance_rate'=> $offerRate,
        ];

        return view('reports.index', compact(
            'year', 'years', 'stats',
            'headcountByDept', 'hiresChartData',
            'pipeline', 'promotionsChartData', 'offerRate'
        ));
    }

    public function recruitmentReport(Request $request)
    {
        return redirect()->route('reports.index', ['year' => $request->get('year', now()->year), 'section' => 'recruitment']);
    }

    public function headcountReport(Request $request)
    {
        return redirect()->route('reports.index', ['year' => $request->get('year', now()->year), 'section' => 'headcount']);
    }

    public function promotionReport(Request $request)
    {
        return redirect()->route('reports.index', ['year' => $request->get('year', now()->year), 'section' => 'promotions']);
    }

    public function hiringReport(Request $request)
    {
        return redirect()->route('reports.index', ['year' => $request->get('year', now()->year), 'section' => 'hiring']);
    }
}
