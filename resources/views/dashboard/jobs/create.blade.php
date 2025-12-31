@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header mb-4">
        <h1 class="h3 mb-1">Create job posting</h1>
        <p class="text-muted mb-0">Share the role details across careers and newsletter placements.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Heads up!</strong> Fix the highlighted fields.
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('dashboard.jobs._form', [
        'action' => route('dashboard.jobs.store'),
        'submitLabel' => 'Publish role',
        'job' => $job,
    ])
@endsection
