<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Notifications\JobApplicationSubmitted;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class JobApplicationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'job_id' => ['required', Rule::exists('jobs', 'id')->where('status', 'open')],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'portfolio_url' => ['nullable', 'url'],
            'cover_letter' => ['nullable', 'string'],
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        /** @var Job $job */
        $job = Job::findOrFail($validated['job_id']);

        $application = JobApplication::create([
            'job_id' => $job->id,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'resume_path' => $resumePath,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'status' => JobApplication::STATUS_APPLIED,
        ]);

        Notification::route('mail', $application->email)
            ->notify(new JobApplicationSubmitted($application));

        return back()->with('status', 'Application submitted! We will reach out if your profile matches our current search.');
    }
}
