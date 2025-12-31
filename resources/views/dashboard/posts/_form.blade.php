@php($post = $post ?? new \App\Models\Post())

<form action="{{ $action }}" method="POST" class="dashboard-form" enctype="multipart/form-data">
    @csrf
    @if($method ?? false)
        @method($method)
    @endif

    <div class="mb-4">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $post->title ?? '') }}" required>
    </div>

    <div class="mb-4">
        <label class="form-label">Excerpt</label>
        <textarea name="excerpt" class="form-control" rows="3" placeholder="Short summary shown on listings">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
    </div>

    <div class="mb-4">
        <label class="form-label">Featured Image</label>
        @if (!empty($post->featured_image))
            <div class="mb-2">
                <img src="{{ asset($post->featured_image) }}" alt="Current image" class="img-fluid rounded shadow-sm" style="max-height: 180px;">
            </div>
        @endif
        <input type="file" name="featured_image" class="form-control" accept="image/*">
        <small class="text-muted">Upload JPG, PNG, or WEBP files up to 4MB.</small>
    </div>

    <div class="mb-4">
        <label class="form-label">Content</label>
        <textarea name="content" class="form-control" rows="12" required>{{ old('content', $post->content ?? '') }}</textarea>
        <small class="text-muted">Supports HTML. Use headings, paragraphs, lists, and images as needed.</small>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="draft" @selected(old('status', $post->status ?? 'draft') === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $post->status ?? 'draft') === 'published')>Published</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Publish At</label>
            <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', optional($post->published_at ?? null)->format('Y-m-d\TH:i')) }}">
            <small class="text-muted">Optional. Leave empty to publish immediately.</small>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Meta Title</label>
        <input type="text" name="meta[meta_title]" class="form-control" value="{{ old('meta.meta_title', $post->meta['meta_title'] ?? '') }}">
    </div>
    <div class="mb-4">
        <label class="form-label">Meta Description</label>
        <textarea name="meta[meta_description]" class="form-control" rows="2">{{ old('meta.meta_description', $post->meta['meta_description'] ?? '') }}</textarea>
    </div>
    <div class="mb-4">
        <label class="form-label">Meta Keywords</label>
        <input type="text" name="meta[meta_keywords]" class="form-control" value="{{ old('meta.meta_keywords', $post->meta['meta_keywords'] ?? '') }}" placeholder="hrtech, crm, cloud">
    </div>
    <div class="mb-4">
        <label class="form-label">Categories</label>
        <input type="text" name="meta[categories]" class="form-control" value="{{ old('meta.categories', isset($post->meta['categories']) && is_array($post->meta['categories']) ? implode(', ', $post->meta['categories']) : ($post->meta['categories'] ?? '')) }}" placeholder="Technology, Marketing, Management">
        <small class="text-muted">Separate categories with commas.</small>
    </div>
    <div class="mb-4">
        <label class="form-label">Tags</label>
        <input type="text" name="meta[tags]" class="form-control" value="{{ old('meta.tags', isset($post->meta['tags']) && is_array($post->meta['tags']) ? implode(', ', $post->meta['tags']) : ($post->meta['tags'] ?? '')) }}" placeholder="Growth, Success, Innovation">
        <small class="text-muted">Separate tags with commas.</small>
    </div>

    <div class="d-flex justify-content-end gap-3">
        <a href="{{ route('dashboard.posts.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="tj-primary-btn">
            <span class="btn-text"><span>{{ $submitLabel }}</span></span>
            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
        </button>
    </div>
</form>
