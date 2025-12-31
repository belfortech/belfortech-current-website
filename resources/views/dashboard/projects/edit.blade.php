@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit portfolio project</h1>
            <p class="text-muted mb-0">Refresh copy, imagery, or deployment links.</p>
        </div>
        <form action="{{ route('dashboard.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Remove this project from the public portfolio?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger btn-sm" type="submit">Remove</button>
        </form>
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
        'action' => route('dashboard.projects.update', $project),
        'method' => 'PUT',
        'submitLabel' => 'Save project',
        'project' => $project,
    ])
@endsection
