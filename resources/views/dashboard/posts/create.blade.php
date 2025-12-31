@extends('dashboard.layout')

@section('dashboard-content')
<div class="dashboard-header mb-4">
    <h1 class="h3 mb-1">Create Blog Post</h1>
    <p class="text-muted mb-0">Share new insights with your audience.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops!</strong> Please fix the highlighted issues.
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@include('dashboard.posts._form', [
    'action' => route('dashboard.posts.store'),
    'submitLabel' => 'Publish Post',
    'post' => new \App\Models\Post(),
])
@endsection
