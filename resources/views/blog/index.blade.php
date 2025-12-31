@extends('layouts.app')

@php($breadcrumb = [
    'title' => 'Insights & Ideas',
    'links' => [
        ['label' => 'Insights & Ideas'],
    ],
])

@section('meta_title', 'Insights & Ideas | ' . config('app.name'))
@section('meta_description', 'Explore the latest insights, guides, and stories from Belfor Tech Consultants. Stay ahead with tips on HRTech, CRM, cloud, cybersecurity, and data innovation.')

@section('content')
<main id="primary" class="site-main">
    <section class="blog-grid section-gap">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="sec-heading-wrap sec-heading-centered">
                        <div class="sec-heading style-3">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".2s"><i class="tji-box"></i>Insights &amp; Ideas</span>
                            <h2 class="sec-title text-anim">The Ultimate Resource.</h2>
                        </div>
                        <p class="wow fadeInUp" data-wow-delay=".3s">Explore our latest thinking on HRTech, CRM, cloud transformation, cybersecurity, and data innovation for enterprises.</p>
                    </div>
                </div>
            </div>
            <div class="row row-gap-4">
                @forelse ($posts as $post)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <article class="blog-card wow fadeInUp" data-wow-delay=".2s">
                            <div class="blog-card-thumb">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    <img src="{{ $post->featured_image ? asset($post->featured_image) : asset('assets/images/blog/blog-1.webp') }}" alt="{{ $post->title }}">
                                </a>
                                <span class="blog-card-date">
                                    {{ optional($post->published_at)->format('M d, Y') ?? $post->created_at->format('M d, Y') }}
                                </span>
                            </div>
                            <div class="blog-card-content">
                                <h3 class="title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                                <p>{{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 130) }}</p>
                                <a class="text-btn" href="{{ route('blog.show', $post->slug) }}">
                                    <span class="btn-text"><span>Read Story</span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state text-center wow fadeInUp" data-wow-delay=".2s">
                            <h3>No articles published yet</h3>
                            <p>New insights are on the way. Check back soon or subscribe to our newsletter for updates.</p>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="blog-pagination wow fadeInUp" data-wow-delay=".3s">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
