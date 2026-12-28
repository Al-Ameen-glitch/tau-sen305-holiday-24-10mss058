<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function categories()
    {
        return CategoryResource::collection(Category::orderBy('name')->get());
    }

    public function index(Request $request)
    {
        $posts = Post::with(['user', 'category'])
            ->where('status', 'published')
            ->when($request->category, function ($query, $slug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->when($request->search, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('title', 'like', "%{$term}%")
                        ->orWhere('body', 'like', "%{$term}%");
                });
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' || $post->user_id === auth('api')->id(), 404);

        return new PostResource($post->load(['user', 'category', 'comments.user']));
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = $request->user()->posts()->create($data);

        return new PostResource($post->load(['user', 'category']));
    }

    public function update(PostRequest $request, Post $post)
    {
        $data = $request->validated();

        if (isset($data['status'])) {
            $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        }

        $post->update($data);

        return new PostResource($post->load(['user', 'category']));
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return response()->json(['message' => 'Post deleted.']);
    }
}
