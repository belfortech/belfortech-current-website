@extends('layouts.app')

@php($breadcrumb = [
    'title' => 'Blog Details',
    'links' => [
        ['label' => 'Insights & Ideas', 'url' => route('blog.index')],
        ['label' => $post->title],
    ],
    'background' => $post->featured_image ? asset($post->featured_image) : 'assets/images/bg/pheader-bg.webp',
])
@php($tagsList = $tagsList instanceof \Illuminate\Support\Collection ? $tagsList : collect($tagsList ?? []))
@php($categoryList = $categoryList instanceof \Illuminate\Support\Collection ? $categoryList : collect($categoryList ?? []))

@section('meta_title', ($post->meta['meta_title'] ?? $post->title) . ' | Insights by ' . config('app.name'))
@section('meta_description', $post->meta['meta_description'] ?? \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? $post->content), 155))

@section('content')
<main id="primary" class="site-main">
    <section class="blog-hero section-gap-x">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-9">
                    <div class="blog-hero-content text-center wow fadeInUp" data-wow-delay=".2s">
                        <span class="blog-hero-date">{{ optional($post->published_at)->format('F d, Y') ?? $post->created_at->format('F d, Y') }}</span>
                        <h1 class="blog-hero-title">{{ $post->title }}</h1>
                        @if ($post->excerpt)
                            <p class="blog-hero-excerpt">{{ $post->excerpt }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @if ($post->featured_image)
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="blog-hero-thumb wow fadeInUp" data-wow-delay=".3s">
                            <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}">
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="blog-details-wrapper section-gap">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-8 col-lg-8">
                    <article class="blog-details-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="blog-details-meta-top">
                            <span><i class="tji-user"></i>{{ data_get($post->meta, 'author', 'Belfor Tech Team') }}</span>
                            <span><i class="tji-calendar"></i>{{ optional($post->published_at)->format('F d, Y') ?? $post->created_at->format('F d, Y') }}</span>
                            <span><i class="tji-clock"></i>{{ data_get($post->meta, 'reading_time', '4 min read') }}</span>
                            <span><i class="tji-comment"></i>{{ data_get($post->meta, 'comments_count', '23 Comments') }}</span>
                        </div>

                        <div class="blog-details-content prose">
                            {!! $post->content !!}
                        </div>

                        <div class="blog-details-footer">
                            <div class="blog-details-tags">
                                <span class="label"><i class="tji-tag"></i> Tags:</span>
                                @foreach ($tagsList as $tag)
                                    <a class="tag-chip" href="{{ route('blog.index', ['tag' => $tag]) }}">{{ $tag }}</a>
                                @endforeach
                            </div>
                            <div class="blog-details-share">
                                <span class="label"><i class="tji-share"></i> Share:</span>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($post->title) }}" target="_blank" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="mailto:?subject={{ rawurlencode($post->title) }}&body={{ rawurlencode(url()->current()) }}" aria-label="Share by Email"><i class="fa-regular fa-envelope"></i></a>
                            </div>
                        </div>
                    </article>

                    <div class="blog-pagination-nav wow fadeInUp" data-wow-delay=".3s">
                        @if ($previousPost)
                            <a class="blog-nav-link prev" href="{{ route('blog.show', $previousPost->slug) }}"><i class="tji-arrow-left"></i> Previous</a>
                        @else
                            <span class="blog-nav-link prev disabled"><i class="tji-arrow-left"></i> Previous</span>
                        @endif

                        <a class="blog-nav-link all" href="{{ route('blog.index') }}"><i class="tji-grid"></i></a>

                        @if ($nextPost)
                            <a class="blog-nav-link next" href="{{ route('blog.show', $nextPost->slug) }}">Next <i class="tji-arrow-right"></i></a>
                        @else
                            <span class="blog-nav-link next disabled">Next <i class="tji-arrow-right"></i></span>
                        @endif
                    </div>

                    @if ($relatedPosts->isNotEmpty())
                        <section class="blog-related wow fadeInUp" data-wow-delay=".35s">
                            <div class="related-heading">
                                <span class="sub-title"><i class="tji-box"></i> Related Reads</span>
                                <h2 class="sec-title">You May Also Like</h2>
                            </div>
                            <div class="row row-gap-4">
                                @foreach ($relatedPosts as $related)
                                    <div class="col-md-6">
                                        <article class="blog-card mini">
                                            <div class="blog-card-thumb">
                                                <a href="{{ route('blog.show', $related->slug) }}">
                                                    <img src="{{ $related->featured_image ? asset($related->featured_image) : asset('assets/images/blog/blog-1.webp') }}" alt="{{ $related->title }}">
                                                </a>
                                            </div>
                                            <div class="blog-card-content">
                                                <span class="blog-card-date">{{ optional($related->published_at)->format('M d, Y') ?? $related->created_at->format('M d, Y') }}</span>
                                                <h3 class="title"><a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a></h3>
                                                <a class="text-btn" href="{{ route('blog.show', $related->slug) }}">
                                                    <span class="btn-text"><span>Read Story</span></span>
                                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                                </a>
                                            </div>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section class="blog-comment-form wow fadeInUp" data-wow-delay=".4s">
                        <h3 class="comments-title">Leave a Comment</h3>
                        <form action="#" method="POST">
                            <div class="row g-4">
                                <div class="col-12">
                                    <textarea class="form-control" rows="5" placeholder="Write your comment..." required></textarea>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" placeholder="Full name" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="email" class="form-control" placeholder="Email address" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" placeholder="Website (optional)">
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit" class="tj-primary-btn">
                                        <span class="btn-text"><span>Submit Now</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>

                <div class="col-xl-4 col-lg-4">
                    <aside class="blog-sidebar wow fadeInUp" data-wow-delay=".2s">
                        <div class="sidebar-card sidebar-search">
                            <h3 class="sidebar-title">Search here</h3>
                            <form action="{{ route('blog.index') }}" method="GET">
                                <input type="text" name="q" placeholder="Search keyword..." value="{{ request('q') }}">
                                <button type="submit"><i class="tji-search"></i></button>
                            </form>
                        </div>
                        <div class="sidebar-card">
                            <h3 class="sidebar-title">Featured posts</h3>
                            <ul class="sidebar-list">
                                @foreach ($featuredSidebar as $featured)
                                    <li>
                                        <a href="{{ route('blog.show', $featured->slug) }}">
                                            <span class="sidebar-list-title">{{ $featured->title }}</span>
                                            <span class="sidebar-list-date">{{ optional($featured->published_at)->format('M d, Y') ?? $featured->created_at->format('M d, Y') }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="sidebar-card">
                            <h3 class="sidebar-title">Categories</h3>
                            <ul class="sidebar-list categories">
                                @foreach ($categoryList as $category)
                                    <li>
                                        <a href="{{ route('blog.index', ['category' => $category]) }}">
                                            <span>{{ $category }}</span>
                                            <span class="count">{{ mt_rand(18, 98) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="sidebar-card">
                            <h3 class="sidebar-title">Tags</h3>
                            <div class="sidebar-tags">
                                @foreach ($tagsList as $tag)
                                    <a href="{{ route('blog.index', ['tag' => $tag]) }}">{{ $tag }}</a>
                                @endforeach
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
