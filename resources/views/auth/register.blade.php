@extends('layouts.app')

@section('meta_title', 'Create Blog Account | ' . config('app.name'))

@section('content')
<main id="auth" class="section-gap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="auth-card wow fadeInUp" data-wow-delay=".2s">
                    <h1 class="auth-title">Access by invitation only</h1>
                    <p class="auth-subtitle">Self-registration is disabled. Ask your Belfor Tech admin to create an account for you.</p>

                    <div class="alert alert-info">
                        <p class="mb-1">We currently provision three contributor profiles:</p>
                        <ul class="mb-2">
                            <li>Blog contributors – publish articles & news.</li>
                            <li>HR personnel – manage job postings & applicants.</li>
                            <li>Project managers – curate portfolio case studies.</li>
                        </ul>
                        <p class="mb-0">Email <a href="mailto:info@belfortech.dev">info@belfortech.dev</a> to request access.</p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span>Have credentials already?</span>
                        <a class="auth-link" href="{{ route('login') }}">Sign in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
