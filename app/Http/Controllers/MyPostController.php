<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class MyPostController extends Controller
{
    public function index(Request $request)
    {
        $posts = $request->user()->posts()->latest()->paginate(10);

        return view('posts.mine', compact('posts'));
    }

    public function create()
    {
        return view('posts.form', ['post' => new Post, 'categories' => Category::all()]);
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = $request->user()->posts()->create($data);

        return redirect()->route('posts.show', $post)->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        return view('posts.form', ['post' => $post, 'categories' => Category::all()]);
    }

    public function update(PostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);

        $data = $request->validated();
        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        $post->update($data);

        return redirect()->route('posts.show', $post)->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return redirect()->route('my.posts')->with('success', 'Post deleted.');
    }
}
