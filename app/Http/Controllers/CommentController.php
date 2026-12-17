<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function store(Request $request, $blogId)
    {
        $blog = Blog::findOrFail($blogId);

        $validated = $request->validate([
            'user_id' => ['required', Rule::exists('blogusers', 'blogusers_id')->whereNull('deleted_at')],
            'body' => 'required|string|max:1000',
        ]);

        $blog->comments()->create($validated);

        return redirect()
            ->route('blogs.show', $blog->idblogs)
            ->with('success', 'Comment posted!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $blogId = $comment->blog_id;
        $comment->delete();

        return redirect()
            ->route('blogs.show', $blogId)
            ->with('success', 'Comment deleted!');
    }
}
