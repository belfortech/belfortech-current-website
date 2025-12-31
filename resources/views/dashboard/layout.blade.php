@php
    use App\Models\User;
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@push('styles')
    <style>
        .dashboard-shell {
            min-height: 70vh;
        }

        .dashboard-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 30px 80px rgba(3, 18, 23, 0.1);
        }

        .dashboard-sidebar {
            background: #051c1a;
            border-radius: 24px;
            padding: 32px;
            color: #f2f7f6;
            height: 100%;
        }

        .dashboard-sidebar a {
            color: inherit;
            text-decoration: none;
        }

        .dashboard-nav {
            list-style: none;
            padding: 0;
            margin: 24px 0 0 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .dashboard-nav li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            font-weight: 600;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .dashboard-nav li a.active {
            background: #0fe2b7;
            color: #03221f;
            transform: translateX(6px);
        }

        .dashboard-topbar form button {
            border: 0;
            background: #03221f;
            color: #fff;
            padding: 10px 20px;
            border-radius: 999px;
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .dashboard-card,
            .dashboard-sidebar {
                border-radius: 16px;
                padding: 24px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        /** @var User $currentUser */
        $currentUser = auth()->user();
        $roleLabels = [
            User::ROLE_ADMIN => 'Admin',
            User::ROLE_BLOG => 'Blog Contributor',
            User::ROLE_HR => 'HR Personnel',
            User::ROLE_PROJECT_MANAGER => 'Project Manager',
        ];
        $navLinks = [
            [
                'label' => 'Overview',
                'route' => 'dashboard.overview',
                'icon' => 'tji-grid',
                'visible' => true,
                'active_pattern' => 'dashboard.overview',
            ],
            [
                'label' => 'Blog Posts',
                'route' => 'dashboard.posts.index',
                'icon' => 'tji-news',
                'visible' => $currentUser->hasRole(User::ROLE_ADMIN, User::ROLE_BLOG),
                'active_pattern' => 'dashboard.posts.',
            ],
            [
                'label' => 'Job Postings',
                'route' => 'dashboard.jobs.index',
                'icon' => 'tji-briefcase',
                'visible' => $currentUser->hasRole(User::ROLE_ADMIN, User::ROLE_HR),
                'active_pattern' => 'dashboard.jobs.',
            ],
            [
                'label' => 'Applications',
                'route' => 'dashboard.applications.index',
                'icon' => 'tji-user',
                'visible' => $currentUser->hasRole(User::ROLE_ADMIN, User::ROLE_HR),
                'active_pattern' => 'dashboard.applications.',
            ],
            [
                'label' => 'Portfolio',
                'route' => 'dashboard.projects.index',
                'icon' => 'tji-layer',
                'visible' => $currentUser->hasRole(User::ROLE_ADMIN, User::ROLE_PROJECT_MANAGER),
                'active_pattern' => 'dashboard.projects.',
            ],
            [
                'label' => 'Team Accounts',
                'route' => 'dashboard.users.index',
                'icon' => 'tji-users',
                'visible' => $currentUser->isAdmin(),
                'active_pattern' => 'dashboard.users.',
            ],
        ];
        $currentRoute = Route::currentRouteName();
    @endphp

    <main class="dashboard-shell section-gap">
        <div class="container">
            <div class="row">
                <aside class="col-lg-3 mb-4 mb-lg-0">
                    <div class="dashboard-sidebar">
                        <div class="mb-4">
                            <div class="text-uppercase small text-white-50">Signed in as</div>
                            <h5 class="mb-1">{{ $currentUser->name }}</h5>
                            <span class="badge bg-light text-dark">
                                {{ $roleLabels[$currentUser->role] ?? Str::title(str_replace('_', ' ', $currentUser->role)) }}
                            </span>
                        </div>
                        <nav>
                            <ul class="dashboard-nav">
                                @foreach ($navLinks as $link)
                                    @continue(! $link['visible'])
                                    @php
                                        $pattern = $link['active_pattern'] ?? $link['route'];
                                        $isActive = Str::startsWith($currentRoute, $pattern);
                                    @endphp
                                    <li>
                                        <a href="{{ route($link['route']) }}" class="{{ $isActive ? 'active' : '' }}">
                                            <i class="{{ $link['icon'] }}"></i>
                                            <span>{{ $link['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>
                </aside>
                <section class="col-lg-9">
                    <div class="dashboard-card">
                        <div class="dashboard-topbar d-flex flex-wrap justify-content-between align-items-center mb-4">
                            <div>
                                <small class="text-muted">Account</small>
                                <div class="fw-semibold">{{ $currentUser->email }}</div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit">Sign out</button>
                            </form>
                        </div>
                        @yield('dashboard-content')
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection
