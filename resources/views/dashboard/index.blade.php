@php
    use App\Models\User;
    $user = auth()->user();
    $canManagePosts = $user->hasRole(User::ROLE_ADMIN, User::ROLE_BLOG);
    $canManageJobs = $user->hasRole(User::ROLE_ADMIN, User::ROLE_HR);
    $canManageProjects = $user->hasRole(User::ROLE_ADMIN, User::ROLE_PROJECT_MANAGER);
@endphp

@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header mb-4">
        <h1 class="h3 mb-1">Admin control center</h1>
        <p class="text-muted mb-0">Monitor content, careers, and portfolio programs in one place.</p>
    </div>

    <div class="row g-4">
        @if($canManagePosts)
            <div class="col-sm-6 col-xl-3">
                <div class="p-4 rounded-4 border bg-light h-100">
                    <small class="text-uppercase text-muted">Blog posts</small>
                    <h2 class="mt-2">{{ number_format($stats['posts']) }}</h2>
                    <a href="{{ route('dashboard.posts.index') }}" class="small fw-semibold text-decoration-none">Manage posts →</a>
                </div>
            </div>
        @endif
        @if($canManageJobs)
            <div class="col-sm-6 col-xl-3">
                <div class="p-4 rounded-4 border bg-light h-100">
                    <small class="text-uppercase text-muted">Open roles</small>
                    <h2 class="mt-2">{{ number_format($stats['jobs']) }}</h2>
                    <a href="{{ route('dashboard.jobs.index') }}" class="small fw-semibold text-decoration-none">Manage jobs →</a>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="p-4 rounded-4 border bg-light h-100">
                    <small class="text-uppercase text-muted">Applications</small>
                    <h2 class="mt-2">{{ number_format($stats['applications']) }}</h2>
                    <a href="{{ route('dashboard.applications.index') }}" class="small fw-semibold text-decoration-none">Review pipeline →</a>
                </div>
            </div>
        @endif
        @if($canManageProjects)
            <div class="col-sm-6 col-xl-3">
                <div class="p-4 rounded-4 border bg-light h-100">
                    <small class="text-uppercase text-muted">Case studies</small>
                    <h2 class="mt-2">{{ number_format($stats['projects']) }}</h2>
                    <a href="{{ route('dashboard.projects.index') }}" class="small fw-semibold text-decoration-none">Curate portfolio →</a>
                </div>
            </div>
        @endif
    </div>

    <div class="row g-4 mt-3">
        @if($canManagePosts)
        <div class="col-lg-6">
            <div class="border rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Latest posts</h2>
                    <a href="{{ route('dashboard.posts.create') }}" class="small fw-semibold text-decoration-none">New post</a>
                </div>
                <ul class="list-unstyled mb-0">
                    @forelse($latestPosts as $post)
                        <li class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold">{{ $post->title }}</div>
                            <small class="text-muted">{{ $post->updated_at->format('M d, Y') }} · {{ ucfirst($post->status) }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No posts yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        </div>
        @endif
        @if($canManageJobs)
        <div class="col-lg-6">
            <div class="border rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Open roles</h2>
                    <a href="{{ route('dashboard.jobs.create') }}" class="small fw-semibold text-decoration-none">New role</a>
                </div>
                <ul class="list-unstyled mb-0">
                    @forelse($openJobs as $job)
                        <li class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold">{{ $job->title }}</div>
                            <small class="text-muted">{{ $job->department ?? '—' }} · {{ $job->status }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No roles published.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        @endif
    </div>

    @if($canManageJobs || $canManageProjects)
    <div class="row g-4 mt-3">
        @if($canManageJobs)
        <div class="col-lg-6">
            <div class="border rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Recent applications</h2>
                    <a href="{{ route('dashboard.applications.index') }}" class="small fw-semibold text-decoration-none">View all</a>
                </div>
                <ul class="list-unstyled mb-0">
                    @forelse($recentApplications as $application)
                        <li class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold">{{ $application->full_name }}</div>
                            <small class="text-muted">{{ $application->job?->title ?? 'Unknown role' }} · {{ ucfirst($application->status) }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No applications yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        </div>
        @endif
        @if($canManageProjects)
        <div class="col-lg-6">
            <div class="border rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Portfolio updates</h2>
                    <a href="{{ route('dashboard.projects.create') }}" class="small fw-semibold text-decoration-none">Add project</a>
                </div>
                <ul class="list-unstyled mb-0">
                    @forelse($recentProjects as $project)
                        <li class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold">{{ $project->title }}</div>
                            <small class="text-muted">{{ $project->category ?? 'Case study' }} · {{ ucfirst($project->status) }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No portfolio entries yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        @endif
    </div>
    @endif

    @if($user->isAdmin())
    <div class="row g-4 mt-3">
        <div class="col-lg-6">
            <div class="border rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">AI FAQ trends</h2>
                    <span class="badge bg-dark-subtle text-dark">Last 5 insights</span>
                </div>
                <ul class="list-unstyled mb-0">
                    @forelse($faqTrends as $trend)
                        <li class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold">{{ $trend->question }}</div>
                            <small class="text-muted">
                                Asked {{ $trend->hits }} {{ \Illuminate\Support\Str::plural('time', $trend->hits) }}
                                · Last seen {{ \Illuminate\Support\Carbon::parse($trend->last_seen)->diffForHumans() }}
                            </small>
                        </li>
                    @empty
                        <li class="text-muted">No AI inquiries recorded yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="border rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Recent AI inquiries</h2>
                    <span class="badge bg-dark-subtle text-dark">Live feed</span>
                </div>
                <ul class="list-unstyled mb-0">
                    @forelse($recentInquiries as $inquiry)
                        <li class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold">{{ $inquiry->question }}</div>
                            <small class="text-muted">{{ $inquiry->created_at->diffForHumans() }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No inquiries just yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    @endif
@endsection
