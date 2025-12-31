<!-- start: Footer Section -->
<footer class="tj-footer-section footer-2 h5-footer h10-footer section-gap-x">

  <div class="footer-main-area">
    <div class="container">
      <div class="row justify-content-between">
        <div class="col-xl-3 col-lg-3 col-md-6">
          <div class="footer-widget footer-col-1">
            @if (!empty($footerCta['title']))
              <h4 class="h10-footer-title text-anim">
                {{ $footerCta['title'] }}
              </h4>
            @endif
            @if (!empty($footerCta['email']))
              <a class="text-btn wow fadeInUp" data-wow-delay=".3s" href="{{ $footerCta['email_url'] ?? ('mailto:' . $footerCta['email']) }}">
                <span class="btn-text"><span>{{ $footerCta['email'] }}</span></span>
              </a>
            @endif
            <div class="bg-shape-widget wow fadeInUpBig" data-wow-delay=".7s">
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-6">
          <div class="footer-widget footer-col-2 widget-nav-menu wow fadeInUp" data-wow-delay=".3s">
            <h5 class="title">Explore</h5>
            <ul>
              <li><a href="{{ route('about') }}">About us</a></li>
              <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
              <li><a href="{{ route('careers.index') }}">Careers</a></li>
              <li><a href="{{ route('blog.index') }}">Insights & Ideas</a></li>
              <li><a href="{{ route('contact.show') }}">Contact</a></li>
            </ul>
          </div>
        </div>
        <div class="col-xl-4 col-lg-3 col-md-6">
          <div class="footer-widget footer-col-3 widget-nav-menu wow fadeInUp" data-wow-delay=".5s">
            <h5 class="title">Services</h5>
            <ul>
              @foreach ($footerServiceLinks as $link)
                @php
                    $serviceUrl = $link['url'] ?? null;
                    if (! $serviceUrl && ! empty($link['service_slug'])) {
                        $serviceUrl = route('services.show', $link['service_slug']);
                    }
                @endphp
                @if ($serviceUrl)
                  <li><a href="{{ $serviceUrl }}">{{ $link['label'] }}</a></li>
                @endif
              @endforeach
            </ul>
          </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6">
          <div class="footer-widget widget-contact wow fadeInUp" data-wow-delay=".7s">
            <h5 class="title">Our Office</h5>
            <div class="footer-contact-info">
              <div class="contact-item">
                <span>{{ $footerOffice['address'] }}</span>
              </div>
              <div class="contact-item">
                @if (!empty($footerOffice['phone']))
                  <a href="{{ $footerOffice['phone_url'] ?? ('tel:' . $footerOffice['phone']) }}">P: {{ $footerOffice['phone'] }}</a>
                @endif
                @if (!empty($footerOffice['email']))
                  <a href="{{ $footerOffice['email_url'] ?? ('mailto:' . $footerOffice['email']) }}">M: {{ $footerOffice['email'] }}</a>
                @endif
              </div>
              @if (!empty($footerOffice['hours']))
                <div class="contact-item">
                  <span><i class="tji-clock"></i> {{ $footerOffice['hours'] }}</span>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="h10-footer-subscribe-wrapper wow fadeInUp" data-wow-delay=".5s">
    <div class="container">
      <div class="row align-items-end">
        <div class="col-12 col-lg-4 col-xl-5">
          <div class="award-logo-area ">
            @foreach ($footerAwards as $award)
              <div class="award-logo">
                <img src="{{ asset($award['image']) }}" alt="{{ $award['alt'] }}">
              </div>
            @endforeach
          </div>

        </div>
        <div class="col-12 col-lg-8 col-xl-7">
          <div class="footer-subscribe h5-footer-subscribe">
            <h3 class="title text-anim">Subscribe to Our Newsletter.</h3>
            <p class="text-muted mb-3">Monthly insights on HRTech, cloud, and AI innovation. No spam—just practical playbooks.</p>
            @if (session('status'))
              <p class="text-success small mb-3">{{ session('status') }}</p>
            @endif
            <div class="subscribe-form">
              <form action="{{ route('newsletter.subscribe') }}" method="POST">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your work email" required aria-label="Email address for newsletter">
                @error('email')
                  <span class="text-danger small d-block mt-2">{{ $message }}</span>
                @enderror
                <button class="tj-primary-btn d-none d-sm-flex" type="submit">
                  <span class="btn-text"><span>Subscribe</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </button>
                <label for="newsletter-consent">
                  <input id="newsletter-consent" name="consent" type="checkbox" required>
                  I agree to receive emails and accept the <a href="{{ route('privacy') }}">Privacy Policy</a>.
                </label>
                <button class="tj-primary-btn d-flex d-sm-none" type="submit">
                  <span class="btn-text"><span>Subscribe</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="tj-copyright-area-2 h5-footer-copyright">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="copyright-content-area">
            <div class="copyright-text">
              <p>&copy; {{ now()->year }} <a href="{{ url('/') }}" target="_blank">Belfor Tech Consultants</a>. All rights reserved.</p>
            </div>
            <div class="social-links style-3">
              <ul>
                @foreach ($footerSocialLinks as $link)
                  <li><a href="{{ $link['url'] }}" target="_blank"><i class="{{ $link['icon'] }}"></i></a></li>
                @endforeach
              </ul>
            </div>
            <div class="copyright-menu">
              <ul>
                @foreach ($footerLegalLinks as $link)
                  <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="bg-shape-1">
    <img src="{{ asset('assets/images/shape/pattern-2.svg') }}" alt="">
  </div>
  <div class="bg-shape-2">
    <img src="{{ asset('assets/images/shape/pattern-3.svg') }}" alt="">
  </div>
  <div class="bg-shape-4 wow fadeInUpBig" data-wow-delay=".8s">
    <img src="{{ asset('assets/images/shape/h10-footer-shape-blur-2.svg') }}" alt="">
  </div>
</footer>
<!-- end: Footer Section -->
