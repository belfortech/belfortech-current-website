<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AiInquiry;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\PortfolioProject;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'posts' => Post::count(),
            'jobs' => Job::count(),
            'applications' => JobApplication::count(),
            'projects' => PortfolioProject::count(),
        ];

        return view('dashboard.index', [
            'stats' => $stats,
            'latestPosts' => Post::orderByDesc('created_at')->limit(5)->get(),
            'openJobs' => Job::orderByDesc('created_at')->limit(5)->get(),
            'recentApplications' => JobApplication::with('job')->orderByDesc('created_at')->limit(5)->get(),
            'recentProjects' => PortfolioProject::orderByDesc('updated_at')->limit(5)->get(),
            'recentInquiries' => AiInquiry::orderByDesc('created_at')->limit(5)->get(),
            'faqTrends' => AiInquiry::select([
                    'hash',
                    DB::raw('MAX(question) as question'),
                    DB::raw('COUNT(*) as hits'),
                    DB::raw('MAX(created_at) as last_seen'),
                ])
                ->groupBy('hash')
                ->orderByDesc('hits')
                ->limit(5)
                ->get(),
        ]);
    }
}
