@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Portfolio projects</h1>
            <p class="text-muted mb-0">Control every case study that powers the website.</p>
        </div>
        <a href="{{ route('dashboard.projects.create') }}" class="tj-primary-btn">
            <span class="btn-text"><span>Add project</span></span>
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
                    <th>Project</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td>
                            <strong>{{ $project->title }}</strong>
                            <div class="text-muted small">{{ $project->project_url ?? 'No public link' }}</div>
                        </td>
                        <td>{{ $project->category ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $project->status === 'published' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($project->status) }}</span>
                        </td>
                        <td>{{ $project->updated_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('dashboard.projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No case studies yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="dashboard-pagination mt-4">
        {{ $projects->links() }}
    </div>
@endsection
