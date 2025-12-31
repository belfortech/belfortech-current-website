<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of published posts.
     */
    public function index(): View
    {
        $posts = Post::published()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9);

        return view('blog.index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post): View
    {
        abort_unless($post->shouldPublishNow(), 404);

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $featuredSidebar = Post::published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $tagsList = collect(data_get($post->meta, 'tags', []));
        if (is_string($tagsList)) {
            $tagsList = collect(explode(',', $tagsList));
        }
        $tagsList = $tagsList->filter(function ($value) {
            return filled($value);
        })->map(fn ($value) => trim($value))->values();
        if ($tagsList->isEmpty()) {
            $tagsList = collect(['Growth', 'Strategy', 'Innovation']);
        }

        $categoryList = collect(data_get($post->meta, 'categories', []));
        if (is_string($categoryList)) {
            $categoryList = collect(explode(',', $categoryList));
        }
        $categoryList = $categoryList->filter(fn ($value) => filled($value))->map(fn ($value) => trim($value))->values();
        if ($categoryList->isEmpty()) {
            $categoryList = collect(['Technology', 'Marketing', 'Management']);
        }

        $previousPost = Post::published()
            ->where('id', '<', $post->id)
            ->orderByDesc('id')
            ->first();

        $nextPost = Post::published()
            ->where('id', '>', $post->id)
            ->orderBy('id')
            ->first();

        return view('blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'featuredSidebar' => $featuredSidebar,
            'tagsList' => $tagsList,
            'categoryList' => $categoryList,
            'previousPost' => $previousPost,
            'nextPost' => $nextPost,
        ]);
    }
}
