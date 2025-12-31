@php use Illuminate\Support\Str; @endphp

@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Talent pipeline</h1>
            <p class="text-muted mb-0">Review every application flowing through Belfor Careers.</p>
        </div>
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="text-muted small mb-0">Filter</label>
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected($statusFilter === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            @if($statusFilter)
                <a href="{{ route('dashboard.applications.index') }}" class="btn btn-sm btn-link">Reset</a>
            @endif
        </form>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table dashboard-table align-middle">
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Assets</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $application)
                    <tr>
                        <td>
                            <strong>{{ $application->full_name }}</strong>
                            <div class="text-muted small">{{ $application->email }} @if($application->phone) · {{ $application->phone }} @endif</div>
                        </td>
                        <td>{{ $application->job?->title ?? 'Removed role' }}</td>
                        <td style="width: 200px;">
                            <form action="{{ route('dashboard.applications.update', $application) }}" method="POST" class="d-flex gap-2 align-items-center">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" @selected($application->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                @if($application->resume_path)
                                    <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank" class="small">Resume</a>
                                @endif
                                @if($application->portfolio_url)
                                    <a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener" class="small">Portfolio</a>
                                @endif
                                @if($application->cover_letter)
                                    <span class="text-muted small" title="{{ Str::limit($application->cover_letter, 120) }}">Cover letter included</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $application->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No applications yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="dashboard-pagination mt-4">
        {{ $applications->links() }}
    </div>
@endsection
