@extends('layouts.app')

@section('meta_title', 'Privacy Policy | Belfor Tech Consultants')
@section('meta_description', 'Learn how Belfor Tech Consultants collects, uses, shares, and protects personal data across our platforms and services.')
@section('meta_image', asset('assets/images/about/about-5.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    <main id="primary" class="site-main">
        <div class="space-for-header"></div>

        <!-- start: Privacy Section -->
        <section class="terms-and-conditions section-gap">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div class="terms-and-conditions-wrapper">
                            <div>
                                <h2>Privacy Policy <span class="pill">Belfor Tech Consultants</span></h2>
                                <p class="muted">Last updated: May 6, 2025</p>
                                <p>At Belfor Tech Consultants (“we”, “us”, “our”), safeguarding your privacy and data security is core to how we
                                    operate. This Privacy Policy explains how we collect, use, disclose, and protect personal information in line
                                    with the Data Protection Act, 2019 (Kenya) and, where applicable, the General Data Protection Regulation
                                    (GDPR).</p>
                                <div class="note"><strong>In short:</strong> we only collect the data we need to deliver and improve our
                                    services, protect it with robust controls, and honour your privacy rights across every interaction.</div>
                            </div>

                            <nav class="toc" aria-label="Table of contents">
                                <h2>Table of Contents</h2>
                                <ol>
                                    <li><button class="tj-scroll-btn" data-target="#scope">Scope</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#data-collect">1. Data We Collect</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#data-use">2. How We Use Your Data</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#sharing">3. Sharing of Your Information</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#security">4. Data Security</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#rights">5. Your Rights</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#retention">6. Data Retention</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#transfers">7. International Transfers</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#cookies">8. Cookies &amp; Tracking</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#changes">9. Changes to This Policy</button></li>
                                    <li><button class="tj-scroll-btn" data-target="#contact">10. Contact Us</button></li>
                                </ol>
                            </nav>

                            <div id="scope">
                                <h3>Scope</h3>
                                <p>This policy applies whenever you interact with Belfor Tech Consultants, including but not limited to:</p>
                                <ul>
                                    <li>Visiting our websites or mobile applications.</li>
                                    <li>Using our software platforms, digital tools, or services.</li>
                                    <li>Communicating with our teams via email, phone, or messaging channels.</li>
                                    <li>Collaborating with us as an employee, client, partner, vendor, or service user.</li>
                                </ul>
                            </div>

                            <div id="data-collect">
                                <h3>1. Data We Collect</h3>
                                <p>Depending on your relationship with us, we may collect:</p>
                                <ul>
                                    <li><strong>Identity Information:</strong> Full name, national ID/passport number, date of birth.</li>
                                    <li><strong>Contact Details:</strong> Email address, phone number, mailing or billing address.</li>
                                    <li><strong>Technical Data:</strong> IP address, browser type, device identifiers, cookies, and similar data.</li>
                                    <li><strong>Usage Data:</strong> Interaction logs, feature usage, preferences, and access timestamps.</li>
                                    <li><strong>Financial Data:</strong> Payment history, transaction references, invoicing details (where applicable).</li>
                                </ul>
                            </div>

                            <div id="data-use">
                                <h3>2. How We Use Your Data</h3>
                                <p>We process personal information to:</p>
                                <ul>
                                    <li>Provide, maintain, and improve our services, platforms, and customer support.</li>
                                    <li>Personalize experiences and tailor relevant content or recommendations.</li>
                                    <li>Meet legal, regulatory, and contractual obligations.</li>
                                    <li>Detect, prevent, and investigate fraud, misuse, or security incidents.</li>
                                    <li>Send operational updates, offers, or business communications you’ve opted in to receive.</li>
                                </ul>
                            </div>

                            <div id="sharing">
                                <h3>3. Sharing of Your Information</h3>
                                <p>We only share data with trusted parties when necessary to deliver our services:</p>
                                <ul>
                                    <li>Service providers operating under binding confidentiality and data protection agreements.</li>
                                    <li>Regulators, law enforcement, or authorities where required by applicable law.</li>
                                    <li>Partners or contractors assisting in fulfilling our contractual obligations.</li>
                                </ul>
                                <p>We do <strong>not</strong> sell, rent, or lease personal data to third parties.</p>
                            </div>

                            <div id="security">
                                <h3>4. Data Security</h3>
                                <p>We implement technical and organisational safeguards, including:</p>
                                <ul>
                                    <li>Encryption and secure data transfer protocols.</li>
                                    <li>Role-based access controls, authentication, and monitoring.</li>
                                    <li>Regular security assessments, audits, and vulnerability remediation.</li>
                                </ul>
                            </div>

                            <div id="rights">
                                <h3>5. Your Rights</h3>
                                <p>You have the right to:</p>
                                <ul>
                                    <li>Access the personal data we hold about you.</li>
                                    <li>Request corrections or deletion of inaccurate or unnecessary data.</li>
                                    <li>Object to or restrict certain processing activities.</li>
                                    <li>Withdraw consent where processing relies on your consent.</li>
                                    <li>Lodge a complaint with the Office of the Data Protection Commissioner (ODPC) or relevant authority.</li>
                                </ul>
                            </div>

                            <div id="retention">
                                <h3>6. Data Retention</h3>
                                <p>We retain personal data only for as long as necessary to fulfil the purposes outlined in this policy or to
                                    comply with legal requirements. When data is no longer needed, it is securely deleted, anonymised, or archived
                                    with restricted access.</p>
                            </div>

                            <div id="transfers">
                                <h3>7. International Transfers</h3>
                                <p>If we transfer personal information outside Kenya, we ensure appropriate safeguards (such as contractual
                                    clauses or adequacy decisions) are in place to protect the data in accordance with applicable laws.</p>
                            </div>

                            <div id="cookies">
                                <h3>8. Cookies &amp; Tracking Technologies</h3>
                                <p>We use cookies and similar technologies to enhance user experience, remember preferences, and analyse traffic.
                                    Most browsers allow you to control cookies via settings; however, disabling them may impact certain site
                                    features.</p>
                            </div>

                            <div id="changes">
                                <h3>9. Changes to This Policy</h3>
                                <p>We may update this Privacy Policy periodically. Any revisions will be posted on this page with an updated
                                    “Last Updated” date. Material changes may also be communicated through additional notices.</p>
                            </div>

                            <div id="contact">
                                <h3>10. Contact Us</h3>
                                <p>For questions, requests, or concerns regarding this Privacy Policy, please contact our Data Protection Officer:</p>
                                <ul class="contact-list">
                                    <li><strong>Data Protection Officer</strong></li>
                                    <li><strong>Company:</strong> Belfor Tech Consultants</li>
                                    <li><strong>Email:</strong> <a href="mailto:info@belfortech.dev">info@belfortech.dev</a></li>
                                    <li><strong>Phone:</strong> <a href="tel:+254768262704">+254 768 262 704</a></li>
                                </ul>
                            </div>

                            <p class="muted"><small>This Privacy Policy is provided for general information purposes. Consult legal counsel to
                                    ensure compliance with specific regulatory requirements applicable to your organisation.</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Privacy Section -->

        <!-- start: CTA Section -->
        <section class="tj-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-area">
                            <div class="cta-content">
                                <h2 class="title title-anim">Need support with data privacy?</h2>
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
