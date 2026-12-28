@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="mb-4">
    <span class="badge bg-secondary">{{ $post->category->name }}</span>
    <h1>{{ $post->title }}</h1>
    <p class="text-muted">{{ $post->user->name }} · {{ $post->published_at?->format('d M Y') }}</p>
    <p style="white-space: pre-line">{{ $post->body }}</p>
</article>

<h4>Comments ({{ $post->comments->count() }})</h4>
@forelse ($post->comments as $comment)
    <div class="card mb-2">
        <div class="card-body">
            <strong>{{ $comment->user->name }}</strong>
            <div>{{ $comment->body }}</div>
        </div>
    </div>
@empty
    <p>No comments yet.</p>
@endforelse
@endsection
