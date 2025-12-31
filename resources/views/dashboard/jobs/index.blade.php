@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Job postings</h1>
            <p class="text-muted mb-0">Manage every role that appears on the careers page.</p>
        </div>
        <a href="{{ route('dashboard.jobs.create') }}" class="tj-primary-btn">
            <span class="btn-text"><span>New role</span></span>
            <span class="btn-icon"><i class="tji-plus"></i></span>
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table dashboard-table align-middle">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                    <tr>
                        <td>
                            <strong>{{ $job->title }}</strong>
                            <div class="text-muted small">{{ $job->location }}</div>
                        </td>
                        <td>{{ $job->department ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $job->status === 'open' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($job->status) }}</span>
                        </td>
                        <td>{{ $job->updated_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('dashboard.jobs.edit', $job) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No roles posted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="dashboard-pagination mt-4">
        {{ $jobs->links() }}
    </div>
@endsection
