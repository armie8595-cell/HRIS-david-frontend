<?php

// File: app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Department;
use App\Models\Interview;
use App\Models\JobPosting;
use App\Models\PromotionRequest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ----- Stats -----
        $totalEmployees  = User::active()->where('role', '!=', 'Super Admin')->count();
        $openJobPostings = JobPosting::open()->count();
        $pendingApplicants = Applicant::whereIn('stage', ['applied', 'screening'])->count();
        $promotionsThisYear = PromotionRequest::where('status', 'approved')
            ->whereYear('approval_date', now()->year)
            ->count();

        // ----- Recent Applications -----
        $recentApplications = Applicant::with('jobPosting')
            ->latest()
            ->take(6)
            ->get();

        // ----- Upcoming Interviews -----
        $upcomingInterviews = Interview::with(['applicant', 'jobPosting'])
            ->where('status', 'scheduled')
            ->where('scheduled_date', '>=', today())
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->take(5)
            ->get();

        // ----- Headcount by Department -----
        $departments = Department::withCount(['employees as employee_count' => function ($q) {
            $q->where('status', 'active');
        }])->active()->orderByDesc('employee_count')->get();

        // ----- Hiring Pipeline Funnel -----
        $stages = ['applied', 'screening', 'shortlisted', 'interview', 'assessment', 'offer', 'hired'];
        $pipeline = [];
        foreach ($stages as $stage) {
            $pipeline[$stage] = Applicant::where('stage', $stage)->count();
        }

        // ----- Recent Activities -----
        $recentHires = Applicant::where('stage', 'hired')->latest()->take(5)->with('jobPosting')->get();

        return view('dashboard.index', compact(
            'totalEmployees',
            'openJobPostings',
            'pendingApplicants',
            'promotionsThisYear',
            'recentApplications',
            'upcomingInterviews',
            'departments',
            'pipeline',
            'recentHires'
        ));
    }
}
