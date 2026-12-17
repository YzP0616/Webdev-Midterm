<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\Comment;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    public function index()
    {
        $deletedUsers = BlogUser::onlyTrashed()->orderByDesc('deleted_at')->get();
        $deletedBlogs = Blog::onlyTrashed()->with('author')->orderByDesc('deleted_at')->get();

        return view('trash.index', compact('deletedUsers', 'deletedBlogs'));
    }

    public function restoreUser($id)
    {
        $user = BlogUser::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()
            ->route('user.list')
            ->with('success', 'User restored');
    }

    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog restored');
    }

    public function forceDeleteUser($id)
    {
        DB::transaction(function () use ($id) {
            $user = BlogUser::onlyTrashed()->findOrFail($id);

            $userBlogs = Blog::withTrashed()
                ->where('author_id', $user->blogusers_id)
                ->get();

            foreach ($userBlogs as $blog) {
                $blog->comments()->delete();
                $blog->tags()->detach();
                $blog->forceDelete();
            }

            Comment::where('user_id', $user->blogusers_id)->delete();

            $user->forceDelete();
        });

        return redirect()
            ->route('trash.index')
            ->with('success', 'User permanently deleted');
    }

    public function forceDeleteBlog($id)
    {
        DB::transaction(function () use ($id) {
            $blog = Blog::onlyTrashed()->findOrFail($id);
            $blog->comments()->delete();
            $blog->tags()->detach();
            $blog->forceDelete();
        });

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog permanently deleted');
    }
}
