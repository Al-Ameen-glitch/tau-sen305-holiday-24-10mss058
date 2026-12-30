@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="mb-4">
    <span class="badge bg-secondary">{{ $post->category->name }}</span>
    <h1>{{ $post->title }}</h1>
    <p class="text-muted">{{ $post->user->name }} · {{ $post->published_at?->format('d M Y') }}</p>
    <p style="white-space: pre-line">{{ $post->body }}</p>
    @can("update", $post)
        <a class="btn btn-sm btn-dark" href="{{ route("posts.edit", $post) }}">Edit</a>
        <form method="POST" action="{{ route("posts.destroy", $post) }}" class="d-inline" onsubmit="return confirm('Delete this post?')">
            @csrf @method("DELETE")
            <button class="btn btn-sm btn-danger">Delete</button>
        </form>
    @endcan
</article>

<h4>Comments ({{ $post->comments->count() }})</h4>
@auth
    @if ($post->status === "published")
        <form method="POST" action="{{ route("comments.store", $post) }}" class="mb-3">
            @csrf
            <textarea name="body" class="form-control mb-2" placeholder="Write a comment" required></textarea>
    @error("body")
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror
            <button class="btn btn-dark btn-sm">Add comment</button>
        </form>
    @endif
@endauth
@forelse ($post->comments as $comment)
    <div class="card mb-2">
        <div class="card-body">
            <strong>{{ $comment->user->name }}</strong>
            <div>{{ $comment->body }}</div>
            @can("delete", $comment)
                <form method="POST" action="{{ route("comments.destroy", $comment) }}">
                    @csrf @method("DELETE")
                    <button class="btn btn-link btn-sm text-danger p-0">Delete</button>
                </form>
            @endcan
        </div>
    </div>
@empty
    <p>No comments yet.</p>
@endforelse
@endsection
