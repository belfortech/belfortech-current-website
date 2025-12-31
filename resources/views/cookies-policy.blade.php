@extends('layouts.app')

@section('meta_title', 'Cookies Policy | Belfor Tech Consultants')
@section('meta_description', 'Understand how Belfor Tech Consultants uses cookies and tracking technologies across our digital products.')
@section('meta_image', asset('assets/images/about/about-5.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    <main id="primary" class="site-main">
        <div class="space-for-header"></div>

        <!-- start: Cookies Section -->
        <section class="terms-and-conditions section-gap">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div class="terms-and-conditions-wrapper">
                            <div>
                                <h2>Cookies Policy <span class="pill">Belfor Tech Consultants</span></h2>
                                <p class="muted">Last updated: May 6, 2025</p>
                                <p>This Cookies Policy explains how Belfor Tech Consultants (“we”, “us”) uses cookies and similar tracking
                                    technologies on our websites, products, and services. It should be read together with our <a
                                        href="{{ route('privacy') }}">Privacy Policy</a>.</p>
                                <div class="note"><strong>In short:</strong> we use cookies to run our platforms, improve performance,
                                    personalise experiences, and keep sessions secure. You control how cookies behave via your browser and our
                                    consent banner.</div>
                            </div>

                            <nav class="toc" aria-label="Table of contents">
                                <h2>Table of Contents</h2>
                                <ol>
                                    <li><button class="tj-scroll-btn" data-target="#what-are-cookies">1. What Are Cookies?</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#types">2. Cookies We Use</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#purposes">3. Why We Use Cookies</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#controls">4. Managing Your Preferences</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#third-parties">5. Third-Party Technologies</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#updates">6. Updates to This Policy</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#contact">7. Contact</button></li>
                                </ol>
                            </nav>

                            <div id="what-are-cookies">
                                <h3>1. What Are Cookies?</h3>
                                <p>Cookies are small text files stored on your device when you visit a website or use an application. They help
                                    remember your preferences, keep you signed in, or gather analytics on how the site is used. Similar
                                    technologies include pixels, tags, and local storage.</p>
                            </div>

                            <div id="types">
                                <h3>2. Cookies We Use</h3>
                                <p>Depending on the product experience, we may set the following categories of cookies:</p>
                                <ul>
                                    <li><strong>Strictly Necessary:</strong> Required for core site functions such as authentication, security,
                                        and load balancing.</li>
                                    <li><strong>Performance &amp; Analytics:</strong> Help us understand usage patterns, diagnose issues, and
                                        improve speed or usability.</li>
                                    <li><strong>Functional:</strong> Remember preferences like language, region, or personalised settings.</li>
                                    <li><strong>Marketing:</strong> Deliver relevant content or measure campaign effectiveness where permitted.
                                    </li>
                                </ul>
                            </div>

                            <div id="purposes">
                                <h3>3. Why We Use Cookies</h3>
                                <p>Cookies enable us to:</p>
                                <ul>
                                    <li>Authenticate users and maintain secure sessions.</li>
                                    <li>Measure platform performance and detect service disruptions.</li>
                                    <li>Personalise dashboards, saved preferences, and content.</li>
                                    <li>Analyse traffic trends to improve features and user flows.</li>
                                    <li>Deliver relevant communications where you have consented.</li>
                                </ul>
                            </div>

                            <div id="controls">
                                <h3>4. Managing Your Preferences</h3>
                                <p>You have control over how cookies are used:</p>
                                <ul>
                                    <li>Use the cookie banner on our site to accept or decline non-essential cookies.</li>
                                    <li>Adjust browser settings to block or delete cookies (instructions vary by browser).</li>
                                    <li>Opt out of analytics or marketing cookies via industry tools (e.g., Google Analytics opt-out).</li>
                                </ul>
                                <p>Please note that disabling essential cookies may impact site functionality or prevent you from accessing
                                    certain features.</p>
                            </div>

                            <div id="third-parties">
                                <h3>5. Third-Party Technologies</h3>
                                <p>We may allow approved partners to set cookies or use similar technologies to support analytics, advertising,
                                    or integrations (for example, payment gateways or customer support widgets). These partners are required to
                                    process data in line with applicable privacy laws and agreements with us.</p>
                            </div>

                            <div id="updates">
                                <h3>6. Updates to This Policy</h3>
                                <p>We may revise this Cookies Policy periodically. Changes will be posted on this page with a new “Last Updated”
                                    date. Where required by law, we will renew consent requests for material changes.</p>
                            </div>

                            <div id="contact">
                                <h3>7. Contact</h3>
                                <p>If you have any questions about this Cookies Policy or how we use tracking technologies, please reach out:</p>
                                <ul class="contact-list">
                                    <li><strong>Belfor Tech Consultants</strong></li>
                                    <li><strong>Email:</strong> <a href="mailto:info@belfortech.dev">info@belfortech.dev</a></li>
                                    <li><strong>Phone:</strong> <a href="tel:+254768262704">+254 768 262 704</a></li>
                                </ul>
                            </div>

                            <p class="muted"><small>This Cookies Policy is for information purposes only. Please consult your legal adviser to
                                    ensure compliance with local regulations relevant to your operations.</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Cookies Section -->

        <!-- start: CTA Section -->
        <section class="tj-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-area">
                            <div class="cta-content">
                                <h2 class="title title-anim">Need help tailoring cookie preferences?</h2>
                                <div class="cta-btn wow fadeInUp" data-wow-delay=".3s">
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
