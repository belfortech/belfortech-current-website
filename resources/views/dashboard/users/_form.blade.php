@php
    $user = $user ?? new \App\Models\User();
    $isEdit = $user->exists;
@endphp

<form action="{{ $action }}" method="POST" class="dashboard-form">
    @csrf
    @if(!empty($method))
        @method($method)
    @endif

    <div class="mb-4">
        <label class="form-label">Full name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
    </div>
    <div class="mb-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
    </div>
    <div class="mb-4">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
            @foreach($roleLabels as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role ?? \App\Models\User::ROLE_BLOG) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label">Password @if(!$isEdit)<span class="text-danger">*</span>@endif</label>
            <input type="password" name="password" class="form-control" @if(!$isEdit) required @endif>
            @if($isEdit)
                <small class="text-muted">Leave blank to keep the current password.</small>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" @if(!$isEdit) required @endif>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="tj-primary-btn">
            <span class="btn-text"><span>{{ $submitLabel }}</span></span>
            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
        </button>
    </div>
</form>
