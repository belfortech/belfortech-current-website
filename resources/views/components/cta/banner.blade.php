@props([
    'title',
    'sectionClass' => 'tj-cta-section',
    'buttonLabel' => 'Get Started Now',
    'buttonUrl' => '#',
    'buttonClass' => 'tj-primary-btn btn-dark',
    'image' => null,
    'imageAlt' => 'Collaboration for digital success',
    'wowDelay' => '.6s',
    'subtitle' => null,
])

@php
    $image = $image ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '//']) ? $image : asset($image)) : asset('assets/images/cta/cta-bg.webp');
@endphp

<section {{ $attributes->merge(['class' => $sectionClass]) }}>
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="cta-area">
          <div class="cta-content">
            @if ($subtitle)
              <span class="subtitle">{{ $subtitle }}</span>
            @endif
            <h2 class="title title-anim">{{ $title }}</h2>
            <div class="cta-btn wow fadeInUp" data-wow-delay="{{ $wowDelay }}">
              <a class="{{ $buttonClass }}" href="{{ $buttonUrl }}">
                <span class="btn-text"><span>{{ $buttonLabel }}</span></span>
                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
              </a>
            </div>
          </div>
          <div class="cta-img">
            <img src="{{ $image }}" alt="{{ $imageAlt }}">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
