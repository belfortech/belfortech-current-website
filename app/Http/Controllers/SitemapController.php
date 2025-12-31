<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): Response
    {
        $staticRoutes = [
            route('home'),
            route('about'),
            route('history'),
            route('portfolio'),
            route('pricing'),
            route('careers.index'),
            route('blog.index'),
            route('contact.show'),
            route('privacy'),
            route('cookies'),
            route('terms'),
            route('faq'),
        ];

        $posts = cache()->remember('sitemap.posts', now()->addMinutes(30), function () {
            return \App\Models\Post::published()
                ->orderByDesc('updated_at')
                ->limit(50)
                ->get(['slug', 'updated_at']);
        });

        $jobs = cache()->remember('sitemap.jobs', now()->addMinutes(30), function () {
            return Job::active()->orderByDesc('updated_at')->get(['id', 'updated_at']);
        });

        $xml = view('sitemap', [
            'staticRoutes' => $staticRoutes,
            'posts' => $posts,
            'jobs' => $jobs,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
