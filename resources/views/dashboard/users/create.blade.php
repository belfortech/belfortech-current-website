@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header mb-4">
        <h1 class="h3 mb-1">Invite teammate</h1>
        <p class="text-muted mb-0">Provision blog, HR, and portfolio access from one console.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Something’s missing.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('dashboard.users._form', [
        'action' => route('dashboard.users.store'),
        'submitLabel' => 'Create account',
        'roleLabels' => $roleLabels,
        'user' => $user,
    ])
@endsection
