<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalPosts' => Post::count(),
            'totalCategories' => Category::count(),
            'totalComments' => Comment::count(),
            'featuredPostsCount' => Post::where('is_featured', true)->count(),
        ];

        return view('dashboard', $stats);
    }
}