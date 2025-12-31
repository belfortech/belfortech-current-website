@extends('layouts.app')

@php
    $breadcrumb = [
        'title' => 'Contact Us',
        'links' => [
            ['label' => 'Contact Us'],
        ],
    ];
@endphp

@section('meta_title', 'Contact Us | ' . config('app.name'))
@section('meta_description', 'Reach out to Belfor Tech Consultants for tailored HRTech, CRM, cloud, and cybersecurity solutions that accelerate your growth.')

@section('content')
    @php
        $contactConfig = config('contact.details', []);

        $contactDetails = $contactDetails ?? [
            'address' => $contactConfig['address'] ?? 'Ngong Road, Kingston Residence, 3rd Floor, Nairobi, Kenya',
            'emails' => $contactConfig['emails'] ?? ['info@belfortech.dev', 'hr@belfortech.dev'],
            'phones' => $contactConfig['phones'] ?? ['+254768262704'],
            'hours' => $contactConfig['hours'] ?? 'Mon-Fri 09am-6pm (EAT)',
        ];

        $contactDetails['emails'] = array_values(array_filter($contactDetails['emails'] ?? []));
        $contactDetails['phones'] = array_values(array_filter($contactDetails['phones'] ?? []));

        $serviceOptions = $serviceOptions
            ?? array_values(array_filter(collect(config('services.items', []))
                ->pluck('short_label')
                ->unique()
                ->toArray()));

        if (empty($serviceOptions)) {
            $serviceOptions = config('contact.service_options', [
                'End-to-end app development services.',
                'Mobile app development.',
                'UI/UX design.',
                'MVP & prototype development.',
            ]);
        }

        $mapEmbedUrl = $mapEmbedUrl
            ?? ($contactConfig['map_embed_url']
                ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.812187246231!2d36.8219467!3d-1.2920659!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f10d4c42ed99f%3A0xbfa1c1db822a9e49!2sNairobi!5e0!3m2!1sen!2ske!4v1700000000000!5m2!1sen!2ske');
    @endphp

    <main id="primary" class="site-main">
        <section class="tj-contact-area section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading text-center">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".1s">
                                <i class="tji-box"></i>Contact info
                            </span>
                            <h2 class="sec-title title-anim"><span>Reach</span> Out to Us</h2>
                        </div>
                    </div>
                </div>
                <div class="row row-gap-4">
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".3s">
                            <div class="contact-icon">
                                <i class="tji-location-3"></i>
                            </div>
                            <h3 class="contact-title">Office Location</h3>
                            <p>{{ $contactDetails['address'] }}</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".5s">
                            <div class="contact-icon">
                                <i class="tji-envelop"></i>
                            </div>
                            <h3 class="contact-title">Email Us</h3>
                            <ul class="contact-list">
                                @forelse ($contactDetails['emails'] as $email)
                                    <li><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                                @empty
                                    <li><span>info@belfortech.dev</span></li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".7s">
                            <div class="contact-icon">
                                <i class="tji-phone"></i>
                            </div>
                            <h3 class="contact-title">Call Us</h3>
                            <ul class="contact-list">
                                @forelse ($contactDetails['phones'] as $phone)
                                    <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>
                                @empty
                                    <li><span>+254768262704</span></li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".9s">
                            <div class="contact-icon">
                                <i class="tji-clock-two"></i>
                            </div>
                            <h3 class="contact-title">Office Hours</h3>
                            <p>{{ $contactDetails['hours'] }}</p>
                            <a class="text-btn" href="{{ route('contact.show') }}">
                                <span class="btn-text"><span>Book a consultation</span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="tj-contact-section-2 section-bottom-gap">
            <div class="container">
                <div class="row gy-5">
                    <div class="col-lg-6">
                        <div class="contact-form wow fadeInUp" data-wow-delay=".1s">
                            <h3 class="title">Feel free to get in touch or request a call back.</h3>

                            @if (session('status'))
                                <div class="alert alert-success mt-3" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger mt-3" role="alert">
                                    We could not submit your message. Please review the highlighted fields and try again.
                                </div>
                            @endif

                            <form method="POST" action="{{ route('contact.submit') }}" novalidate>
                                @csrf
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="text" name="name" value="{{ old('name') }}" required>
                                            <label class="cf-label">Full Name <span>*</span></label>
                                            @error('name')
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="email" name="email" value="{{ old('email') }}" required>
                                            <label class="cf-label">Email Address <span>*</span></label>
                                            @error('email')
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="tel" name="phone" value="{{ old('phone') }}">
                                            <label class="cf-label">Phone Number</label>
                                            @error('phone')
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-input">
                                            <input type="text" name="company" value="{{ old('company') }}">
                                            <label class="cf-label">Company / Organisation</label>
                                            @error('company')
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-input">
                                            <div class="tj-nice-select-box">
                                                <div class="tj-select">
                                                    <select name="service" class="form-select">
                                                        <option value="">Select a service of interest</option>
                                                        @foreach ($serviceOptions as $option)
                                                            <option value="{{ $option }}" @selected(old('service') === $option)>{{ $option }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            @error('service')
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-input message-input">
                                            <textarea name="message" id="message" required>{{ old('message') }}</textarea>
                                            <label class="cf-label">How can we help? <span>*</span></label>
                                            @error('message')
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check mb-4">
                                            <input class="form-check-input" type="checkbox" value="1" name="consent" id="contact-consent" @checked(old('consent')) required>
                                            <label class="form-check-label" for="contact-consent">
                                                I agree to be contacted by Belfor Tech Consultants about my enquiry.
                                            </label>
                                            @error('consent')
                                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="submit-btn">
                                        <button class="tj-primary-btn" type="submit">
                                            <span class="btn-text"><span>Submit Now</span></span>
                                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="map-area wow fadeInUp" data-wow-delay=".3s">
                            <iframe src="{{ $mapEmbedUrl }}" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="contact-info-card mt-4 wow fadeInUp" data-wow-delay=".4s">
                            <h4 class="title mb-3">Need a faster response?</h4>
                            <p class="mb-3">Book a discovery call and our consultants will walk you through the best mix of HRTech, CRM, and cloud solutions for your team.</p>
                            @if (!empty($contactDetails['phones']))
                                <a class="text-btn" href="tel:{{ preg_replace('/[^0-9+]/', '', $contactDetails['phones'][0]) }}">
                                    <span class="btn-text"><span>{{ $contactDetails['phones'][0] }}</span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
