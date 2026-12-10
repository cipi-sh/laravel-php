<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        $total = Post::count();
        $published = Post::published()->count();

        return Inertia::render('admin/posts/index', [
            'posts' => Post::latest()->latest('id')->paginate(10),
            'stats' => [
                'total' => $total,
                'published' => $published,
                'drafts' => $total - $published,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/posts/create');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $request->user()->posts()->create([
            'title' => $request->validated('title'),
            'slug' => Post::uniqueSlug($request->validated('title')),
            'excerpt' => $request->validated('excerpt'),
            'body' => $request->validated('body'),
            'published_at' => $request->boolean('published') ? now() : null,
        ]);

        return to_route('admin.posts.index')->with('status', 'Post created.');
    }

    public function edit(Post $post): Response
    {
        return Inertia::render('admin/posts/edit', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->update([
            'title' => $request->validated('title'),
            'excerpt' => $request->validated('excerpt'),
            'body' => $request->validated('body'),
            'published_at' => match (true) {
                ! $request->boolean('published') => null,
                $post->isPublished() => $post->published_at,
                default => now(),
            },
        ]);

        return to_route('admin.posts.index')->with('status', 'Post saved.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('admin.posts.index')->with('status', 'Post deleted.');
    }
}
