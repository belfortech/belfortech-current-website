@extends('layouts.app')

@section('meta_title', 'FAQs | Belfor Tech Consultants')
@section('meta_description', 'Answers to common questions about Belfor Tech Consultants, our services, location, process, and support.')
@section('meta_image', asset('assets/images/about/about-5.webp'))
@section('meta_robots', 'index, follow')

@section('content')
    <main id="primary" class="site-main">
        <div class="space-for-header"></div>

        <!-- start: FAQ Section -->
        <section class="tj-faq-section section-gap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="faq-img-area wow fadeInLeft" data-wow-delay=".1s">
                            <div class="faq-img">
                                <img src="{{ asset('assets/images/faq/faq.webp') }}" alt="FAQ illustration">
                                <div class="faq-img-shape">
                                    <img src="{{ asset('assets/images/faq/faq-shape.webp') }}" alt="FAQ shape">
                                </div>
                            </div>
                            <div class="faq-counter">
                                <h3>120+</h3>
                                <p>Projects Delivered</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="accordion tj-faq style-2" id="faqPrimary">
                            @php
                                $contactEmail = 'info' . '@' . 'belfortech.dev';
                                $faqs = [
                                    [
                                        'question' => 'What is Belfor Tech Consultants?',
                                        'answer' => 'Belfor Tech Consultants is a technology solutions provider specialising in ERP systems, POS solutions, M-Pesa integrations, hosting, and custom software development. We help organisations grow with reliable digital products.',
                                    ],
                                    [
                                        'question' => 'Where are you located?',
                                        'answer' => 'Our HQ is in Nairobi, Kenya, but over 90% of our team works remotely across the globe to support clients in multiple time zones.',
                                    ],
                                    [
                                        'question' => 'Who can benefit from your services?',
                                        'answer' => 'Startups, SMEs, and enterprise teams looking for dependable digital transformation partners trust Belfor Tech Consultants to design, build, and support their products.',
                                    ],
                                    [
                                        'question' => 'How do I contact Belfor Tech Consultants?',
                                        'answer' => 'Email us at <a href="mailto:' . $contactEmail . '">' . $contactEmail . '</a> or call +254 768 262 704 to discuss your project or request a demo.',
                                    ],
                                    [
                                        'question' => 'What makes Belfor Tech Consultants different?',
                                        'answer' => 'We blend deep technical expertise with a product mindset, tailoring every solution to the client’s goals while staying nimble, transparent, and collaborative.',
                                    ],
                                ];
                            @endphp

                            @foreach ($faqs as $index => $item)
                                @php
                                    $collapseId = 'faqPrimary-' . ($index + 1);
                                @endphp
                                <div class="accordion-item">
                                    <button class="faq-title{{ $index === 0 ? '' : ' collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                        {{ $item['question'] }}
                                    </button>
                                    <div id="{{ $collapseId }}"
                                        class="collapse{{ $index === 0 ? ' show' : '' }}"
                                        data-bs-parent="#faqPrimary">
                                        <div class="accordion-body faq-text">{!! $item['answer'] !!}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: FAQ Section -->

        <!-- start: Additional FAQ Section -->
        <section class="tj-faq-section section-gap section-separator">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <div class="accordion tj-faq" id="faqSecondaryLeft">
                            @php
                                $leftFaqs = [
                                    [
                                        'question' => 'How long does it take to complete a project?',
                                        'answer' => 'Timelines depend on scope and complexity. During discovery we provide a clear roadmap, milestones, and regular updates so you always know what’s next.',
                                    ],
                                    [
                                        'question' => 'Do you offer customer support after project completion?',
                                        'answer' => 'Yes. We provide managed support plans and on-demand assistance to keep your systems secure, updated, and high-performing.',
                                    ],
                                    [
                                        'question' => 'Do you help with cloud or DevOps architecture?',
                                        'answer' => 'Absolutely. Our engineers design scalable architectures, automate deployments, and optimise costs across AWS, Azure, and Google Cloud.',
                                    ],
                                ];
                            @endphp

                            @foreach ($leftFaqs as $index => $item)
                                @php
                                    $collapseId = 'faqLeft-' . ($index + 1);
                                @endphp
                                <div class="accordion-item">
                                    <button class="faq-title{{ $index === 0 ? '' : ' collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                        {{ $item['question'] }}
                                    </button>
                                    <div id="{{ $collapseId }}"
                                        class="collapse{{ $index === 0 ? ' show' : '' }}"
                                        data-bs-parent="#faqSecondaryLeft">
                                        <div class="accordion-body faq-text">{{ $item['answer'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="accordion tj-faq" id="faqSecondaryRight">
                            @php
                                $rightFaqs = [
                                    [
                                        'question' => 'Can you integrate with existing systems?',
                                        'answer' => 'Yes. We regularly integrate ERP, POS, CRM, and legacy systems via secure APIs or middleware so data flows seamlessly.',
                                    ],
                                    [
                                        'question' => 'Do you help with digital strategy or product discovery?',
                                        'answer' => 'We collaborate on product strategy, user research, and technical feasibility to ensure every build solves the right problem.',
                                    ],
                                    [
                                        'question' => 'What industries do you serve?',
                                        'answer' => 'We serve fintech, retail, logistics, healthtech, agritech, and professional services—any sector seeking dependable digital transformation.',
                                    ],
                                ];
                            @endphp

                            @foreach ($rightFaqs as $index => $item)
                                @php
                                    $collapseId = 'faqRight-' . ($index + 1);
                                @endphp
                                <div class="accordion-item">
                                    <button class="faq-title{{ $index === 0 ? '' : ' collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                        {{ $item['question'] }}
                                    </button>
                                    <div id="{{ $collapseId }}"
                                        class="collapse{{ $index === 0 ? ' show' : '' }}"
                                        data-bs-parent="#faqSecondaryRight">
                                        <div class="accordion-body faq-text">{{ $item['answer'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: Additional FAQ Section -->

        <!-- start: CTA Section -->
        <section class="tj-cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="cta-area">
                            <div class="cta-content">
                                <h2 class="title title-anim">Still have questions?</h2>
                                <div class="cta-btn wow fadeInUp" data-wow-delay=".3s">
                                    <a class="tj-primary-btn btn-dark" href="{{ route('contact.show') }}">
                                        <span class="btn-text"><span>Talk to our team</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                </div>
                            </div>
                            <div class="cta-img">
                                <img src="{{ asset('assets/images/cta/cta-bg.webp') }}" alt="Get in touch">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: CTA Section -->
    </main>
@endsection
