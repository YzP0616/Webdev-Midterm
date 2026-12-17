@extends('common.blogmain')
@section('title', 'Dashboard')

@section('blogcontent')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="mb-0">Dashboard</h4>
        <p class="text-body-secondary small mb-0">Overview of MyBlog users, content, and Trash.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.create') }}" class="btn btn-outline-secondary btn-sm">Add user</a>
        <a href="{{ route('blogs.create') }}" class="btn btn-primary btn-sm">New blog</a>
    </div>
</div>

@php
    $cards = [
        ['label' => 'Active Users', 'value' => $stats['active_users'], 'icon' => 'bi-people-fill', 'color' => 'primary', 'route' => route('user.list')],
        ['label' => 'Active Blogs', 'value' => $stats['active_blogs'], 'icon' => 'bi-journal-richtext', 'color' => 'success', 'route' => route('blogs.index')],
        ['label' => 'Categories', 'value' => $stats['categories'], 'icon' => 'bi-folder-fill', 'color' => 'info', 'route' => route('blogs.index')],
        ['label' => 'Tags', 'value' => $stats['tags'], 'icon' => 'bi-tags-fill', 'color' => 'secondary', 'route' => route('blogs.index')],
        ['label' => 'Comments', 'value' => $stats['comments'], 'icon' => 'bi-chat-left-text-fill', 'color' => 'primary', 'route' => route('blogs.index')],
        ['label' => 'Trashed Users', 'value' => $stats['trashed_users'], 'icon' => 'bi-person-x-fill', 'color' => 'warning', 'route' => route('trash.index')],
        ['label' => 'Trashed Blogs', 'value' => $stats['trashed_blogs'], 'icon' => 'bi-trash-fill', 'color' => 'danger', 'route' => route('trash.index')],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($cards as $card)
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <a href="{{ $card['route'] }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between gap-3">
                        <div class="min-w-0">
                            <div class="text-body-secondary small">{{ $card['label'] }}</div>
                            <div class="fs-3 fw-bold text-body">{{ $card['value'] }}</div>
                        </div>
                        <span class="rounded-circle p-3 flex-shrink-0 bg-{{ $card['color'] }}-subtle text-{{ $card['color'] }}-emphasis">
                            <i class="bi {{ $card['icon'] }} fs-4"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="card shadow-sm">
    <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Recent Blogs</span>
        <a href="{{ route('blogs.index') }}" class="small text-decoration-none">View all</a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse ($recentBlogs as $blog)
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="min-w-0 text-break">
                    <a href="{{ route('blogs.show', $blog->idblogs) }}" class="fw-semibold text-decoration-none link-body-emphasis">
                        {{ $blog->title }}
                    </a>
                    @if ($blog->category)
                        <x-category-badge :category="$blog->category" class="ms-1" />
                    @endif
                    <div class="small text-body-secondary">
                        by
                        @if ($blog->author)
                            <a href="{{ route('authors.show', $blog->author->blogusers_id) }}" class="text-decoration-none">
                                {{ $blog->author->name }}
                            </a>
                        @else
                            Unknown
                        @endif
                        @if ($blog->created_at)
                            · {{ $blog->created_at->format('M j, Y') }}
                        @endif
                    </div>
                </div>
                <a href="{{ route('blogs.show', $blog->idblogs) }}" class="btn btn-sm btn-outline-secondary">Read</a>
            </li>
        @empty
            <li class="list-group-item text-center text-body-secondary py-3">
                No blogs published yet.
            </li>
        @endforelse
    </ul>
</div>
@endsection
