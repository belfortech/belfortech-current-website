@extends('layouts.app')

@section('meta_title', 'Belfor Tech Consultants | Company History Timeline')
@section('meta_description', 'Discover Belfor Tech Consultants’ journey from a 2019 startup to a trusted global software partner delivering HRTech, ERP, web, and AI-powered solutions.')
@section('meta_image', asset('assets/images/about/about-5.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    @php
        $timeline = [
            [
                'year' => '2019',
                'index' => '01.',
                'title' => 'Founding & Early Vision',
                'summary' => 'Launched by passionate software engineers to build dependable, human-centred digital products for ambitious teams.',
                'images' => [
                    'assets/images/service/2150062004.jpg',
                    'assets/images/service/data-management.jpg',
                ],
            ],
            [
                'year' => '2020',
                'index' => '02.',
                'title' => 'Expansion and Growth',
                'summary' => 'Scaled delivery squads, introduced agile playbooks, and shipped full-stack platforms across HRTech and commerce.',
                'images' => [
                    'assets/images/service/Web-Design.webp',
                    'assets/images/service/web-design-belfortec.png',
                ],
            ],
            [
                'year' => '2022',
                'index' => '03.',
                'title' => 'Innovation and Industry Leadership',
                'summary' => 'Partnered with scale-ups and enterprises to modernise infrastructure, launch ERP/POS suites, and improve customer experiences.',
                'images' => [
                    'assets/images/service/ui-ux-updated.jpg',
                    'assets/images/service/testing.jpg',
                ],
            ],
            [
                'year' => '2024',
                'index' => '04.',
                'title' => 'Looking Ahead',
                'summary' => 'Investing in Ontap Global Workspace—our in-house AI human operations platform—to help distributed teams orchestrate work with intelligence.',
                'images' => [
                    'assets/images/service/professional-programmer.jpg',
                    'assets/images/service/online-transactions.jpg',
                ],
            ],
            [
                'year' => '2025',
                'index' => '05.',
                'title' => 'AI-Powered Delivery at Scale',
                'summary' => 'Launched integrated AI services, grew to 16 teammates across the globe, and delivered over 10 platforms for 30+ clients spanning fintech, edutech, social networks, ecommerce, sport betting, agritech, tracking, and healthtech.',
                'images' => [
                    'assets/images/service/Screenshot.png',
                    'assets/images/service/Screenshot_2025.jpg',
                ],
            ],
        ];
    @endphp

    <main id="primary" class="site-main">
        <div class="space-for-header"></div>

        <!-- start: History title Section -->
        <section class="tj-history section-gap">
            <div class="container">
                <div class="row rg-30 justify-content-between">
                    <div class="col-xl-5">
                        <div class="sec-heading mb-0">
                            <span class="sub-title wow fadeInUp" data-wow-delay="0.1s"><i class="tji-box"></i> Our background</span>
                            <h2 class="sec-title text-anim">
                                Discover how we have evolved our company’s <span>legacy.</span>
                            </h2>
                        </div>
                    </div>
                    <div class="col-xl-5">
                        <div class="desc wow fadeInUp" data-wow-delay="0.3s">
                            <p>
                                Belfor Tech Consultants started in 2019 with a vision to transform how teams ship software.
                                Today we partner with founders, operations leaders, and enterprises to design scalable platforms that move businesses forward.
                            </p>
                            <p>
                                From strategy to deployment, we combine engineering excellence with collaborative delivery—
                                and we’re investing heavily in Ontap Global Workspace, our AI-driven human operations platform, to power the next decade of growth.
                            </p>
                        </div>
                        <div class="history-btn mt-30 wow fadeInUp" data-wow-delay="0.5s">
                            <a class="tj-primary-btn" href="{{ route('about') }}">
                                <span class="btn-text"><span>Learn More</span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: History title Section -->

        <!-- start: History Section -->
        <section class="tj-history-area section-bottom-gap">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="timeline">
                            @foreach ($timeline as $index => $entry)
                                <div class="timeline-inner wow fadeInUp" data-wow-delay="0.{{ ($index + 1) * 2 }}s">
                                    <div class="date">{{ $entry['year'] }}</div>
                                    <div class="content">
                                        <div class="top">
                                            <span>{{ $entry['index'] }}</span>
                                            <h4 class="title">{{ $entry['title'] }}</h4>
                                            <p>{{ $entry['summary'] }}</p>
                                        </div>
                                        <div class="bottom">
                                            @foreach ($entry['images'] as $image)
                                                <img src="{{ asset($image) }}" alt="history">
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: History Section -->

        <!-- start: Cta Section -->
        {{-- <section class="tj-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-area">
                            <div class="cta-content">
                                <h2 class="title title-anim">Let’s Build Future Together.</h2>
                                <div class="cta-btn wow fadeInUp" data-wow-delay=".6s">
                                    <a class="tj-primary-btn btn-dark" href="{{ route('contact.show') }}">
                                        <span class="btn-text"><span>Get Started Now</span></span>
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
        </section> --}}
        <!-- end: Cta Section -->
    </main>
@endsection
