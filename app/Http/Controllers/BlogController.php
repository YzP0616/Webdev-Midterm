<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\Category;
use App\Models\Tag;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with(['author', 'category']);

        if ($request->filled('q')) {
            $term = '%' . mb_strtolower(trim($request->q)) . '%';
            $query->whereRaw('LOWER(title) LIKE ?', [$term]);
        }

        if ($request->filled('author_id')) {
            $query->where('author_id', $request->author_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('tag')) {
            $tagId = $request->tag;
            $query->whereHas('tags', function ($q) use ($tagId) {
                $q->where('tags.id', $tagId);
            });
        }

        $blogs = $query
            ->orderByDesc('created_at')
            ->orderByDesc('idblogs')
            ->paginate(9)
            ->withQueryString();

        return view('blogs.index', [
            'blogs' => $blogs,
            'authors' => BlogUser::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'activeTag' => $request->filled('tag') ? Tag::find($request->tag) : null,
        ]);
    }

    public function create()
    {
        return view('blogs.create', [
            'blog' => null,
            'selected' => [],
            'authors' => BlogUser::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_id' => ['required', Rule::exists('blogusers', 'blogusers_id')->whereNull('deleted_at')],
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $blog = DB::transaction(function () use ($validated, $request) {
            $blog = Blog::create([
                'author_id' => $validated['author_id'],
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? '',
                'body' => HtmlSanitizer::clean($validated['body']),
            ]);

            $blog->tags()->sync($request->input('tags', []));

            return $blog;
        });

        return redirect()
            ->route('blogs.show', $blog->idblogs)
            ->with('success', 'Blog published!');
    }

    public function show($id)
    {
        $blog = Blog::with(['author', 'category', 'tags'])->findOrFail($id);

        $comments = $blog->comments()
            ->with('author')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $authors = BlogUser::orderBy('name')->get();

        return view('blogs.show', compact('blog', 'comments', 'authors'));
    }

    public function edit($id)
    {
        $blog = Blog::with('tags')->findOrFail($id);
        $selected = $blog->tags->pluck('id')->all();

        return view('blogs.create', [
            'blog' => $blog,
            'selected' => $selected,
            'authors' => BlogUser::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $validated = $request->validate([
            'author_id' => ['required', Rule::exists('blogusers', 'blogusers_id')->whereNull('deleted_at')],
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        DB::transaction(function () use ($blog, $validated, $request) {
            $blog->update([
                'author_id' => $validated['author_id'],
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? '',
                'body' => HtmlSanitizer::clean($validated['body']),
            ]);

            $blog->tags()->sync($request->input('tags', []));
        });

        return redirect()
            ->route('blogs.show', $blog->idblogs)
            ->with('success', 'Blog updated!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog moved to Trash');
    }
}
