@extends('common.blogmain')
@section('title', 'Blog Form')

@section('blogcontent')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.css">
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.umd.min.js"></script>
<style>.trix-button-group--file-tools { display: none !important; }</style>

@php
    $heading = 'Create Blog';
    $button = 'Publish blog';
    $action = route('blogs.store');
    $author_id = '';
    $category_id = '';
    $title = '';
    $description = '';
    $body = '';

    if ($blog != null) {
        $heading = 'Edit Blog';
        $button = 'Save changes';
        $action = route('blogs.update', $blog->idblogs);
        $author_id = $blog->author_id;
        $category_id = $blog->category_id;
        $title = $blog->title;
        $description = $blog->description;
        $body = $blog->body;
    }
@endphp

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h4 class="mb-4">{{ $heading }}</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ $action }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Author</label>
                    <select name="author_id" class="form-select">
                        <option value="">Select author</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @if (old('author_id', $author_id) == $user->id) selected @endif>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">No category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @if (old('category_id', $category_id) == $category->id) selected @endif>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" value="{{ old('description', $description) }}">
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Tags</label>
                @foreach ($tags as $tag)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" @if (in_array($tag->id, old('tags', $selected))) checked @endif>
                        <label class="form-check-label">#{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>

            <div class="mb-3">
                <label class="form-label">Body</label>
                <input type="hidden" id="body" name="body" value="{{ old('body', $body) }}">
                <trix-editor input="body" class="form-control" style="min-height: 200px"></trix-editor>
            </div>

            <button type="submit" class="btn btn-dark">{{ $button }}</button>
        </form>
    </div>
</div>
@endsection