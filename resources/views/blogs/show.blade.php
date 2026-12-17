@extends('common.blogmain')
@section('title', $blog->title)
@section('inline_success_alert', true)

@section('blogcontent')
<div class="mb-3">
    <a href="{{ route('blogs.index') }}" class="text-decoration-none text-body-secondary small">&larr; Back to Blogs</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<article class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
            <h1 class="h2 fw-bold mb-0 text-break min-w-0">{{ $blog->title }}</h1>
            <div class="d-flex gap-2 flex-shrink-0">
                <a href="{{ route('blogs.edit', $blog->idblogs) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteConfirmModal"
                    data-action="{{ route('blogs.delete', $blog->idblogs) }}"
                    data-method="DELETE"
                    data-title="Delete blog?"
                    data-message="“{{ $blog->title }}” will be moved to Trash and can be restored."
                    data-button-label="Delete">
                    Delete
                </button>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 text-body-secondary small mb-4">
            @if ($blog->author)
                <a href="{{ route('authors.show', $blog->author->blogusers_id) }}" class="fw-semibold text-body text-decoration-none">
                    {{ $blog->author->name }}
                </a>
            @else
                <span class="fw-semibold text-body">Unknown</span>
            @endif

            @if ($blog->category)
                <x-category-badge :category="$blog->category" />
            @endif

            @foreach ($blog->tags as $tag)
                <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}"
                    class="badge rounded-pill bg-body-secondary text-body border text-decoration-none">
                    #{{ $tag->name }}
                </a>
            @endforeach

            @if ($blog->created_at)
                <span>· {{ $blog->created_at->format('M j, Y') }}</span>
            @endif
        </div>

        <div class="blog-body">
            {!! \App\Support\HtmlSanitizer::clean($blog->body) !!}
        </div>
    </div>
</article>

<section class="card shadow-sm">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-3">Comments ({{ $comments->count() }})</h5>

        @forelse ($comments as $comment)
            <div class="border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div class="min-w-0 text-break">
                        <span class="fw-semibold">{{ $comment->author?->name ?? 'Unknown' }}</span>
                        <span class="text-body-secondary small ms-2">
                            {{ $comment->created_at ? $comment->created_at->diffForHumans() : '' }}
                        </span>
                    </div>
                    <button
                        type="button"
                        class="btn btn-sm btn-link text-danger text-decoration-none p-0 flex-shrink-0"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-action="{{ route('comments.destroy', $comment->id) }}"
                        data-method="DELETE"
                        data-title="Delete comment?"
                        data-message="This comment will be permanently removed."
                        data-button-label="Delete">
                        Delete
                    </button>
                </div>
                <p class="mb-0 mt-1 text-break">{{ $comment->body }}</p>
            </div>
        @empty
            <p class="text-body-secondary mb-4">No comments yet.</p>
        @endforelse

        <form action="{{ route('comments.store', $blog->idblogs) }}" method="POST" class="mt-3">
            @csrf

            <div class="mb-3">
                <label for="comment_user_id" class="form-label">Comment as</label>
                <select id="comment_user_id" name="user_id"
                    class="form-select @error('user_id') is-invalid @enderror" required>
                    <option value="">Select user</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->blogusers_id }}" @selected(old('user_id') == $author->blogusers_id)>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="comment_body" class="form-label">Comment</label>
                <textarea id="comment_body" name="body" rows="3" maxlength="1000"
                    class="form-control @error('body') is-invalid @enderror"
                    placeholder="Write your comment..." required>{{ old('body') }}</textarea>
                @error('body')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Post comment</button>
        </form>
    </div>
</section>
@endsection
