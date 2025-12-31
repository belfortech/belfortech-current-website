@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header mb-4">
        <h1 class="h3 mb-1">Edit teammate</h1>
        <p class="text-muted mb-0">Update access, reset passwords, or change roles.</p>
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
        'action' => route('dashboard.users.update', $user),
        'method' => 'PUT',
        'submitLabel' => 'Save changes',
        'roleLabels' => $roleLabels,
        'user' => $user,
    ])
@endsection
