@extends('dashboard.layout')

@section('dashboard-content')
    <div class="dashboard-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Team accounts</h1>
            <p class="text-muted mb-0">Invite contributors, HR partners, and project leads.</p>
        </div>
        <a href="{{ route('dashboard.users.create') }}" class="tj-primary-btn">
            <span class="btn-text"><span>Invite user</span></span>
            <span class="btn-icon"><i class="tji-plus"></i></span>
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table dashboard-table align-middle">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            <div class="text-muted small">{{ $user->email }}</div>
                        </td>
                        <td>{{ $roleLabels[$user->role] ?? ucfirst(str_replace('_', ' ', $user->role)) }}</td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="text-end d-flex justify-content-end gap-2">
                            <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('dashboard.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this account?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No accounts created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="dashboard-pagination mt-4">
        {{ $users->links() }}
    </div>
@endsection
