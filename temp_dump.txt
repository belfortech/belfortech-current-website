@php
    $branding = $branding ?? [
        'home_url' => url('/'),
        'logo_primary' => asset('assets/images/logos/logo-color.png'),
        'logo_primary_alt' => 'Belfor Tech Consultants primary logo',
        'logo_mark' => asset('assets/images/logos/logo-2.webp'),
        'logo_mark_alt' => 'Belfor Tech Consultants mark',
    ];

    $headerContact = $headerContact ?? [
        'phone' => '+254725784855',
        'email' => 'info@belfortech.dev',
        'address' => '993 Renner Burg, West Rond, MT 94251-030',
        'hours' => 'Mon-Fri 09am-6pm',
    ];

    $socialLinks = $socialLinks ?? [
        ['icon' => 'fa-brands fa-facebook-f', 'url' => 'https://www.facebook.com/'],
        ['icon' => 'fa-brands fa-instagram', 'url' => 'https://www.instagram.com/'],
        ['icon' => 'fa-brands fa-x-twitter', 'url' => 'https://x.com/'],
        ['icon' => 'fa-brands fa-linkedin-in', 'url' => 'https://www.linkedin.com/'],
    ];

    $homeDemos = $homeDemos ?? [
        ['title' => 'Homepage', 'url' => url('/'), 'image' => 'assets/images/header/demo/home-1.webp', 'image_alt' => 'Belfor home layout preview'],
    ];

    $pageCategories = $pageCategories ?? [
        [
            'title' => 'Main Pages',
            'items' => [
                ['label' => 'About us', 'url' => 'about.html'],
                ['label' => 'Our history', 'url' => 'history.html', 'badge' => ['text' => 'HOT', 'class' => 'mega-menu-badge-hot']],
                ['label' => 'Team', 'url' => 'team.html'],
                ['label' => 'Team details', 'url' => 'team-details.html'],
                ['label' => 'Careers', 'url' => 'careers.html', 'badge' => ['text' => 'NEW']],
                ['label' => 'Careers details', 'url' => 'careers-details.html'],
                ['label' => 'Pricing plan', 'url' => 'pricing.html'],
                ['label' => 'Feedbacks', 'url' => '#'],
                ['label' => 'Faq', 'url' => 'faq.html'],
                ['label' => 'Contact', 'url' => route('contact.show')],
            ],
        ],
        [
            'title' => 'Other Pages',
            'items' => [
                ['label' => 'Services', 'url' => 'service.html'],
                ['label' => 'Service details', 'url' => 'service-details.html'],
                ['label' => 'Portfolio', 'url' => 'portfolio.html'],
                ['label' => 'Portfolio details', 'url' => 'portfolio-details.html'],
                ['label' => 'Error 404', 'url' => 'error.html'],
                ['label' => 'Blog grid', 'url' => route('blog.index'), 'badge' => ['text' => 'NEW']],
                ['label' => 'Blog standard', 'url' => route('blog.index')],
                ['label' => 'Blog details', 'url' => route('blog.index')],
                ['label' => 'Term & conditions', 'url' => 'terms-and-conditions.html'],
                ['label' => 'Recognition', 'url' => '#', 'badge' => ['text' => 'NEW']],
            ],
        ],
        [
            'title' => 'Shop Pages',
            'items' => [
                ['label' => 'Shop', 'url' => 'shop.html', 'badge' => ['text' => 'HOT', 'class' => 'mega-menu-badge-hot']],
                ['label' => 'Shop details', 'url' => 'shop-details.html'],
                ['label' => 'Cart', 'url' => 'cart.html'],
                ['label' => 'Checkout', 'url' => 'checkout.html'],
                ['label' => 'Wishlist', 'url' => 'wishlist.html', 'badge' => ['text' => 'NEW']],
                ['label' => 'Login', 'url' => 'login.html'],
                ['label' => 'Tracking', 'url' => '#'],
                ['label' => 'Order confirm', 'url' => '#'],
                ['label' => 'Registration', 'url' => 'login.html'],
                ['label' => 'Coming soon', 'url' => '#'],
            ],
        ],
    ];

    $pageFeature = $pageFeature ?? [
        'title' => 'Modern',
        'subtitle' => 'Home Makeover',
        'phone_label' => '+254725784855',
        'phone_url' => 'tel:+254725784855',
        'image' => 'assets/images/service/service-ad.webp',
        'image_alt' => 'Team collaborating on digital strategy',
    ];

    $servicesMegaMenu = $servicesMegaMenu ?? [
        ['icon' => 'tji-service-1', 'label' => 'End-to-end app development services.', 'url' => 'service-details.html'],
        ['icon' => 'tji-service-2', 'label' => 'Mobile app development.', 'url' => 'service-details.html'],
        ['icon' => 'tji-service-3', 'label' => 'UI/UX design.', 'url' => 'service-details.html'],
        ['icon' => 'tji-service-5', 'label' => 'MVP & prototype development.', 'url' => 'service-details.html'],
    ];

    $portfolioMenu = $portfolioMenu ?? [
        [
            'icon' => 'tji-service-1',
            'label' => 'Ontap Global Workspace',
            'url' => 'https://ontapke.com/',
            'target' => '_blank',
            'rel' => 'noopener',
        ],
    ];

    $primaryNav = $primaryNav ?? [
        ['label' => 'Home', 'url' => url('/'), 'active' => request()->is('/')],
        ['label' => 'About Us', 'url' => 'about.html', 'type' => 'mega-pages', 'class' => 'has-dropdown'],
        ['label' => 'Services', 'url' => 'service.html', 'type' => 'mega-services', 'class' => 'has-dropdown'],
        ['label' => 'Platforms', 'type' => 'dropdown', 'class' => 'has-dropdown', 'items' => $portfolioMenu],
        ['label' => 'Blogs', 'url' => route('blog.index')],
        ['label' => 'Contact', 'url' => route('contact.show')],
    ];

    $headerCta = $headerCta ?? [
        'label' => "Let's Talk",
        'url' => route('contact.show'),
    ];

    $sanitizePhone = static fn (string $phone): string => preg_replace('/[^0-9+]/', '', $phone);
@endphp

<!-- start: Hamburger Menu -->
<div class="hamburger-area d-lg-none">
  <div class="hamburger_bg"></div>
  <div class="hamburger_wrapper">
    <div class="hamburger_inner">
      <div class="hamburger_top d-flex align-items-center justify-content-between">
        <div class="hamburger_logo">
          <a href="{{ $branding['home_url'] }}" class="mobile_logo">
            <img src="{{ $branding['logo_mark'] }}" alt="{{ $branding['logo_mark_alt'] }}">
          </a>
        </div>
        <div class="hamburger_close">
          <button class="hamburger_close_btn"><i class="fa-thin fa-times"></i></button>
        </div>
      </div>
      <div class="hamburger-search-area">
        <h5 class="hamburger-title">Search Now!</h5>
        <div class="hamburger_search">
          <form method="get" action="{{ $branding['home_url'] }}">
            <button type="submit"><i class="tji-search"></i></button>
            <input type="search" autocomplete="off" name="s" value="" placeholder="Search here...">
          </form>
        </div>
      </div>
      <div class="hamburger_menu">
        <div class="mobile_menu"></div>
      </div>
      <div class="hamburger-infos">
        <h5 class="hamburger-title">Contact Info</h5>
        <div class="contact-info">
          <div class="contact-item">
            <span class="subtitle">Phone</span>
            <a class="contact-link" href="tel:{{ $sanitizePhone($headerContact['phone']) }}">{{ $headerContact['phone'] }}</a>
          </div>
          <div class="contact-item">
            <span class="subtitle">Email</span>
            <a class="contact-link" href="mailto:{{ $headerContact['email'] }}">{{ $headerContact['email'] }}</a>
          </div>
          <div class="contact-item">
            <span class="subtitle">Location</span>
            <span class="contact-link">{{ $headerContact['address'] }}</span>
          </div>
        </div>
      </div>
    </div>
    <div class="hamburger-socials">
      <h5 class="hamburger-title">Follow Us</h5>
      <div class="social-links style-3">
        <ul>
          @foreach ($socialLinks as $link)
            <li><a href="{{ $link['url'] }}" target="_blank"><i class="{{ $link['icon'] }}"></i></a></li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>
<!-- end: Hamburger Menu -->

<!-- start: Header Area -->
<header class="header-area header-3 h10-header header-absolute header-sticky section-gap-x">

  <div class="header-bottom">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="header-wrapper">
            <!-- site logo -->
            <div class="site_logo">
              <a class="logo" href="{{ $branding['home_url'] }}"><img src="{{ $branding['logo_primary'] }}" alt="{{ $branding['logo_primary_alt'] }}"></a>
            </div>

            <!-- navigation -->
            <div class="menu-area d-none d-lg-inline-flex align-items-center">
              <nav id="mobile-menu" class="mainmenu">
                <ul>
                  @foreach ($primaryNav as $item)
                    @php
                        $itemClass = $item['class'] ?? '';
                        $isActive = $item['active'] ?? false;
                        $type = $item['type'] ?? null;
                        $hasDropdown = in_array($type, ['mega-home', 'mega-pages', 'mega-services', 'dropdown'], true);
                        $itemBadge = $item['badge'] ?? null;
                        $classParts = [];
                        if ($itemClass) {
                            $classParts[] = $itemClass;
                        }
                        if ($hasDropdown) {
                            $classParts[] = 'has-dropdown';
                        }
                        if (!empty($itemBadge['text'])) {
                            $classParts[] = 'has-badge';
                        }
                        if ($isActive) {
                            $classParts[] = 'current-menu-ancestor';
                        }
                        $classAttribute = implode(' ', array_unique(array_filter($classParts)));
                    @endphp
                    <li @if($classAttribute !== '') class="{{ $classAttribute }}" @endif>
                      <a href="{{ $item['url'] ?? '#' }}"
                         @if(!empty($item['target'])) target="{{ $item['target'] }}" @endif
                         @if(!empty($item['rel'])) rel="{{ $item['rel'] }}" @endif>
                        @if (!empty($item['icon']))
                          <span class="menu-icon"><i class="{{ $item['icon'] }}"></i></span>
                        @endif
                        <span class="menu-label">{{ $item['label'] }}</span>
                        @if (!empty($itemBadge['text']))
                          <span class="mega-menu-badge tj-zoom-in-out-anim {{ $itemBadge['class'] ?? '' }}">{{ $itemBadge['text'] }}</span>
                        @endif
                      </a>

                      @if ($type === 'mega-home')
                        <ul class="sub-menu header__mega-menu mega-menu">
                          <li>
                            <div class="mega-menu-wrapper">
                              <div class="container-fluid gap-60-25">
                                <div class="row">
                                  @foreach ($homeDemos as $demo)
                                    <div class="col-xl-3 col-lg-3 col-12">
                                      <div class="tj-demo-thumb {{ $demo['wrapper_class'] ?? '' }}">
                                        <div class="image">
                                          <img src="{{ asset($demo['image']) }}" alt="{{ $demo['image_alt'] }}">
                                          @if (!empty($demo['is_new']))
                                            <h6 class="tj-demo-badge tj-zoom-in-out-anim">
                                              New
                                            </h6>
                                          @endif
                                          <div class="tj-demo-button">
                                            <a href="{{ $demo['url'] }}" class="tj-primary-btn header_btn">
                                              <span class="btn-text"><span>View demo</span></span>
                                              <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                            </a>
                                          </div>
                                        </div>
                                        <h6 class="tj-demo-title"><a href="{{ $demo['url'] }}">{{ $demo['title'] }}</a></h6>
                                      </div>
                                    </div>
                                  @endforeach
                                </div>
                              </div>
                            </div>
                          </li>
                        </ul>
                      @elseif ($type === 'mega-pages')
                        <ul class="sub-menu header__mega-menu mega-menu mega-menu-pages">
                          <li>
                            <div class="mega-menu-wrapper">
                              @foreach ($pageCategories as $category)
                                <div class="mega-menu-pages-single">
                                  <div class="mega-menu-pages-single-inner">
                                    <h6 class="mega-menu-title">{{ $category['title'] }}</h6>
                                    <div class="mega-menu-list">
                                      @foreach ($category['items'] as $link)
                                        @php
                                            $linkTarget = $link['target'] ?? null;
                                            $linkRel = $link['rel'] ?? ($linkTarget === '_blank' ? 'noopener' : null);
                                        @endphp
                                        <a href="{{ $link['url'] }}" @if($linkTarget) target="{{ $linkTarget }}" @endif @if($linkRel) rel="{{ $linkRel }}" @endif>
                                          {{ $link['label'] }}
                                          @if (!empty($link['badge']))
                                            <span class="mega-menu-badge tj-zoom-in-out-anim {{ $link['badge']['class'] ?? '' }}">
                                              {{ $link['badge']['text'] }}
                                            </span>
                                          @endif
                                        </a>
                                      @endforeach
                                    </div>
                                  </div>
                                </div>
                              @endforeach
                              <div class="col-12 col-lg-3 mega-menu-pages-single">
                                <div class="mega-menu-pages-single-inner">
                                  <div class="feature-box">
                                    <div class="feature-content">
                                      <h2 class="title">{{ $pageFeature['title'] }}</h2>
                                      <span>{{ $pageFeature['subtitle'] }}</span>
                                      <a class="read-more feature-contact" href="{{ $pageFeature['phone_url'] }}">
                                        <i class="tji-phone-3"></i>
                                        <span>{{ $pageFeature['phone_label'] }}</span>
                                      </a>
                                    </div>
                                    <div class="feature-images">
                                      <img src="{{ asset($pageFeature['image']) }}" alt="{{ $pageFeature['image_alt'] }}">
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </li>
                        </ul>
                      @elseif ($type === 'mega-services')
                        <ul class="sub-menu  mega-menu-service">
                          @foreach ($servicesMegaMenu as $service)
                            <li>
                              <a class="mega-menu-service-single" href="{{ $service['url'] }}">
                                <span class="mega-menu-service-icon">
                                  <i class="{{ $service['icon'] }}"></i>
                                </span>
                                <span class="mega-menu-service-title">{{ $service['label'] }}</span>
                                <span class="mega-menu-service-nav"><i class="tji-arrow-right-long"></i><i class="tji-arrow-right-long"></i></span>
                              </a>
                            </li>
                          @endforeach
                        </ul>
                      @elseif ($type === 'dropdown')
                        @php($children = $item['items'] ?? [])
                        @if (!empty($children))
                          <ul class="sub-menu">
                            @foreach ($children as $child)
                              <li>
                                @php
                                    $childHasIcon = !empty($child['icon']);
                                @endphp
                                <a href="{{ $child['url'] }}"
                                   @if(!empty($child['target'])) target="{{ $child['target'] }}" @endif
                                   @if(!empty($child['rel'])) rel="{{ $child['rel'] }}" @endif
                                   @class([
                                      'platform-menu-card' => $childHasIcon,
                                      'has-badge' => !empty($child['badge']['text']),
                                   ])>
                                  @if ($childHasIcon)
                                    <span class="platform-menu-card__icon">
                                      <i class="{{ $child['icon'] }}"></i>
                                    </span>
                                    <span class="platform-menu-card__label">{{ $child['label'] }}</span>
                                    <span class="platform-menu-card__arrow">
                                      <i class="tji-arrow-up-right"></i>
                                    </span>
                                  @else
                                    <span class="menu-label">{{ $child['label'] }}</span>
                                  @endif
                                  @if (!empty($child['badge']['text']))
                                    <span class="mega-menu-badge tj-zoom-in-out-anim {{ $child['badge']['class'] ?? '' }}">{{ $child['badge']['text'] }}</span>
                                  @endif
                                </a>
                              </li>
                            @endforeach
                          </ul>
                        @endif
                      @endif
                    </li>
                  @endforeach
                </ul>
              </nav>
            </div>

            <!-- header right info -->
            <div class="header-right-item d-none d-lg-inline-flex">
              <div class="header-search">
                <button class="search">
                  <i class="tji-search"></i>
                </button>
                <button type="button" class="search_close_btn">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </button>
              </div>
              @if (!empty($headerCta['label']) && !empty($headerCta['url']))
                <div class="header-button">
                  <a class="tj-primary-btn" href="{{ $headerCta['url'] }}">
                    <span class="btn-text"><span>{{ $headerCta['label'] }}</span></span>
                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                  </a>
                </div>
              @endif
              <div class="header-button ms-3">
                @auth
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="tj-primary-btn tj-primary-btn--outline">
                      <span class="btn-text"><span>Sign out</span></span>
                      <span class="btn-icon"><i class="tji-logout"></i></span>
                    </button>
                  </form>
                @else
                  <a class="tj-primary-btn tj-primary-btn--outline" href="{{ route('login') }}">
                    <span class="btn-text"><span>Sign in</span></span>
                    <span class="btn-icon"><i class="tji-user"></i></span>
                  </a>
                @endauth
              </div>
            </div>

            <!-- menu bar -->
            <div class="menu_bar mobile_menu_bar d-lg-none">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Search Popup -->
    <div class="search_popup">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-8">
            <div class="tj_search_wrapper">
              <div class="search_form">
                <form action="#">
                  <div class="search_input">
                    <div class="search-box">
                      <input class="search-form-input" type="text" placeholder="Type Words and Hit Enter" required="">
                      <button type="submit">
                        <i class="tji-search"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
<!-- end: Header Area -->
