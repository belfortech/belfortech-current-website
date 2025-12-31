<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreManagedUserRequest;
use App\Http\Requests\Dashboard\UpdateManagedUserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('name')->paginate(20);

        return view('dashboard.users.index', [
            'users' => $users,
            'roleLabels' => $this->roleLabels(),
        ]);
    }

    public function create(): View
    {
        return view('dashboard.users.create', [
            'user' => new User(),
            'roleLabels' => $this->roleLabels(),
        ]);
    }

    public function store(StoreManagedUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('dashboard.users.index')
            ->with('status', 'User account created.');
    }

    public function edit(User $user): View
    {
        return view('dashboard.users.edit', [
            'user' => $user,
            'roleLabels' => $this->roleLabels(),
        ]);
    }

    public function update(UpdateManagedUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($user->id === $request->user()->id && $data['role'] !== User::ROLE_ADMIN) {
            return back()
                ->withErrors(['role' => 'You must keep your account as an administrator.'])
                ->withInput();
        }

        if ($user->role === User::ROLE_ADMIN && $data['role'] !== User::ROLE_ADMIN) {
            $adminCount = User::where('role', User::ROLE_ADMIN)->count();
            if ($adminCount <= 1) {
                return back()
                    ->withErrors(['role' => 'At least one administrator is required.'])
                    ->withInput();
            }
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('dashboard.users.index')
            ->with('status', 'User updated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        if ($user->role === User::ROLE_ADMIN && User::where('role', User::ROLE_ADMIN)->count() === 1) {
            return back()->withErrors(['user' => 'At least one admin account is required.']);
        }

        $user->delete();

        return redirect()
            ->route('dashboard.users.index')
            ->with('status', 'User removed.');
    }

    protected function roleLabels(): array
    {
        return [
            User::ROLE_ADMIN => 'Admin',
            User::ROLE_BLOG => 'Blog Contributor',
            User::ROLE_HR => 'HR Personnel',
            User::ROLE_PROJECT_MANAGER => 'Project Manager',
        ];
    }
}
