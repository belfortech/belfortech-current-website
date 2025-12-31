@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-1">Edit job posting</h1>
            <p class="text-muted mb-0">Keep the listing aligned with the hiring plan.</p>
        </div>
        <form action="{{ route('dashboard.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Archive this role?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">Archive</button>
        </form>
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
        'action' => route('dashboard.jobs.update', $job),
        'method' => 'PUT',
        'submitLabel' => 'Save job',
        'job' => $job,
    ])
@endsection
