<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreJobRequest;
use App\Http\Requests\Dashboard\UpdateJobRequest;
use App\Models\Job;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function index(): View
    {
        $jobs = Job::orderByDesc('created_at')->paginate(15);

        return view('dashboard.jobs.index', [
            'jobs' => $jobs,
        ]);
    }

    public function create(): View
    {
        return view('dashboard.jobs.create', [
            'job' => new Job(),
        ]);
    }

    public function store(StoreJobRequest $request): RedirectResponse
    {
        $data = $this->preparePayload($request->validated());
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);

        Job::create($data);

        return redirect()
            ->route('dashboard.jobs.index')
            ->with('status', 'Job posted successfully.');
    }

    public function edit(Job $job): View
    {
        return view('dashboard.jobs.edit', [
            'job' => $job,
        ]);
    }

    public function update(UpdateJobRequest $request, Job $job): RedirectResponse
    {
        $data = $this->preparePayload($request->validated());

        if ($job->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);
        }

        $job->update($data);

        return redirect()
            ->route('dashboard.jobs.index')
            ->with('status', 'Job updated successfully.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $job->delete();

        return redirect()
            ->route('dashboard.jobs.index')
            ->with('status', 'Job archived.');
    }

    protected function preparePayload(array $data): array
    {
        $data['is_remote'] = (bool) Arr::get($data, 'is_remote', false);

        foreach (['responsibilities', 'requirements', 'benefits'] as $field) {
            $lines = collect(preg_split('/\r\n|\r|\n/', (string) Arr::get($data, $field, '')))
                ->map(static fn (string $line) => trim($line))
                ->filter()
                ->values()
                ->all();

            $data[$field] = ! empty($lines) ? $lines : null;
        }

        return $data;
    }
}
