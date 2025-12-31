<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StorePostRequest;
use App\Http\Requests\Dashboard\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the posts.
     */
    public function index(): View
    {
        $posts = Post::orderByDesc('created_at')->paginate(12);

        return view('dashboard.posts.index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('dashboard.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('blog', 'public');
            $data['featured_image'] = 'storage/' . $path;
        } else {
            unset($data['featured_image']);
        }
        if (($data['status'] ?? 'draft') === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        } elseif (($data['status'] ?? 'draft') !== 'published') {
            $data['published_at'] = null;
        }

        Post::create($data);

        return redirect()
            ->route('dashboard.posts.index')
            ->with('status', 'Post created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        return view('dashboard.posts.edit', [
            'post' => $post,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();

        if (!empty($data['title']) && $post->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('featured_image')) {
            if (!empty($post->featured_image) && str_starts_with($post->featured_image, 'storage/')) {
                $previousPath = Str::after($post->featured_image, 'storage/');
                Storage::disk('public')->delete($previousPath);
            }
            $path = $request->file('featured_image')->store('blog', 'public');
            $data['featured_image'] = 'storage/' . $path;
        } else {
            unset($data['featured_image']);
        }

        if (($data['status'] ?? $post->status) === 'published' && empty($data['published_at'])) {
            $data['published_at'] = $post->published_at ?? now();
        } elseif (($data['status'] ?? $post->status) !== 'published') {
            $data['published_at'] = null;
        }

        $post->update($data);

        return redirect()
            ->route('dashboard.posts.index')
            ->with('status', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('dashboard.posts.index')
            ->with('status', 'Post moved to trash.');
    }
}
