@extends('common.blogmain')
@section('title', 'Blogs')
@section('inline_success_alert', true)

@section('blogcontent')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h4 class="mb-0">Blogs</h4>
    <div class="d-flex align-items-center gap-2">
        <div class="btn-group btn-group-sm" role="group" aria-label="View mode">
            <a href="{{ route('blogs.index', array_merge(request()->except('page'), ['view' => 'cards'])) }}"
                class="btn btn-outline-secondary {{ $viewMode === 'cards' ? 'active' : '' }}">
                <i class="bi bi-grid-3x2-gap"></i> Cards
            </a>
            <a href="{{ route('blogs.index', array_merge(request()->except('page'), ['view' => 'table'])) }}"
                class="btn btn-outline-secondary {{ $viewMode === 'table' ? 'active' : '' }}">
                <i class="bi bi-table"></i> Table
            </a>
        </div>
        <a href="{{ route('blogs.create') }}" class="btn btn-primary">New blog</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('blogs.index') }}" method="GET" class="card card-body bg-body-tertiary border mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-6 col-lg-4">
            <label for="blogSearchInput" class="form-label small text-body-secondary mb-1">Search</label>
            <input id="blogSearchInput" type="text" name="q" class="form-control"
                placeholder="Search title..." value="{{ request('q') }}">
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-xl-2">
            <label for="blogAuthorFilter" class="form-label small text-body-secondary mb-1">Author</label>
            <select id="blogAuthorFilter" name="author_id" class="form-select {{ request()->filled('author_id') ? 'filter-select-active' : '' }}">
                <option value="">All authors</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->blogusers_id }}" @selected(request('author_id') == $author->blogusers_id)>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
            <label for="blogCategoryFilter" class="form-label small text-body-secondary mb-1">Category</label>
            <select id="blogCategoryFilter" name="category_id" class="form-select {{ request()->filled('category_id') ? 'filter-select-active' : '' }}">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 col-xl-2">
            <label for="blogTagFilter" class="form-label small text-body-secondary mb-1">Tag</label>
            <select id="blogTagFilter" name="tag" class="form-select {{ request()->filled('tag') ? 'filter-select-active' : '' }}">
                <option value="">All tags</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" @selected(request('tag') == $tag->id)>
                        #{{ $tag->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
            <label for="blogDateFrom" class="form-label small text-body-secondary mb-1">Created from</label>
            <input id="blogDateFrom" type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="col-6 col-md-6 col-lg-3 col-xl-2">
            <label for="blogDateTo" class="form-label small text-body-secondary mb-1">Created to</label>
            <input id="blogDateTo" type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="col-12 col-md-6 col-lg-auto d-flex gap-2 ms-lg-auto">
            <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
            <a href="{{ route('blogs.index', $viewMode === 'table' ? ['view' => 'table'] : []) }}"
                class="btn btn-outline-secondary text-nowrap">Reset</a>
        </div>
    </div>
    @if ($sort)
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="direction" value="{{ $direction }}">
    @endif
    @if ($viewMode === 'table')
        <input type="hidden" name="view" value="table">
    @endif
</form>

@if ($activeTag)
    <div class="mb-3">
        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
            Filtered by tag: #{{ $activeTag->name }}
        </span>
        <a href="{{ route('blogs.index', request()->except('tag', 'page')) }}" class="small ms-2">Clear tag</a>
    </div>
@endif

@php
    $sortLink = function (string $column) use ($sort, $direction) {
        $nextDir = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';
        return route('blogs.index', array_merge(request()->except('page'), [
            'sort' => $column,
            'direction' => $nextDir,
        ]));
    };
    $sortIcon = function (string $column) use ($sort, $direction) {
        if ($sort !== $column) {
            return 'bi-arrow-down-up text-body-secondary';
        }
        return $direction === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down';
    };
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" id="selectAllBlogs">
            <label class="form-check-label small" for="selectAllBlogs">Select All</label>
        </div>
        <span class="small text-body-secondary" id="blogsSelectedCount">0 selected</span>
        <button
            type="button"
            id="bulkDeleteBlogsBtn"
            class="btn btn-sm btn-danger"
            disabled
            data-bs-toggle="modal"
            data-bs-target="#deleteConfirmModal"
            data-action="{{ route('blogs.bulk-delete') }}"
            data-method="DELETE"
            data-bulk-selector=".blog-bulk-checkbox"
            data-bulk-label="blogs"
            data-button-label="Delete">
            <i class="bi bi-trash me-1"></i>Bulk Delete
        </button>
    </div>

    <div class="d-flex align-items-center gap-1 flex-wrap small">
        <span class="text-body-secondary me-1">Sort by:</span>
        <a href="{{ $sortLink('title') }}" class="btn btn-sm btn-outline-secondary {{ $sort === 'title' ? 'active' : '' }}">
            Title <i class="bi {{ $sortIcon('title') }}"></i>
        </a>
        <a href="{{ $sortLink('author') }}" class="btn btn-sm btn-outline-secondary {{ $sort === 'author' ? 'active' : '' }}">
            Author <i class="bi {{ $sortIcon('author') }}"></i>
        </a>
        <a href="{{ $sortLink('category') }}" class="btn btn-sm btn-outline-secondary {{ $sort === 'category' ? 'active' : '' }}">
            Category <i class="bi {{ $sortIcon('category') }}"></i>
        </a>
        <a href="{{ $sortLink('created_at') }}" class="btn btn-sm btn-outline-secondary {{ $sort === 'created_at' ? 'active' : '' }}">
            Date created <i class="bi {{ $sortIcon('created_at') }}"></i>
        </a>
    </div>
</div>

@if ($viewMode === 'table')
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-group-divider">
                <tr>
                    <th style="width: 40px;" class="text-center text-nowrap">
                        <span class="visually-hidden">Select</span>
                    </th>
                    <th class="text-nowrap">
                        <a href="{{ $sortLink('title') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                            <span>Blog Title</span>
                            <i class="bi {{ $sortIcon('title') }} small"></i>
                        </a>
                    </th>
                    <th class="text-nowrap">
                        <a href="{{ $sortLink('category') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                            <span>Category</span>
                            <i class="bi {{ $sortIcon('category') }} small"></i>
                        </a>
                    </th>
                    <th class="text-nowrap">
                        <a href="{{ $sortLink('author') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                            <span>Author</span>
                            <i class="bi {{ $sortIcon('author') }} small"></i>
                        </a>
                    </th>
                    <th class="text-nowrap">
                        <a href="{{ $sortLink('created_at') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                            <span>Date Created</span>
                            <i class="bi {{ $sortIcon('created_at') }} small"></i>
                        </a>
                    </th>
                    <th class="text-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($blogs as $blog)
                    <tr>
                        <td class="text-center">
                            <input class="form-check-input blog-bulk-checkbox" type="checkbox"
                                value="{{ $blog->idblogs }}" aria-label="Select {{ $blog->title }}">
                        </td>
                        <td class="text-break">
                            <a href="{{ route('blogs.show', $blog->idblogs) }}" class="fw-semibold text-decoration-none link-body-emphasis">
                                {{ $blog->title }}
                            </a>
                        </td>
                        <td class="text-nowrap">
                            @if ($blog->category)
                                <x-category-badge :category="$blog->category" />
                            @else
                                <span class="text-body-secondary small">—</span>
                            @endif
                        </td>
                        <td class="text-break">
                            @if ($blog->author)
                                <a href="{{ route('authors.show', $blog->author->blogusers_id) }}" class="text-decoration-none">
                                    {{ $blog->author->name }}
                                </a>
                            @else
                                Unknown
                            @endif
                        </td>
                        <td class="small text-body-secondary text-nowrap">
                            {{ $blog->created_at ? $blog->created_at->format('M j, Y') : '—' }}
                        </td>
                        <td class="text-nowrap">
                            <div class="d-flex gap-1">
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
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-body-secondary py-4">No blogs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@else
    <div class="row">
        @forelse ($blogs as $blog)
            <div class="col-12 col-md-6 col-lg-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                @if ($blog->category)
                                    <x-category-badge :category="$blog->category" />
                                @endif
                            </div>
                            <input class="form-check-input blog-bulk-checkbox flex-shrink-0" type="checkbox"
                                value="{{ $blog->idblogs }}" aria-label="Select {{ $blog->title }}">
                        </div>
                        <h5 class="card-title mt-2 text-break">
                            <a href="{{ route('blogs.show', $blog->idblogs) }}" class="text-decoration-none link-body-emphasis">
                                {{ $blog->title }}
                            </a>
                        </h5>
                        <p class="card-text text-body-secondary small text-break">
                            {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                        </p>
                    </div>
                    <div class="card-footer bg-body-tertiary d-flex justify-content-between align-items-center flex-wrap gap-2 small">
                        <span class="text-body-secondary text-break min-w-0">
                            @if ($blog->author)
                                <a href="{{ route('authors.show', $blog->author->blogusers_id) }}" class="text-decoration-none text-body-secondary fw-semibold">
                                    {{ $blog->author->name }}
                                </a>
                            @else
                                Unknown
                            @endif
                            @if ($blog->created_at)
                                · {{ $blog->created_at->format('M j') }}
                            @endif
                        </span>
                        <div class="d-flex gap-1 flex-shrink-0">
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
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert bg-body-tertiary border text-center text-body-secondary py-4">
                    No blogs found.
                </div>
            </div>
        @endforelse
    </div>
@endif

{{ $blogs->links('pagination::bootstrap-5') }}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAllBlogs');
    const checkboxes = Array.from(document.querySelectorAll('.blog-bulk-checkbox'));
    const counter = document.getElementById('blogsSelectedCount');
    const bulkBtn = document.getElementById('bulkDeleteBlogsBtn');

    const updateBulkState = () => {
        const checkedCount = checkboxes.filter((cb) => cb.checked).length;
        counter.textContent = `${checkedCount} selected`;
        bulkBtn.disabled = checkedCount === 0;
        if (selectAll) {
            selectAll.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
            selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
        }
    };

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            checkboxes.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            updateBulkState();
        });
    }

    checkboxes.forEach((cb) => cb.addEventListener('change', updateBulkState));
});
</script>
@endsection
