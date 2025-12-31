<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobApplicationController extends Controller
{
    protected array $statuses = [
        JobApplication::STATUS_APPLIED,
        JobApplication::STATUS_INTERVIEW,
        JobApplication::STATUS_REJECTED,
        JobApplication::STATUS_HIRED,
    ];

    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $applications = JobApplication::with('job')
            ->when($statusFilter, fn ($query) => $query->where('status', $statusFilter))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('dashboard.applications.index', [
            'applications' => $applications,
            'statusFilter' => $statusFilter,
            'statuses' => $this->statuses,
        ]);
    }

    public function update(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in($this->statuses)],
        ]);

        $application->update($data);

        return back()->with('status', 'Application status updated.');
    }
}
