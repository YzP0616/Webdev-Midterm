<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\Category;
use App\Models\Tag;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $allowedSorts = [
            'title' => 'blogs.title',
            'author' => 'blogusers.name',
            'category' => 'categories.name',
            'created_at' => 'blogs.created_at',
        ];

        $sort = $request->input('sort');
        $direction = strtolower((string) $request->input('direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        $viewMode = $request->input('view') === 'table' ? 'table' : 'cards';

        $query = Blog::query()
            ->leftJoin('blogusers', 'blogs.author_id', '=', 'blogusers.blogusers_id')
            ->leftJoin('categories', 'blogs.category_id', '=', 'categories.id')
            ->select('blogs.*')
            ->with(['author', 'category', 'tags']);

        if ($request->filled('q')) {
            $term = '%' . mb_strtolower(trim($request->q)) . '%';
            $query->whereRaw('LOWER(blogs.title) LIKE ?', [$term]);
        }

        if ($request->filled('author_id')) {
            $query->where('blogs.author_id', $request->author_id);
        }

        if ($request->filled('category_id')) {
            $query->where('blogs.category_id', $request->category_id);
        }

        if ($request->filled('tag')) {
            $tagId = $request->tag;
            $query->whereHas('tags', function ($q) use ($tagId) {
                $q->where('tags.id', $tagId);
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('blogs.created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('blogs.created_at', '<=', $request->date_to);
        }

        if ($sort && array_key_exists($sort, $allowedSorts)) {
            $query->orderBy($allowedSorts[$sort], $direction)
                ->orderByDesc('blogs.idblogs');
        } else {
            $query->orderByDesc('blogs.created_at')
                ->orderByDesc('blogs.idblogs');
        }

        $blogs = $query->paginate(9)->withQueryString();

        return view('blogs.index', [
            'blogs' => $blogs,
            'authors' => BlogUser::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'activeTag' => $request->filled('tag') ? Tag::find($request->tag) : null,
            'sort' => $sort,
            'direction' => $direction,
            'viewMode' => $viewMode,
        ]);
    }

    public function author($id)
    {
        $author = BlogUser::withTrashed()->with('status')->findOrFail($id);

        $blogs = $author->blogs()
            ->with(['category', 'tags'])
            ->orderByDesc('created_at')
            ->orderByDesc('idblogs')
            ->paginate(9)
            ->withQueryString();

        $activeBlogsCount = $author->blogs()->count();

        return view('authors.show', compact('author', 'blogs', 'activeBlogsCount'));
    }

    public function create()
    {
        return view('blogs.create', [
            'blog' => null,
            'selected' => [],
            'selectedTagNames' => [],
            'authors' => BlogUser::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'palette' => Category::PALETTE,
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
            'tag_names' => 'nullable|array',
            'tag_names.*' => 'nullable|string|max:50',
        ]);

        [$blog, $newTagsCount] = DB::transaction(function () use ($validated, $request) {
            $blog = Blog::create([
                'author_id' => $validated['author_id'],
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? '',
                'body' => HtmlSanitizer::clean($validated['body']),
            ]);

            $newTagsCount = $this->syncBlogTags($blog, $request);

            return [$blog, $newTagsCount];
        });

        $message = $newTagsCount > 0
            ? "Blog published! Added {$newTagsCount} new " . Str::plural('tag', $newTagsCount) . '.'
            : 'Blog published!';

        return redirect()
            ->route('blogs.show', $blog->idblogs)
            ->with('success', $message);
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
        $selectedTagNames = $blog->tags->pluck('name')->all();

        return view('blogs.create', [
            'blog' => $blog,
            'selected' => $selected,
            'selectedTagNames' => $selectedTagNames,
            'authors' => BlogUser::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'palette' => Category::PALETTE,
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
            'tag_names' => 'nullable|array',
            'tag_names.*' => 'nullable|string|max:50',
        ]);

        $newTagsCount = DB::transaction(function () use ($blog, $validated, $request) {
            $blog->update([
                'author_id' => $validated['author_id'],
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? '',
                'body' => HtmlSanitizer::clean($validated['body']),
            ]);

            return $this->syncBlogTags($blog, $request);
        });

        $message = $newTagsCount > 0
            ? "Blog updated! Added {$newTagsCount} new " . Str::plural('tag', $newTagsCount) . '.'
            : 'Blog updated!';

        return redirect()
            ->route('blogs.show', $blog->idblogs)
            ->with('success', $message);
    }

    public function storeCategory(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        $request->merge(['name' => $name]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'color' => ['nullable', Rule::in(array_keys(Category::PALETTE))],
        ]);

        $exists = Category::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($validated['name'])])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'The category name has already been taken.',
                'errors' => [
                    'name' => ['That category already exists.'],
                ],
            ], 422);
        }

        $category = Category::create([
            'name' => $validated['name'],
            'color' => $validated['color'] ?? Category::DEFAULT_COLOR,
        ]);

        return response()->json([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'color' => $category->resolvedColor(),
                'badge_classes' => $category->badgeClasses(),
            ],
        ], 201);
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog moved to Trash');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = collect((array) $request->input('ids', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return redirect()->route('blogs.index')->with('warning', 'No valid blogs were selected.');
        }

        $deletedCount = DB::transaction(function () use ($ids) {
            $blogs = Blog::whereIn('idblogs', $ids)->get();
            foreach ($blogs as $blog) {
                $blog->delete();
            }

            return $blogs->count();
        });

        if ($deletedCount === 0) {
            return redirect()->route('blogs.index')->with('warning', 'Selected blogs were already deleted or not found.');
        }

        $label = Str::plural('blog', $deletedCount);

        return redirect()->route('blogs.index')->with('success', "{$deletedCount} {$label} moved to Trash");
    }

    /**
     * Resolve selected tag IDs and custom tag names (reusing existing tags case-insensitively).
     */
    private function syncBlogTags(Blog $blog, Request $request): int
    {
        $tagIds = [];
        foreach ((array) $request->input('tags', []) as $id) {
            if (is_numeric($id)) {
                $tagIds[] = (int) $id;
            }
        }

        $newTagsCreated = 0;
        $seenNames = [];
        foreach ((array) $request->input('tag_names', []) as $rawName) {
            $cleanName = trim(ltrim((string) $rawName, '#'));
            if ($cleanName === '') {
                continue;
            }

            $lowerName = mb_strtolower($cleanName);
            if (isset($seenNames[$lowerName])) {
                continue;
            }
            $seenNames[$lowerName] = true;

            $tag = Tag::query()
                ->whereRaw('LOWER(name) = ?', [$lowerName])
                ->first();

            if (! $tag) {
                $tag = Tag::create(['name' => $cleanName]);
                $newTagsCreated++;
            }

            $tagIds[] = $tag->id;
        }

        $blog->tags()->sync(array_values(array_unique($tagIds)));

        return $newTagsCreated;
    }
}
