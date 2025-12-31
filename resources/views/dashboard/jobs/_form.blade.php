@php($job = $job ?? new \App\Models\Job())

<form action="{{ $action }}" method="POST" class="dashboard-form">
    @csrf
    @if(!empty($method))
        @method($method)
    @endif

    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label">Role title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $job->title) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Department</label>
            <input type="text" name="department" class="form-control" value="{{ old('department', $job->department) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $job->location ?? 'Remote') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Employment type</label>
            <input type="text" name="employment_type" class="form-control" value="{{ old('employment_type', $job->employment_type ?? 'Full-time') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Experience level</label>
            <input type="text" name="experience_level" class="form-control" value="{{ old('experience_level', $job->experience_level) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Salary range</label>
            <input type="text" name="salary_range" class="form-control" value="{{ old('salary_range', $job->salary_range) }}" placeholder="KES 350k – 450k">
        </div>
        <div class="col-md-6">
            <label class="form-label">Application email</label>
            <input type="email" name="application_email" class="form-control" value="{{ old('application_email', $job->application_email ?? 'careers@belfortech.dev') }}">
        </div>
    </div>

    <div class="form-check form-switch my-4">
        <input class="form-check-input" type="checkbox" role="switch" id="job-remote" name="is_remote" value="1" @checked(old('is_remote', $job->is_remote))>
        <label class="form-check-label" for="job-remote">Remote-friendly role</label>
    </div>

    <div class="mb-4">
        <label class="form-label">Summary</label>
        <textarea name="summary" class="form-control" rows="3">{{ old('summary', $job->summary) }}</textarea>
    </div>
    <div class="mb-4">
        <label class="form-label">Full description</label>
        <textarea name="description" class="form-control" rows="6">{{ old('description', $job->description) }}</textarea>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <label class="form-label">Responsibilities (one per line)</label>
            <textarea name="responsibilities" class="form-control" rows="6">{{ old('responsibilities', isset($job->responsibilities) ? implode("\n", (array) $job->responsibilities) : '') }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Requirements</label>
            <textarea name="requirements" class="form-control" rows="6">{{ old('requirements', isset($job->requirements) ? implode("\n", (array) $job->requirements) : '') }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Benefits</label>
            <textarea name="benefits" class="form-control" rows="6">{{ old('benefits', isset($job->benefits) ? implode("\n", (array) $job->benefits) : '') }}</textarea>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="open" @selected(old('status', $job->status ?? 'open') === 'open')>Open</option>
                <option value="closed" @selected(old('status', $job->status ?? 'open') === 'closed')>Closed</option>
            </select>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="{{ route('dashboard.jobs.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="tj-primary-btn">
            <span class="btn-text"><span>{{ $submitLabel }}</span></span>
            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
        </button>
    </div>
</form>
