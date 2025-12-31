@php
    use Illuminate\Support\Str;
    $project = $project ?? new \App\Models\PortfolioProject();
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="dashboard-form">
    @csrf
    @if(!empty($method))
        @method($method)
    @endif

    <div class="mb-4">
        <label class="form-label">Project title</label>
        <input type="text" class="form-control" name="title" value="{{ old('title', $project->title) }}" required>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label">Category</label>
            <input type="text" class="form-control" name="category" value="{{ old('category', $project->category) }}" placeholder="Fintech, HRTech, Logistics">
        </div>
        <div class="col-md-6">
            <label class="form-label">Headline</label>
            <input type="text" class="form-control" name="headline" value="{{ old('headline', $project->headline) }}" placeholder="One sentence elevator pitch">
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-md-6">
            <label class="form-label">Project URL</label>
            <input type="url" class="form-control" name="project_url" value="{{ old('project_url', $project->project_url) }}" placeholder="https://">
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="draft" @selected(old('status', $project->status ?? 'draft') === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $project->status ?? 'draft') === 'published')>Published</option>
            </select>
        </div>
    </div>

    <div class="mb-4 mt-4">
        <label class="form-label">Hero image</label>
        @if ($project->image_path)
            <div class="mb-2">
                <img src="{{ Str::startsWith($project->image_path, ['http://', 'https://']) ? $project->image_path : asset($project->image_path) }}" alt="{{ $project->title }}" class="img-fluid rounded shadow-sm" style="max-height: 180px;">
            </div>
        @endif
        <input type="file" name="image" class="form-control mb-2" accept="image/*">
        <input type="text" name="image_path" class="form-control" value="{{ old('image_path', $project->image_path) }}" placeholder="Or paste an existing asset path">
        <small class="text-muted">Upload a new image or paste a CDN / asset path.</small>
    </div>

    <div class="mb-4">
        <label class="form-label">Long description</label>
        <textarea class="form-control" name="description" rows="6">{{ old('description', $project->description) }}</textarea>
    </div>

    <div class="mb-4">
        <label class="form-label">Tags (comma separated)</label>
        <input type="text" class="form-control" name="tags" value="{{ old('tags', $project->tags ? implode(', ', $project->tags) : '') }}">
    </div>

    <div class="d-flex justify-content-end gap-3">
        <a href="{{ route('dashboard.projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="tj-primary-btn">
            <span class="btn-text"><span>{{ $submitLabel }}</span></span>
            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
        </button>
    </div>
</form>
