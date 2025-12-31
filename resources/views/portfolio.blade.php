@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@push('styles')
    <style>
        .portfolio-pagination {
            display: flex;
            justify-content: center;
        }

        .portfolio-pagination .pagination {
            display: flex;
            gap: 12px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .portfolio-pagination .page-item {
            display: flex;
        }

        .portfolio-pagination .page-link {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid #d7dde2;
            background-color: #f2f5f6;
            color: #0d1f1c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: all 0.2s ease;
            padding: 0;
        }

        .portfolio-pagination .page-link i {
            font-style: normal;
        }

        .portfolio-pagination .page-item.active .page-link {
            background-color: #0d1f1c;
            border-color: #0d1f1c;
            color: #ffffff;
        }

        .portfolio-pagination .page-item:not(.active) .page-link:hover {
            background-color: #e6ebed;
            border-color: #c4ccd1;
            color: #0d1f1c;
        }

        .portfolio-pagination .page-item.disabled .page-link {
            opacity: 0.4;
            cursor: not-allowed;
        }

        @media (max-width: 575.98px) {
            .portfolio-pagination .pagination {
                gap: 8px;
            }

            .portfolio-pagination .page-link {
                width: 42px;
                height: 42px;
            }
        }
    </style>
@endpush

@section('meta_title', 'Belfor Tech Consultants | Portfolio Projects')
@section('meta_description', "Explore Belfor Tech Consultants' portfolio projects spanning AI, fintech, HRTech, logistics, and ecommerce solutions built for rapid growth.")
@section('meta_image', asset('assets/images/about/about-3.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    @php
        $heroHeadline = data_get($hero, 'content.headline', 'Software that moves businesses forward.');
        $heroDescription = (array) data_get($hero, 'content.description', []);
        $heroCta = data_get($hero, 'content.cta', []);
        $projectGroups = $projects->getCollection()->chunk(3);
    @endphp

    <main id="primary" class="site-main">
        <div class="space-for-header"></div>


        <!-- start: Intro Section -->
        <section class="portfolio-intro section-gap">
            <div class="container">
                <div class="row rg-30 justify-content-between align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="sec-heading mb-0">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-box"></i> Our Work</span>
                            <h2 class="sec-title text-anim">{{ $heroHeadline }}</h2>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="desc wow fadeInUp" data-wow-delay=".3s">
                            @foreach ((array) $heroDescription as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                        @if (!empty($heroCta['label']) && !empty($heroCta['route']))
                            <div class="history-btn mt-30 wow fadeInUp" data-wow-delay=".5s">
                                <a class="tj-primary-btn" href="{{ route($heroCta['route']) }}">
                                    <span class="btn-text"><span>{{ $heroCta['label'] }}</span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Intro Section -->

        <!-- start: Projects Section -->
        <section class="tj-portfolio-area section-gap section-bottom-gap">
            <div class="container">
                @forelse ($projectGroups as $group)
                    <div class="row g-4 mb-4">
                        @foreach ($group as $project)
                            <div class="col-lg-4 col-md-6">
                                <div class="portfolio-card wow fadeInUp" data-wow-delay=".{{ 2 + $loop->index }}s">
                                    <div class="portfolio-card-image">
                                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}">
                                        <span class="portfolio-card-badge">{{ $project->category ?? 'Case study' }}</span>
                                    </div>
                                    <div class="portfolio-card-body">
                                        <h3 class="portfolio-card-title">{{ $project->title }}</h3>
                                        <p>{{ $project->description }}</p>
                                        @if (!empty($project->tags))
                                            <div class="portfolio-card-tags">
                                                @foreach ($project->tags as $tag)
                                                    <span>{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if ($project->project_url)
                                            <a class="text-btn" href="{{ $project->project_url }}" target="{{ Str::startsWith($project->project_url, ['http', 'https']) ? '_blank' : '_self' }}" rel="noopener">
                                                <span class="btn-text"><span>View project</span></span>
                                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        <p>Portfolio projects are being curated. Check back soon.</p>
                    </div>
                @endforelse

                <div class="row">
                    <div class="col-12">
                        <div class="blog-pagination wow fadeInUp" data-wow-delay=".3s">
                            @php($lastPage = max($projects->lastPage(), 1))
                            <nav class="portfolio-pagination" aria-label="Portfolio pagination">
                                <ul class="pagination">
                                    @if ($projects->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $projects->previousPageUrl() }}" rel="prev" aria-label="Previous">
                                                <span aria-hidden="true">&larr;</span>
                                            </a>
                                        </li>
                                    @endif

                                    @for ($page = 1; $page <= $lastPage; $page++)
                                        <li class="page-item{{ $page === $projects->currentPage() ? ' active' : '' }}">
                                            @if ($page === $projects->currentPage())
                                                <span class="page-link">{{ $page }}</span>
                                            @else
                                                <a class="page-link" href="{{ $projects->url($page) }}">{{ $page }}</a>
                                            @endif
                                        </li>
                                    @endfor

                                    @if ($projects->currentPage() < $lastPage)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $projects->nextPageUrl() }}" rel="next" aria-label="Next">
                                                <span aria-hidden="true">&rarr;</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Projects Section -->

        <!-- start: CTA Section -->
        <section class="tj-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-area">
                            <div class="cta-content">
                                <h2 class="title title-anim">Let’s ship your next platform.</h2>
                                <div class="cta-btn wow fadeInUp" data-wow-delay=".6s">
                                    <a class="tj-primary-btn btn-dark" href="{{ route('contact.show') }}">
                                        <span class="btn-text"><span>Talk to our team</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                </div>
                            </div>
                            <div class="cta-img">
                                <img src="{{ asset('assets/images/cta/cta-bg.webp') }}" alt="CTA background">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: CTA Section -->
    </main>
@endsection
