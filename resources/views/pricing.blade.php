@extends('layouts.app')

@section('meta_title', 'Belfor Tech Consultants | Pricing Packages for Web & Digital Solutions')
@section('meta_description', "Explore Belfor Tech Consultants' Bronze, Silver, and Gold packages - tailored web, software, and HRTech solutions that scale with your business.")
@section('meta_image', asset('assets/images/service/Hero-1.png'))
@section('meta_robots', 'index, follow')

@section('content')
    @php
        $pricingPlans = collect($pricingPlans ?? config('pricing.plans'));
    @endphp
    <main id="primary" class="site-main">

        <!-- start: Pricing Section -->
        <section class="tj-pricing-section-2 section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading text-center">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".1s"><i class="tji-box"></i>Pricing plan</span>
                            <h2 class="sec-title title-anim">Our Pricing <span>Plan.</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row row-gap-4">
                    @foreach ($pricingPlans as $plan)
                        @php
                            $isFeatured = data_get($plan, 'is_featured', false);
                            $isQuote = data_get($plan, 'price.is_quote', false);
                            $wowDelay = sprintf('%.1f', 0.5 + ($loop->index * 0.2));
                            $ctaRoute = data_get($plan, 'cta.route');
                            $ctaUrl = $ctaRoute ? route($ctaRoute) : '#';
                            $ctaLabel = data_get($plan, 'cta.label', 'Choose Plan');
                            $featureMeta = data_get($plan, 'features', []);
                            $listClass = data_get($featureMeta, 'list_class', 'list-items');
                            $listClass = trim(str_replace('h10-pricing-list', '', $listClass));
                            $listClass = $listClass !== '' ? $listClass : 'list-items';
                            $priceCurrency = data_get($plan, 'price.currency');
                            $priceAmount = data_get($plan, 'price.amount');
                            $pricePeriod = data_get($plan, 'price.period');
                        @endphp
                        <div class="col-xl-4 col-md-6">
                            <div class="pricing-box{{ $isFeatured ? ' active' : '' }} wow fadeInUp" data-wow-delay=".{{ $wowDelay }}s">
                                <div class="pricing-header">
                                    <h4 class="package-name">{{ data_get($plan, 'name') }}</h4>
                                    <div class="package-desc">
                                        <p>{{ data_get($plan, 'summary') }}</p>
                                    </div>
                                    <div class="package-price{{ $isQuote ? ' package-price--quote' : '' }}">
                                        @if ($isQuote)
                                            <span class="package-period">{{ data_get($plan, 'price.label', 'Request Quote') }}</span>
                                        @else
                                            @if ($priceCurrency)
                                                <span class="package-currency">{{ $priceCurrency }}</span>
                                            @endif
                                            <span class="price-number">{{ $priceAmount }}</span>
                                            @if ($pricePeriod)
                                                <span class="package-period">{{ $pricePeriod }}</span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                <div class="pricing-body">
                                    <div class="{{ $listClass }}">
                                        @if (!empty($featureMeta['title']) || !empty($featureMeta['description']))
                                            <div class="title-wrapper">
                                                @if (!empty($featureMeta['title']))
                                                    <h5 class="title">{{ $featureMeta['title'] }}</h5>
                                                @endif
                                                @if (!empty($featureMeta['description']))
                                                    <p class="desc">{{ $featureMeta['description'] }}</p>
                                                @endif
                                            </div>
                                        @endif
                                        <ul>
                                            @foreach (data_get($featureMeta, 'items', []) as $feature)
                                                <li><i class="tji-list"></i>{{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="pricing-btn">
                                        <a class="text-btn" href="{{ $ctaUrl }}">
                                            <span class="btn-text"><span>{{ $ctaLabel }}</span></span>
                                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- end: Pricing Section -->

        <!-- start: Cta Section -->
        {{-- <x-cta.banner
            section-class="tj-cta-section pricing-cta-spacing"
            title="Let's Build Future Together."
            :button-url="route('contact.show')"
            button-label="Get Started Now"
            button-class="tj-primary-btn btn-dark"
            :image="asset('assets/images/cta/cta-bg.webp')"
            image-alt="Collaboration for digital success"
            wow-delay=".6s"
        /> --}}
        <!-- end: Cta Section -->
    </main>
@endsection
