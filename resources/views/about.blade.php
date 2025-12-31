@extends('layouts.app')

@section('meta_title', 'About Belfor Tech Consultants | HRTech, Cloud & AI Product Studio in Kenya')
@section('meta_description', 'Learn how Belfor Tech Consultants combines HRTech expertise, cloud engineering, and AI-driven delivery to help African businesses modernise operations and scale confidently.')
@section('meta_image', asset('assets/images/about/about-5.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    <main id="primary" class="site-main">

        <!-- Why Choose Belfor -->
        <section id="choose" class="tj-choose-section section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading-wrap">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".3s">
                                <i class="tji-box"></i>Choose the Best
                            </span>
                            <div class="heading-wrap-content">
                        <div class="sec-heading">
                            <h2 class="sec-title title-anim">Ship game-changing platforms <faster>faster with Belfor Tech</span></h2>
                            <p class="about-intro-paragraph">From Nairobi to global markets, Belfor Tech Consultants blends senior strategy with execution to ship HR platforms, ERP/POS rollouts, and cloud-native applications that accelerate growth.</p>
                        </div>
                                <div class="btn-wrap wow fadeInUp" data-wow-delay=".6s">
                                    <a class="tj-primary-btn" href="{{ route('contact.show') }}">
                                        <span class="btn-text"><span>Request a Call</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-gap-4 rightSwipeWrap">
                    <div class="col-lg-4">
                        <div class="choose-box right-swipe">
                            <div class="choose-content">
                                <div class="choose-icon">
                                    <i class="tji-innovative"></i>
                                </div>
                                <h4 class="title">Product Innovation</h4>
                                <p class="desc">
                                    We pair discovery workshops with rapid prototyping to design solutions that solve real customer pain and deliver measurable ROI.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="choose-box right-swipe">
                            <div class="choose-content">
                                <div class="choose-icon">
                                    <i class="tji-award"></i>
                                </div>
                                <h4 class="title">Award-winning delivery</h4>
                                <p class="desc">
                                    Our consultants bring 10+ years of shipping HRTech, fintech, and logistics products—balancing strategy, engineering, and change management.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="choose-box right-swipe">
                            <div class="choose-content">
                                <div class="choose-icon">
                                    <i class="tji-support"></i>
                                </div>
                                <h4 class="title">Dedicated support</h4>
                                <p class="desc">
                                    From onboarding through optimisation, you get responsive support, transparent reporting, and proactive insights that keep teams focused on growth.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission & Vision -->
        <section id="mission" class="tj-about-section-2 section-gap section-gap-x">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 order-lg-1 order-2">
                        <div class="about-img-area style-2 wow fadeInLeft" data-wow-delay=".3s">
                            <div class="about-img overflow-hidden">
                                <img data-speed=".8" src="{{ asset('assets/images/about/about.png') }}" alt="Belfor Tech team collaborating">
                            </div>
                            <div class="box-area style-2">
                                <div class="progress-box wow fadeInUp" data-wow-delay=".3s">
                                    <h4 class="title">Business Progress</h4>
                                    <ul class="tj-progress-list">
                                        <li>
                                            <h6 class="tj-progress-title">Revenue Impact</h6>
                                            <div class="tj-progress">
                                                <span class="tj-progress-percent">82%</span>
                                                <div class="tj-progress-bar" data-percent="82"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <h6 class="tj-progress-title">Client Satisfaction</h6>
                                            <div class="tj-progress">
                                                <span class="tj-progress-percent">90%</span>
                                                <div class="tj-progress-bar" data-percent="90"></div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 order-lg-2 order-1">
                        <div class="about-content-area">
                            <div class="sec-heading">
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s">
                                    <i class="tji-box"></i>Get to Know Us
                                </span>
                                <h2 class="sec-title title-anim">
                                    Driving innovation and excellence for sustained success across <span>East Africa.</span>
                                </h2>
                            </div>
                        </div>
                        <div class="about-bottom-area">
                            <div class="mission-vision-box wow fadeInLeft" data-wow-delay=".5s">
                                <h4 class="title">Our Mission</h4>
                                <p class="desc">
                                    Empower organisations with people-first technology, measurable outcomes, and relentless support.
                                </p>
                                <ul class="list-items">
                                    <li><i class="tji-list"></i>Innovation &amp; Excellence</li>
                                    <li><i class="tji-list"></i>Exceptional Customer Care</li>
                                    <li><i class="tji-list"></i>Measurable Business Growth</li>
                                </ul>
                            </div>
                            <div class="mission-vision-box wow fadeInRight" data-wow-delay=".5s">
                                <h4 class="title">Our Vision</h4>
                                <p class="desc">
                                    Become Africa’s most trusted partner for transformative digital solutions that scale globally.
                                </p>
                                <ul class="list-items">
                                    <li><i class="tji-list"></i>Global Leadership</li>
                                    <li><i class="tji-list"></i>Transformative Impact</li>
                                    <li><i class="tji-list"></i>Sustainable Success</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-shape-1">
                <img src="{{ asset('assets/images/shape/pattern-2.svg') }}" alt="Background pattern">
            </div>
            <div class="bg-shape-2">
                <img src="{{ asset('assets/images/shape/pattern-3.svg') }}" alt="Background pattern">
            </div>
        </section>

        <!-- Values & Impact -->
        <section id="story" class="section-gap section-gap-x tj-history-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="sec-heading">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".3s">
                                <i class="tji-box"></i>Our Story
                            </span>
                            <h2 class="sec-title title-anim">
                                Technology, talent, and trust powering our clients since day one.
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay=".4s">
                                From bespoke HR platforms to resilient cloud infrastructures, Belfor Tech Consultants pairs deep industry knowledge
                                with a collaborative approach. We help ambitious organisations digitise faster, deliver better experiences, and
                                unlock new growth opportunities.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="history-timeline wow fadeInUp" data-wow-delay=".5s">
                            <div class="single-history">
                                <div class="history-year">2018</div>
                                <div class="history-content">
                                    <h4>Roots in HRTech</h4>
                                    <p>
                                        Launched with a mission to modernise HR operations for Kenyan enterprises through cloud-first tools.
                                    </p>
                                </div>
                            </div>
                            <div class="single-history">
                                <div class="history-year">2020</div>
                                <div class="history-content">
                                    <h4>Product &amp; Platform Expansion</h4>
                                    <p>
                                        Grew our software engineering practice, delivering bespoke web, mobile, and data solutions across sectors.
                                    </p>
                                </div>
                            </div>
                            <div class="single-history">
                                <div class="history-year">2023</div>
                                <div class="history-content">
                                    <h4>Regional Partnerships</h4>
                                    <p>
                                        Established strategic alliances across East Africa, supporting enterprises with DevOps, cloud governance, and cybersecurity expertise.
                                    </p>
                                </div>
                            </div>
                            <div class="single-history">
                                <div class="history-year">Today</div>
                                <div class="history-content">
                                    <h4>Future-Ready Delivery</h4>
                                    <p>
                                        Continually investing in talent, automation, and AI-driven insights to keep clients shipping faster with confidence.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- CTA -->
        <section class="tj-team-section-3 section-gap section-gap-x">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="sec-heading">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".3s">
                                <i class="tji-box"></i>Let’s build together
                            </span>
                            <h2 class="sec-title title-anim">
                                Ready to future-proof your organisation with Belfor Tech Consultants?
                            </h2>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="cta-btn text-lg-end wow fadeInUp" data-wow-delay=".4s">
                            <a class="tj-primary-btn" href="{{ route('contact.show') }}">
                                <span class="btn-text"><span>Talk to Our Team</span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
