<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class CareerController extends Controller
{
    public function index()
    {
        $jobs = Cache::remember('careers.jobs', now()->addMinutes(5), function () {
            $query = Job::active()
                ->orderByDesc('created_at');

            if (Schema::hasColumn((new Job())->getTable(), 'updated_at')) {
                $query->orderByDesc('updated_at');
            }

            return $query->get();
        });

        $departments = $jobs->pluck('department')->filter()->unique()->values();
        $featuredJob = $jobs->first();

        return view('careers.index', [
            'jobs' => $jobs,
            'departments' => $departments,
            'featuredJob' => $featuredJob,
        ]);
    }
}
