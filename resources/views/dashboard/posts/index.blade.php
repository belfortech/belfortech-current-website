@extends('dashboard.layout')

@section('dashboard-content')
<div class="dashboard-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Blog Posts</h1>
        <p class="text-muted mb-0">Manage the stories that appear on your Insights &amp; Ideas page.</p>
    </div>
    <a href="{{ route('dashboard.posts.create') }}" class="tj-primary-btn">
        <span class="btn-text"><span>New Post</span></span>
        <span class="btn-icon"><i class="tji-plus"></i></span>
    </a>
</div>

@if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="table-responsive">
    <table class="table dashboard-table align-middle">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Published</th>
                <th>Last Updated</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>
                        <strong>{{ $post->title }}</strong>
                        <div class="text-muted small">/{{ $post->slug }}</div>
                    </td>
                    <td>
                        <span class="badge {{ $post->status === 'published' ? 'bg-success' : 'bg-secondary' }} text-uppercase">{{ $post->status }}</span>
                    </td>
                    <td>{{ optional($post->published_at)->format('M d, Y H:i') ?? '—' }}</td>
                    <td>{{ $post->updated_at->format('M d, Y H:i') }}</td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('dashboard.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('dashboard.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Move post to trash?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No posts yet. Create your first article.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="dashboard-pagination mt-4">
    {{ $posts->links() }}
</div>
@endsection
