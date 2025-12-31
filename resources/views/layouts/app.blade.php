<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!--========= Required meta tags =========-->
    @php
        $metaTitle = trim($__env->yieldContent('meta_title', config('app.name') . " | Best Tech company in Kenya | HR CRM Software Solutions in Kenya | Nairobi's Top Tech Company | Top Kenya Tech Startup"));
        $metaDescription = trim($__env->yieldContent('meta_description', "Belfor Tech Consultants delivers top HRTech CRM, cloud, cybersecurity & data solutions in Kenya. Streamlined pricing, expert team, and enterprise-grade results in Nairobi & beyond."));
        $metaRobots = trim($__env->yieldContent('meta_robots', 'index, follow'));
        $metaImage = $__env->yieldContent('meta_image', asset('assets/images/logos/logo-color.png'));

        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Tech Company in Kenya',
            'name' => 'Belfor Tech Consultants',
            'url' => url('/'),
            'logo' => asset('assets/images/logos/logo-color.png'),
            'sameAs' => [
                'https://www.facebook.com/belfortechconsultants',
                'https://www.instagram.com/belfortech_consultants/',
                'https://x.com/belfor_tech',
                'https://www.linkedin.com/company/belfor-tech-consultant/',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+254-808-909-1313',
                'contactType' => 'customer service',
                'areaServed' => 'KE',
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Ngong Road, Kingston Residence, 3rd Floor, Nairobi, Kenya',
                'addressLocality' => 'Kenya',
                'addressRegion' => 'MT',
                'postalCode' => '00200',
                'addressCountry' => 'KE',
            ],
        ];

        $siteData = \App\Support\SiteData::resolve(get_defined_vars());
        extract($siteData, EXTR_SKIP);
    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $metaRobots }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="author" content="Belfor Tech Consultants">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <script type="application/ld+json">
        {!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

  <!-- Site Title -->
<title>{{ $metaTitle }}</title>

  <!-- Additional Meta -->
  <meta name="keywords" content="{{ implode(', ', array_filter([$metaTitle, 'Belfor Tech Consultants', 'HRTech', 'Cloud', 'Cybersecurity', 'Kenya Tech'])) }}">
  <meta name="theme-color" content="#020e0d">
  <link rel="preconnect" href="{{ url('/') }}">
  <link rel="dns-prefetch" href="{{ url('/') }}">

  <!-- Place favicon.ico in the root directory -->
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/fav.png') }}">

  <!-- CSS here -->
  @php
      $styleAssets = [
          'assets/css/bootstrap.min.css',
          'assets/css/font-awesome-pro.min.css',
          'assets/css/animate.min.css',
          'assets/css/bexon-icons.css',
          'assets/css/nice-select.css',
          'assets/css/swiper.min.css',
          'assets/css/venobox.min.css',
          'assets/css/odometer-theme-default.css',
          'assets/css/meanmenu.css',
          'assets/css/main.css',
      ];
  @endphp
  @foreach ($styleAssets as $style)
      <link rel="preload" href="{{ asset($style) }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
      <noscript><link rel="stylesheet" href="{{ asset($style) }}"></noscript>
  @endforeach
  @stack('styles')
  @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>

<body>
  <div class="body-overlay"></div>

  <!-- Preloader Start -->
  <div class="tj-preloader is-loading">
    <div class="tj-preloader-inner">
      <div class="tj-preloader-ball-wrap">
        <div class="tj-preloader-ball-inner-wrap">
          <div class="tj-preloader-ball-inner">
            <div class="tj-preloader-ball"></div>
          </div>
          <div class="tj-preloader-ball-shadow"></div>
        </div>
        <div id="tj-weave-anim" class="tj-preloader-text">Belfor Tech......</div>
      </div>
    </div>
    <div class="tj-preloader-overlay"></div>
  </div>
  <!-- Preloader end -->

  <!-- back to top start -->
  <div id="tj-back-to-top"><span id="tj-back-to-top-percentage"></span></div>
  <!-- back to top end -->

  <!-- start: magic cursor -->
  <div id="magic-cursor">
    <div id="ball"></div>
  </div>
  <!-- end: magic cursor -->

  <!-- start: Search Popup -->
  <div class="search-popup-overlay"></div>
  <!-- end: Search Popup -->

    @unless (request()->routeIs('dashboard.*'))
        @include('layouts.partials.header', compact('branding', 'headerContact', 'socialLinks', 'homeDemos', 'pageCategories', 'pageFeature', 'servicesMegaMenu', 'primaryNav', 'headerCta', 'serviceListingUrl', 'serviceDetailUrl'))
    @endunless

  <div id="smooth-wrapper">
    <div id="smooth-content">
      @php
          $breadcrumbData = $breadcrumb ?? null;

          if (! $breadcrumbData && ($sectionTitle = trim($__env->yieldContent('breadcrumb_title')))) {
              $breadcrumbData = [
                  'title' => $sectionTitle,
                  'links' => $breadcrumb_links ?? [],
              ];
          }

          if (! $breadcrumbData && ! request()->routeIs('home')) {
              $segments = array_filter(explode('/', trim(request()->path(), '/')));
              if (! empty($segments)) {
                  $links = [];
                  $pathAccumulator = '';
                  $count = count($segments);
                  foreach ($segments as $index => $segment) {
                      $pathAccumulator .= '/' . $segment;
                      $label = \Illuminate\Support\Str::title(str_replace('-', ' ', $segment));

                      $links[] = [
                          'label' => $label,
                          'url' => $index === $count - 1 ? null : url($pathAccumulator),
                      ];
                  }

                  $breadcrumbData = [
                      'title' => $links[ $count - 1 ]['label'] ?? config('app.name'),
                      'links' => $links,
                  ];
              }
          }

          if (! empty($breadcrumbData) && empty($breadcrumbData['links'])) {
              $breadcrumbData['links'] = [
                  ['label' => $breadcrumbData['title']],
              ];
          }
      @endphp

      @if (!request()->routeIs('home') && !request()->routeIs('dashboard.*') && !empty($breadcrumbData['title']))
          <div class="space-for-header"></div>
          @include('layouts.partials.breadcrumb', ['breadcrumb' => $breadcrumbData])
      @endif

      @yield('content')

      @unless (request()->routeIs('dashboard.*'))
          @include('layouts.partials.footer', [
              'footerCta' => $footerCta,
              'footerServiceLinks' => $footerServiceLinks,
              'footerResourceLinks' => $footerResourceLinks,
              'footerOffice' => $footerOffice,
              'footerAwards' => $footerAwards,
              'footerSocialLinks' => $footerSocialLinks,
              'footerLegalLinks' => $footerLegalLinks,
              'newsletterForm' => $newsletterForm,
              'copyright' => $copyright,
          ])
      @endunless
    </div>

    @includeWhen(config('chatbot.enabled'), 'layouts.partials.chatbot')

  </div>
</div>
  <!-- JS here -->
  @php
      $scriptAssets = [
          'assets/js/jquery.min.js',
          'assets/js/bootstrap.bundle.min.js',
          'assets/js/gsap.min.js',
          'assets/js/ScrollSmoother.js',
          'assets/js/gsap-scroll-to-plugin.min.js',
          'assets/js/gsap-scroll-trigger.min.js',
          'assets/js/gsap-split-text.min.js',
          'assets/js/jquery.nice-select.min.js',
          'assets/js/swiper.min.js',
          'assets/js/odometer.min.js',
          'assets/js/venobox.min.js',
          'assets/js/appear.min.js',
          'assets/js/wow.min.js',
          'assets/js/meanmenu.js',
          'assets/js/imagesloaded-pkgd.js',
          'assets/js/isotope.pkgd.min.js',
          'assets/js/magiccursor.js',
          'assets/js/main.js',
      ];
  @endphp
  @foreach ($scriptAssets as $script)
      <script src="{{ asset($script) }}" defer></script>
  @endforeach
  @once
      <script>
          document.addEventListener('DOMContentLoaded', function () {
              document.querySelectorAll('img').forEach(function (img) {
                  if (img.dataset.lazyDisabled === 'true') {
                      img.setAttribute('loading', img.getAttribute('loading') || 'eager');
                      return;
                  }
                  if (!img.hasAttribute('loading')) {
                      img.setAttribute('loading', 'lazy');
                  }
                  img.setAttribute('decoding', 'async');
              });
          });
      </script>
  @endonce
  @stack('scripts')
</body>

</html>
