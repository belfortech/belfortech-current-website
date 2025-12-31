@extends('layouts.app')

@section('meta_title', 'Dashboard Login | ' . config('app.name'))

@section('content')
<main id="auth" class="section-gap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="auth-card wow fadeInUp" data-wow-delay=".2s">
                    <h1 class="auth-title">Welcome back</h1>
                    <p class="auth-subtitle">Sign in to manage Belfor Tech's digital programs.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> Please fix the issues below.
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.perform') }}" method="POST" class="auth-form">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label" for="email">Email address</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <label class="auth-remember">
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember me
                            </label>
                            <span class="auth-link text-muted">Request access via your Belfor admin.</span>
                        </div>
                        <button class="tj-primary-btn w-100" type="submit">
                            <span class="btn-text"><span>Sign In</span></span>
                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
