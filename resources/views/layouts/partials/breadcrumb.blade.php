@php
    $title = $breadcrumb['title'] ?? null;
    $links = $breadcrumb['links'] ?? [];
    $background = asset($breadcrumb['background'] ?? 'assets/images/hero/slider-2.jpg');
    $overlay = asset($breadcrumb['overlay'] ?? 'assets/images/hero/slider-2.jpg');
@endphp

@if ($title)
    <section class="tj-page-header section-gap-x" data-bg-image="{{ $background }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="tj-page-header-content text-center">
                        <h1 class="tj-page-title">{{ $title }}</h1>
                        <div class="tj-page-link">
                            <span><i class="tji-home"></i></span>
                            <span><a href="{{ route('home') }}">Home</a></span>
                            @foreach ($links as $link)
                                <span><i class="tji-arrow-right"></i></span>
                                <span>
                                    @if (!empty($link['url']))
                                        <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                                    @else
                                        <span>{{ $link['label'] }}</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-header-overlay" data-bg-image="{{ $overlay }}"></div>
    </section>
@endif
