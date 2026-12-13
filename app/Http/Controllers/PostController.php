<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = $validated['search'] ?? null;

        $featuredPosts = Post::with(['category', 'user'])
            ->where('is_featured', true)
            ->latest()
            ->get();

        $posts = Post::with(['category', 'user'])
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('posts.index', compact('posts', 'featuredPosts', 'search'));
    }

    public function show(Post $post)
    {
        $post->load(['category', 'user', 'comments']);

        return view('posts.show', compact('post'));
    }
}