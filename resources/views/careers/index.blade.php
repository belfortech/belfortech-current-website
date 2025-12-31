@extends('layouts.app')
@php use Illuminate\Support\Str; @endphp

@section('meta_title', 'Careers | Belfor Tech Consultants')
@section('meta_description', 'Join Belfor Tech Consultants. Explore openings across engineering, design, and delivery, then apply directly with your resume.')
@section('meta_image', asset('assets/images/about/about-5.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    <main id="primary" class="site-main careers-page">
        <div class="space-for-header"></div>

        <section class="tj-careers-section section-gap">
            <div class="container">
                <div class="row justify-content-between align-items-center mb-5">
                    <div class="col-lg-7">
                        <div class="sec-heading mb-0">
                            <span class="sub-title"><i class="tji-briefcase"></i>Open Positions</span>
                            <h2 class="sec-title text-anim">Grow with a distributed team building Africa’s digital Operating System.</h2>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="career-stats">
                            <div class="career-stat-single">
                                <h3>{{ $jobs->count() }}</h3>
                                <p>Roles open</p>
                            </div>
                            <div class="career-stat-single">
                                <h3>90%</h3>
                                <p>Remote teammates</p>
                            </div>
                            <div class="career-stat-single">
                                <h3>120+</h3>
                                <p>Platforms shipped</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse ($jobs as $job)
                        <div class="col-xl-4 col-lg-6">
                            <div class="tj-careers wow fadeInUp" data-wow-delay=".1s">
                                <div class="tj-careers-icon mb-30">
                                    <i class="tji-briefcase"></i>
                                </div>
                                <div class="tj-careers-tag">
                                    <span>{{ $job->department ?? 'General' }}</span>
                                    <span>{{ $job->employment_type }}</span>
                                </div>
                                <h4 class="tj-careers-title">
                                    {{ $job->title }}
                                </h4>
                                <div class="tj-careers-meta">
                                    <span><i class="tji-location-dot"></i>{{ $job->location }}</span>
                                    @if ($job->salary_range)
                                        <span><i class="tji-sack-dollar"></i>{{ $job->salary_range }}</span>
                                    @endif
                                </div>
                                <p class="career-summary">{{ Str::limit($job->summary ?? $job->description, 150) }}</p>
                                <ul class="tj-careers-list">
                                    @foreach (collect($job->responsibilities)->take(3) as $responsibility)
                                        <li><i class="tji-circle-check"></i>{{ $responsibility }}</li>
                                    @endforeach
                                </ul>
                                @php
                                    $jobDetailsPayload = [
                                        'id' => $job->id,
                                        'title' => $job->title,
                                        'department' => $job->department ?? 'General',
                                        'employment_type' => $job->employment_type,
                                        'location' => $job->location,
                                        'salary' => $job->salary_range,
                                        'responsibilities' => collect($job->responsibilities)->filter()->values()->all(),
                                        'requirements' => collect($job->requirements)->filter()->values()->all(),
                                        'benefits' => collect($job->benefits)->filter()->values()->all(),
                                    ];
                                @endphp
                                <div class="tj-careers-bottom">
                                    <button class="tj-careers-btn apply-trigger"
                                        data-job-id="{{ $job->id }}"
                                        data-job-title="{{ $job->title }}">
                                        Apply now
                                    </button>
                                    <button class="text-btn job-details-trigger"
                                        type="button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#jobDetailsModal"
                                        data-job='@json($jobDetailsPayload)'
                                        data-description-target="#job-description-{{ $job->id }}">
                                        <span class="btn-text"><span>View details</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </button>
                                </div>
                                <div id="job-description-{{ $job->id }}" class="d-none job-description-content">
                                    {!! $job->description ? nl2br(e($job->description)) : '' !!}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-state text-center">
                                <h4>No open roles right now</h4>
                                <p>We hire in waves. Drop your resume anyway—we’ll reach out when the right role opens up.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <div class="modal fade job-details-modal" id="jobDetailsModal" tabindex="-1"
            aria-labelledby="jobDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header align-items-start">
                        <div>
                            <p class="text-uppercase text-muted small mb-1" data-field="department">Department</p>
                            <h5 class="modal-title" id="jobDetailsModalLabel" data-field="title">Role details</h5>
                            <p class="mb-0 text-muted small" data-field="meta"></p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="job-details-description mb-4" data-field="description"></div>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <h6 class="fw-semibold">Responsibilities</h6>
                                <ul class="list-unstyled small mb-0" data-field="responsibilities"></ul>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold">Requirements</h6>
                                <ul class="list-unstyled small mb-0" data-field="requirements"></ul>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-semibold">Benefits</h6>
                                <ul class="list-unstyled small mb-0" data-field="benefits"></ul>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="tj-primary-btn btn-dark apply-trigger"
                            data-job-id=""
                            data-job-title=""
                            data-bs-dismiss="modal">
                            <span class="btn-text"><span>Apply now</span></span>
                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <section id="apply" class="tj-careers-section section-gap bg-light">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-lg-5">
                        <div class="sec-heading">
                            <span class="sub-title"><i class="tji-envelope"></i>Apply Today</span>
                            <h2 class="sec-title text-anim">Tell us about you. Attach your resume, highlight your wins, and we’ll take it from here.</h2>
                            <p>Once shortlisted for interviews, you’ll receive an email notification with scheduling details. We review every profile.</p>
                            <div class="career-feature-list">
                                <p><i class="tji-circle-check"></i>Remote-first, async-friendly workflows.</p>
                                <p><i class="tji-circle-check"></i>Quarterly learning stipends & coaching.</p>
                                <p><i class="tji-circle-check"></i>Ownership of outcomes, not just tasks.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="tj-careers-form">
                            @if (session('status'))
                                <div class="alert alert-success">{{ session('status') }}</div>
                            @endif
                            <form method="POST" action="{{ route('careers.apply') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Role</label>
                                        <select name="job_id" id="jobSelect" class="form-select @error('job_id') is-invalid @enderror">
                                            <option value="">Select a role</option>
                                            @foreach ($jobs as $job)
                                                <option value="{{ $job->id }}"
                                                    @selected(old('job_id') == $job->id)>
                                                    {{ $job->title }} ({{ $job->department ?? 'General' }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('job_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Full name</label>
                                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                                            value="{{ old('full_name') }}" required>
                                        @error('full_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Portfolio / LinkedIn</label>
                                        <input type="url" name="portfolio_url" class="form-control @error('portfolio_url') is-invalid @enderror"
                                            value="{{ old('portfolio_url') }}">
                                        @error('portfolio_url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Resume (PDF, DOC up to 5MB)</label>
                                        <input type="file" name="resume" class="form-control @error('resume') is-invalid @enderror" accept=".pdf,.doc,.docx">
                                        @error('resume')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Cover letter</label>
                                        <textarea name="cover_letter" rows="4" class="form-control @error('cover_letter') is-invalid @enderror">{{ old('cover_letter') }}</textarea>
                                        @error('cover_letter')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <button class="tj-primary-btn btn-dark">
                                            <span class="btn-text"><span>Submit application</span></span>
                                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <p class="mt-3 text-muted small">We only use your data for recruiting purposes in accordance with our <a
                                    href="{{ route('privacy') }}">Privacy Policy</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('styles')
    <style>
        .careers-page .tj-careers,
        .careers-page .tj-careers * {
            transition: none !important;
        }

        .careers-page .tj-careers:hover,
        .careers-page .tj-careers:focus-within {
            border-color: var(--tj-color-border-3);
            background-color: var(--tj-color-common-white);
        }

        .careers-page .tj-careers:hover .tj-careers-icon,
        .careers-page .tj-careers:focus-within .tj-careers-icon {
            background-color: var(--tj-color-theme-bg-2);
        }

        .careers-page .tj-careers:hover .tj-careers-icon i,
        .careers-page .tj-careers:focus-within .tj-careers-icon i {
            color: var(--tj-color-theme-primary);
        }

        .careers-page .tj-careers:hover .tj-careers-title,
        .careers-page .tj-careers:hover .tj-careers-meta span,
        .careers-page .tj-careers:hover .tj-careers-salary,
        .careers-page .tj-careers:hover .tj-careers-salary span,
        .careers-page .tj-careers:hover .tj-careers-btn,
        .careers-page .tj-careers:hover .tj-careers-btn .btn-text,
        .careers-page .tj-careers:hover .tj-careers-btn span.btn-icon,
        .careers-page .tj-careers:hover .tj-careers-btn span.btn-icon i,
        .careers-page .tj-careers:focus-within .tj-careers-title,
        .careers-page .tj-careers:focus-within .tj-careers-meta span,
        .careers-page .tj-careers:focus-within .tj-careers-salary,
        .careers-page .tj-careers:focus-within .tj-careers-salary span,
        .careers-page .tj-careers:focus-within .tj-careers-btn,
        .careers-page .tj-careers:focus-within .tj-careers-btn .btn-text,
        .careers-page .tj-careers:focus-within .tj-careers-btn span.btn-icon,
        .careers-page .tj-careers:focus-within .tj-careers-btn span.btn-icon i {
            color: inherit;
        }

        .careers-page .tj-careers:hover .tj-careers-btn span.btn-icon i:first-child,
        .careers-page .tj-careers:hover .tj-careers-btn span.btn-icon i:last-child,
        .careers-page .tj-careers:hover .tj-careers-btn .btn-text > span,
        .careers-page .tj-careers:focus-within .tj-careers-btn span.btn-icon i:first-child,
        .careers-page .tj-careers:focus-within .tj-careers-btn span.btn-icon i:last-child,
        .careers-page .tj-careers:focus-within .tj-careers-btn .btn-text > span {
            -webkit-transform: none !important;
            transform: none !important;
        }

        .careers-page .tj-careers-tag span:hover {
            border-color: var(--tj-color-border-1) !important;
            color: var(--tj-color-text-body) !important;
            background-color: transparent !important;
        }

        .careers-page .job-details-modal .modal-body ul li + li {
            margin-top: 0.35rem;
        }

        .careers-page .job-details-description p:last-child {
            margin-bottom: 0;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const jobSelect = document.getElementById('jobSelect');
            const applySection = document.getElementById('apply');
            const applyTriggers = document.querySelectorAll('.apply-trigger');

            const scrollToForm = () => {
                if (applySection) {
                    applySection.scrollIntoView({ behavior: 'smooth' });
                }
            };

            applyTriggers.forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (jobSelect && btn.dataset.jobId) {
                        jobSelect.value = btn.dataset.jobId;
                        jobSelect.dispatchEvent(new Event('change'));
                        scrollToForm();
                    }
                });
            });

            const modalEl = document.getElementById('jobDetailsModal');
            if (modalEl && modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }
            if (!modalEl) {
                return;
            }

            const getField = (field) => modalEl.querySelector(`[data-field="${field}"]`);
            const descriptionFallback = 'We will share more details during the interview process.';

            const renderList = (field, items, emptyCopy) => {
                const container = getField(field);
                if (!container) {
                    return;
                }

                container.innerHTML = '';
                if (!items || !items.length) {
                    const li = document.createElement('li');
                    li.className = 'text-muted small';
                    li.textContent = emptyCopy;
                    container.appendChild(li);
                    return;
                }

                items.forEach((item) => {
                    const li = document.createElement('li');
                    li.textContent = item;
                    container.appendChild(li);
                });
            };

            document.querySelectorAll('.job-details-trigger').forEach((button) => {
                button.addEventListener('click', () => {
                    let job = {};
                    try {
                        job = JSON.parse(button.dataset.job || '{}');
                    } catch (error) {
                        job = {};
                    }

                    const descriptionSourceSelector = button.dataset.descriptionTarget;
                    let descriptionHtml = descriptionFallback;
                    if (descriptionSourceSelector) {
                        const source = document.querySelector(descriptionSourceSelector);
                        if (source) {
                            const html = source.innerHTML.trim();
                            if (html.length) {
                                descriptionHtml = html;
                            }
                        }
                    }

                    const metaParts = [job.employment_type, job.location, job.salary].filter(Boolean);

                    const titleEl = getField('title');
                    const deptEl = getField('department');
                    const metaEl = getField('meta');
                    const descriptionEl = getField('description');

                    if (titleEl) {
                        titleEl.textContent = job.title || 'Role details';
                    }
                    if (deptEl) {
                        deptEl.textContent = job.department || 'General';
                    }
                    if (metaEl) {
                        metaEl.textContent = metaParts.join(' • ');
                    }
                    if (descriptionEl) {
                        descriptionEl.innerHTML = descriptionHtml;
                    }

                    renderList('responsibilities', job.responsibilities, 'Responsibilities will be shared later.');
                    renderList('requirements', job.requirements, 'Requirements will be shared later.');
                    renderList('benefits', job.benefits, 'Benefits will be discussed with shortlisted candidates.');

                    const modalApplyBtn = modalEl.querySelector('.apply-trigger');
                    if (modalApplyBtn) {
                        modalApplyBtn.dataset.jobId = job.id || '';
                        modalApplyBtn.dataset.jobTitle = job.title || '';
                    }
                });
            });
        });
    </script>
@endpush
