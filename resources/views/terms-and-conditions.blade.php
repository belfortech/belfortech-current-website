@extends('layouts.app')

@section('meta_title', 'Terms & Conditions | Belfor Tech Consultants')
@section('meta_description', 'Review Belfor Tech Consultants terms of service outlining platform access, licensing, payments, privacy, and contact details.')
@section('meta_image', asset('assets/images/about/about-5.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    <main id="primary" class="site-main">
        <div class="space-for-header"></div>

        <!-- start: Terms Section -->
        <section class="terms-and-conditions section-gap">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div class="terms-and-conditions-wrapper">
                            <div>
                                <h2>Terms of Service <span class="pill">Belfor Tech Consultants</span></h2>
                                <p class="muted">Effective: August 12, 2025</p>
                                <p>These Terms govern access to and use of the Belfor Tech Consultants platform (the “Platform”), including
                                    companion websites, mobile apps, and APIs. By registering for or using the Platform you acknowledge that you
                                    have read, understood, and agreed to these Terms. If you do not agree, please discontinue use. Continued use
                                    after updates are published constitutes acceptance of the revised Terms.</p>
                                <div class="note"><strong>In short:</strong> safeguard your credentials, use Belfor Tech Consultants
                                    responsibly, comply with payments and data requirements, and reach out to us whenever you need support or
                                    clarification.</div>
                            </div>

                            <nav class="toc" aria-label="Table of contents">
                                <h2>Table of Contents</h2>
                                <ol>
                                    <li><button class="tj-scroll-btn" data-target="#acceptance">Acceptance of Terms</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#definitions">Definitions</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#responsibilities">User Responsibilities</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#license">License to Use</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#payments">Payments &amp; Subscriptions</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#ip">Intellectual Property</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#data">Data Protection</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#integrations">Third-Party Integrations</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#liability">Limitation of Liability</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#termination">Termination</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#law">Governing Law</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#contact">Contact</button></li>
                                </ol>
                            </nav>

                            <div id="acceptance">
                                <h3>1. Acceptance of Terms</h3>
                                <p>By accessing, registering for, or using the Platform you agree to be legally bound by these Terms. Users who
                                    do not agree must refrain from using the Platform. Belfor Tech Consultants may update these Terms at any time
                                    by posting a revised version, and continued use after updates go live signifies acceptance.</p>
                            </div>

                            <div id="definitions">
                                <h3>2. Definitions</h3>
                                <ul>
                                    <li><strong>Platform:</strong> The Belfor Tech Consultants HR, CRM, Payroll, and Task Management system, including
                                        all features, software, APIs, and services.</li>
                                    <li><strong>User:</strong> Any individual, employee, employer, contractor, or organisation that accesses,
                                        registers for, or uses the Platform.</li>
                                    <li><strong>Employer:</strong> Any organisation or business entity that uses the Platform to onboard,
                                        manage, and administer employees or contractors.</li>
                                </ul>
                            </div>

                            <div id="responsibilities">
                                <h3>3. User Responsibilities</h3>
                                <p>Users agree to:</p>
                                <ul>
                                    <li>Provide complete, accurate, and current information when creating accounts or using the Platform.</li>
                                    <li>Maintain the confidentiality of login credentials and promptly report any unauthorised access.</li>
                                    <li>Use the Platform solely for lawful, authorised purposes aligned with these Terms and applicable law.</li>
                                    <li>Avoid bypassing or interfering with security, authentication, or access-control measures.</li>
                                    <li>Ensure uploaded or shared data (including employee information) complies with relevant data protection
                                        regulations and internal organisational policies.</li>
                                </ul>
                            </div>

                            <div id="license">
                                <h3>4. License to Use</h3>
                                <p>Belfor Tech Consultants grants Users a limited, non-exclusive, non-transferable, revocable licence to access
                                    and use the Platform according to these Terms. The licence does not permit Users to:</p>
                                <ul>
                                    <li>Copy, reproduce, modify, or create derivative works based on the Platform.</li>
                                    <li>Reverse engineer, decompile, or disassemble any component.</li>
                                    <li>Use the Platform to build or enhance competing products or services.</li>
                                    <li>Transfer, sublicense, or lease rights without prior written consent.</li>
                                </ul>
                            </div>

                            <div id="payments">
                                <h3>5. Payments &amp; Subscriptions</h3>
                                <ul>
                                    <li>Certain features require paid subscriptions or service fees as outlined in the applicable plan or
                                        agreement.</li>
                                    <li>All fees are due in advance and are non-refundable unless expressly stated otherwise in writing.</li>
                                    <li>Failure to pay may lead to suspension, limitation, or termination of access to paid features.</li>
                                    <li>Belfor Tech Consultants may adjust pricing, fees, or billing methods with prior notice as required by
                                        law.</li>
                                    <li>Taxes, duties, and government charges remain the responsibility of the User unless specified
                                        differently.</li>
                                </ul>
                            </div>

                            <div id="ip">
                                <h3>6. Intellectual Property</h3>
                                <p>All intellectual property rights in the Platform—including software, designs, trademarks, logos, graphics,
                                    documentation, and databases—belong to Belfor Tech Consultants or its licensors. Users must not:</p>
                                <ul>
                                    <li>Copy, distribute, or publicly display Platform content without written consent.</li>
                                    <li>Use Belfor Tech Consultants trademarks, service marks, or logos without explicit permission.</li>
                                    <li>Remove or tamper with proprietary notices or labels.</li>
                                </ul>
                            </div>

                            <div id="data">
                                <h3>7. Data Protection</h3>
                                <p>Belfor Tech Consultants processes data in line with its Privacy Policy, which is incorporated into these
                                    Terms. Employers uploading employee or third-party data warrant that they have the necessary consent and that
                                    they comply with applicable data protection laws, including the Kenya Data Protection Act and GDPR where
                                    relevant. Users are responsible for safeguarding the confidentiality and integrity of data shared through the
                                    Platform.</p>
                            </div>

                            <div id="integrations">
                                <h3>8. Third-Party Integrations</h3>
                                <p>The Platform integrates with select third-party tools (e.g., Google Workspace, Slack, QuickBooks). Belfor Tech Consultants
                                    Global Workspace:</p>
                                <ul>
                                    <li>Does not guarantee uninterrupted availability or performance of third-party integrations.</li>
                                    <li>Is not responsible for the security, privacy, or accuracy of data handled by third parties.</li>
                                    <li>Encourages Users to review third-party terms and privacy policies before connecting accounts.</li>
                                </ul>
                            </div>

                            <div id="liability">
                                <h3>9. Limitation of Liability</h3>
                                <p>To the fullest extent permitted by law, Belfor Tech Consultants is not liable for:</p>
                                <ul>
                                    <li>Loss of profits, revenue, business opportunities, goodwill, or data.</li>
                                    <li>Damages arising from unauthorised access, cyberattacks, or third-party actions beyond its control.</li>
                                    <li>Service failures caused by third-party integrations or infrastructure.</li>
                                    <li>Indirect, incidental, special, exemplary, or consequential damages, even if advised of their
                                        possibility.</li>
                                </ul>
                            </div>

                            <div id="termination">
                                <h3>10. Termination</h3>
                                <p>Belfor Tech Consultants may suspend or terminate access at its sole discretion, including when:</p>
                                <ul>
                                    <li>Users breach these Terms or any applicable law.</li>
                                    <li>Unauthorised, fraudulent, or abusive activity is detected.</li>
                                    <li>Law enforcement or regulatory authorities request action.</li>
                                </ul>
                                <p>Upon termination, all licences immediately cease. User data may be deleted or archived according to the
                                    Data Retention Policy.</p>
                            </div>

                            <div id="law">
                                <h3>11. Governing Law</h3>
                                <p>These Terms are governed by and construed in accordance with the laws of Kenya. Any dispute arising out of or
                                    related to the Terms shall be subject to the exclusive jurisdiction of Kenyan courts unless otherwise agreed
                                    in writing.</p>
                            </div>

                            <div id="contact">
                                <h3>12. Contact</h3>
                                <p>Questions or notices regarding these Terms may be sent to:</p>
                                <ul class="contact-list">
                                    <li><strong>Company:</strong> Belfor Tech Consultants</li>
                                    <li><strong>Email:</strong> <a href="mailto:support@belfortech.dev">support@belfortech.dev</a></li>
                                    <li><strong>Phone:</strong> <a href="tel:+254768262704">+254 768 262 704</a></li>
                                    <li><strong>Address:</strong> Ngong Road, Kingston Residence, 3rd Floor, Nairobi, Kenya</li>
                                </ul>
                            </div>

                            <p class="muted"><small>These Terms provide general guidance only and do not constitute legal advice. Please consult
                                    your legal counsel to ensure compliance with applicable regulations.</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Terms Section -->

        <!-- start: CTA Section -->
        <section class="tj-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-area">
                            <div class="cta-content">
                                <h2 class="title title-anim">Need clarity on these Terms?</h2>
                                <div class="cta-btn wow fadeInUp" data-wow-delay=".3s">
                                    <a class="tj-primary-btn btn-dark" href="{{ route('contact.show') }}">
                                        <span class="btn-text"><span>Talk to our team</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                </div>
                            </div>
                            <div class="cta-img">
                                <img src="{{ asset('assets/images/cta/cta-bg.webp') }}" alt="Contact our team">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: CTA Section -->
    </main>
@endsection
