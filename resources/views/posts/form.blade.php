@extends('layouts.app')

@section('content')
<form method="POST" action="{{ $post->exists ? route('posts.update', $post) : route('posts.store') }}" class="col-md-8 mx-auto">
    @csrf
    @if ($post->exists)
        @method('PUT')
    @endif

    <h2 class="mb-3">{{ $post->exists ? 'Edit post' : 'New post' }}</h2>
    <input name="title" value="{{ old('title', $post->title) }}" placeholder="Title" class="form-control mb-2" required>
    @error("title")
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror
    <select name="category_id" class="form-select mb-2" required>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error("category_id")
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror
    <textarea name="body" rows="8" placeholder="Write your post" class="form-control mb-2" required>{{ old('body', $post->body) }}</textarea>
    @error("body")
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror
    <select name="status" class="form-select mb-3">
        <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
        <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
    </select>
    @error("status")
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror
    <button class="btn btn-dark">Save</button>
</form>
@endsection
