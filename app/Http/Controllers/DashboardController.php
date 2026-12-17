<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'active_users' => BlogUser::count(),
            'active_blogs' => Blog::count(),
            'categories' => Category::count(),
            'tags' => Tag::count(),
            'comments' => Comment::count(),
            'trashed_users' => BlogUser::onlyTrashed()->count(),
            'trashed_blogs' => Blog::onlyTrashed()->count(),
        ];

        $recentBlogs = Blog::with(['author', 'category'])
            ->orderByDesc('created_at')
            ->orderByDesc('idblogs')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentBlogs'));
    }
}
