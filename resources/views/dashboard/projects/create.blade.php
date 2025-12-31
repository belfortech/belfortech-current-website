@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header mb-4">
        <h1 class="h3 mb-1">Add portfolio project</h1>
        <p class="text-muted mb-0">Highlight the work that best represents Belfor Tech.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please review the details below.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('dashboard.projects._form', [
        'action' => route('dashboard.projects.store'),
        'submitLabel' => 'Publish project',
        'project' => $project,
    ])
@endsection
