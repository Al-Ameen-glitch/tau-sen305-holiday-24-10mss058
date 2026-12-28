@extends('layouts.app')

@section('content')
<h2>My posts</h2>
<ul class="list-group mb-3">
    @forelse ($posts as $post)
        <li class="list-group-item d-flex justify-content-between">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            <span>{{ $post->status }} · <a href="{{ route('posts.edit', $post) }}">Edit</a></span>
        </li>
    @empty
        <li class="list-group-item">You have no posts yet.</li>
    @endforelse
</ul>
{{ $posts->links('pagination::bootstrap-5') }}
@endsection
