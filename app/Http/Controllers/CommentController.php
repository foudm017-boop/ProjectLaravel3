<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $post->comments()->create($validated);

        return back()->with('success', 'تم إضافة التعليق بنجاح');
    }
}