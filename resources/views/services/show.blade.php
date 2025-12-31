@extends('layouts.app')

@php
    $breadcrumb = [
        'title' => $service['name'],
        'links' => [
            ['label' => 'Platform', 'url' => route('home') . '#services'],
            ['label' => $service['name']],
        ],
    ];

    $resolveCtaUrl = function (?array $cta) {
        if (empty($cta)) {
            return null;
        }

        if (!empty($cta['url'])) {
            return $cta['url'];
        }

        if (!empty($cta['route'])) {
            return route($cta['route']);
        }

        return null;
    };

    $primaryCta = $service['hero']['primary_cta'] ?? null;
    $secondaryCta = $service['hero']['secondary_cta'] ?? null;
    $primaryCtaUrl = $resolveCtaUrl($primaryCta);
    $secondaryCtaUrl = $resolveCtaUrl($secondaryCta);

    $highlights = collect($service['highlights'] ?? []);
    $outcomes = collect($service['outcomes'] ?? []);
    $deliverables = collect($service['deliverables'] ?? []);
    $related = collect($relatedServices ?? []);
@endphp

@section('meta_title', $service['name'] . ' | ' . config('app.name'))
@section('meta_description', $service['summary'] ?? 'Discover Belfor Tech Consultants services.')

@section('content')
    <main id="primary" class="site-main service-details-page">
        <section class="tj-service-details-hero section-gap">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <div class="service-hero-content">
                            <span class="service-tagline wow fadeInUp" data-wow-delay=".1s">
                                <i class="tji-star"></i>{{ $service['hero']['tagline'] ?? 'Service spotlight' }}
                            </span>
                            <h1 class="service-title text-anim">{{ $service['hero']['title'] ?? $service['name'] }}</h1>
                            <p class="wow fadeInUp" data-wow-delay=".2s">{{ $service['hero']['description'] ?? $service['summary'] }}</p>
                            <div class="service-hero-actions gap-3 d-flex flex-wrap align-items-center mt-4">
                                @if (!empty($primaryCta) && $primaryCtaUrl)
                                    <a class="tj-primary-btn wow fadeInUp" data-wow-delay=".25s"
                                       href="{{ $primaryCtaUrl }}">
                                        <span class="btn-text"><span>{{ $primaryCta['label'] }}</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                @endif
                                @if (!empty($secondaryCta) && $secondaryCtaUrl)
                                    <a class="text-btn wow fadeInUp" data-wow-delay=".3s"
                                       href="{{ $secondaryCtaUrl }}">
                                        <span class="btn-text"><span>{{ $secondaryCta['label'] }}</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-up-right"></i></span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="service-hero-card wow fadeInUp" data-wow-delay=".2s">
                            <div class="service-hero-card__icon">
                                <i class="{{ $service['icon'] ?? 'tji-service-1' }}"></i>
                            </div>
                            <h3>{{ $service['name'] }}</h3>
                            <p>{{ $service['summary'] }}</p>
                            <ul class="service-hero-highlights">
                                @foreach ($highlights as $highlight)
                                    <li>
                                        <span class="dot"></span>
                                        <div>
                                            <span class="title">{{ $highlight['label'] }}</span>
                                            <p>{{ $highlight['description'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-gap bg-light service-outcomes">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-6">
                        <div class="sec-heading">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-flag"></i>Why it matters</span>
                            <h2 class="sec-title text-anim">{{ $service['name'] }} unlocks measurable outcomes</h2>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <p class="wow fadeInUp" data-wow-delay=".2s">{{ $service['hero']['description'] ?? $service['summary'] }}</p>
                    </div>
                </div>
                <div class="row row-gap-4 mt-4">
                    @foreach ($outcomes as $index => $outcome)
                        <div class="col-lg-4 col-md-6">
                            <div class="outcome-card wow fadeInUp" data-wow-delay="{{ 0.1 + ($index * 0.1) }}s">
                                <span class="outcome-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <p>{{ $outcome }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section-gap service-deliverables">
            <div class="container">
                <div class="row align-items-start g-4">
                    <div class="col-lg-5">
                        <div class="deliverable-summary wow fadeInUp" data-wow-delay=".1s">
                            <span class="sub-title"><i class="tji-check-circle"></i>What you take away</span>
                            <h2 class="sec-title text-anim">Deliverables that keep your team shipping</h2>
                            <p>Every engagement concludes with documentation, playbooks, and production-ready assets your teams can activate immediately.</p>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="deliverable-list">
                            @foreach ($deliverables as $index => $deliverable)
                                <div class="deliverable-item wow fadeInUp" data-wow-delay="{{ 0.1 + ($index * 0.1) }}s">
                                    <div class="deliverable-bullet">
                                        <i class="tji-arrow-right"></i>
                                    </div>
                                    <p>{{ $deliverable }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="section-gap bg-light service-related">
                <div class="container">
                    <div class="sec-heading text-center">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-loop"></i>Explore more</span>
                        <h2 class="sec-title text-anim">Adjacent ways we help teams move faster</h2>
                    </div>
                    <div class="row row-gap-4">
                        @foreach ($related as $index => $item)
                            <div class="col-lg-4 col-md-6">
                                <div class="related-card wow fadeInUp" data-wow-delay="{{ 0.1 + ($index * 0.1) }}s">
                                    <span class="related-card__icon"><i class="{{ $item['icon'] }}"></i></span>
                                    <h3 class="related-card__title">{{ $item['name'] }}</h3>
                                    <p>{{ $item['summary'] }}</p>
                                    <a class="text-btn" href="{{ route('services.show', $item['slug']) }}">
                                        <span class="btn-text"><span>View service</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection
