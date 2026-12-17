@extends('common.blogmain')
@section('title', $author->name . ' - Author Profile')

@section('blogcontent')
<div class="mb-3">
    <a href="{{ route('blogs.index') }}" class="text-decoration-none text-body-secondary small">&larr; Back to Blogs</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4 d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div class="min-w-0 text-break">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="mb-0 fw-bold">{{ $author->name }}</h3>
                @if ($author->trashed())
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">In Trash</span>
                @else
                    <x-status-badge :status="$author->status" :status-id="$author->status_id" />
                @endif
            </div>
            <p class="text-body-secondary mb-0 mt-1 text-break">
                <i class="bi bi-envelope me-1"></i>{{ $author->email }}
            </p>
        </div>

        <div class="text-md-end flex-shrink-0">
            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle fs-6 px-3 py-2">
                {{ $activeBlogsCount }} {{ \Illuminate\Support\Str::plural('blog', $activeBlogsCount) }} published
            </span>
        </div>
    </div>
</div>

<h5 class="mb-3 text-break">Blogs by {{ $author->name }}</h5>

<div class="row">
    @forelse ($blogs as $blog)
        <div class="col-12 col-md-6 col-lg-4 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    @if ($blog->category)
                        <x-category-badge :category="$blog->category" />
                    @endif
                    <h5 class="card-title mt-2 text-break">
                        <a href="{{ route('blogs.show', $blog->idblogs) }}" class="text-decoration-none link-body-emphasis">
                            {{ $blog->title }}
                        </a>
                    </h5>
                    <p class="card-text text-body-secondary small text-break">
                        {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                    </p>
                    @if ($blog->tags->isNotEmpty())
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            @foreach ($blog->tags as $tag)
                                <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}"
                                    class="badge rounded-pill bg-body-secondary text-body border text-decoration-none">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-body-tertiary d-flex justify-content-between align-items-center flex-wrap gap-2 small">
                    <span class="text-body-secondary">
                        {{ $blog->created_at ? $blog->created_at->format('M j, Y') : '—' }}
                    </span>
                    <a href="{{ route('blogs.show', $blog->idblogs) }}" class="btn btn-sm btn-outline-primary">
                        Read
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert bg-body-tertiary border text-center text-body-secondary py-4">
                This author has no active blogs.
            </div>
        </div>
    @endforelse
</div>

{{ $blogs->links('pagination::bootstrap-5') }}
@endsection
