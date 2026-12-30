@extends('layouts.app')

@section('content')
<form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
    <div class="col-md-6">
        <input name="search" value="{{ request('search') }}" placeholder="Search posts" class="form-control">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-dark w-100">Search</button>
    </div>
</form>

<div class="row">
    @forelse ($posts as $post)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge bg-secondary">{{ $post->category->name }}</span>
                    <h5 class="mt-2"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h5>
                    <p class="text-muted small">{{ $post->user->name }} · {{ $post->published_at?->format('d M Y') }} · {{ $post->comments_count }} comments</p>
                    <p>{{ Str::limit($post->body, 120) }}</p>
                </div>
            </div>
        </div>
    @empty
        <p>No posts found.</p>
    @endforelse
</div>

{{ $posts->links('pagination::bootstrap-5') }}
@endsection
