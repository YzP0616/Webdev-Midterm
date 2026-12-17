@extends('common.blogmain')
@section('title', $blog ? 'Edit Blog' : 'Create Blog')

@section('blogcontent')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.css">
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.umd.min.js"></script>
<style>.trix-button-group--file-tools { display: none !important; }</style>

@php
    $isEdit = $blog !== null;
    $heading = $isEdit ? 'Edit Blog' : 'Create Blog';
    $button = $isEdit ? 'Save changes' : 'Publish blog';
    $action = $isEdit ? route('blogs.update', $blog->idblogs) : route('blogs.store');
    $author_id = $isEdit ? $blog->author_id : '';
    $category_id = $isEdit ? $blog->category_id : '';
    $title = $isEdit ? $blog->title : '';
    $description = $isEdit ? $blog->description : '';
    $body = $isEdit ? $blog->body : '';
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

        @if ($authors->isEmpty())
            <div class="alert alert-warning">
                No active users available. Please
                <a href="{{ route('users.create') }}" class="alert-link">add a user</a>
                before publishing a blog post.
            </div>
        @endif

        <form action="{{ $action }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="author_id" class="form-label">Author</label>
                    <select id="author_id" name="author_id"
                        class="form-select @error('author_id') is-invalid @enderror" required>
                        <option value="">Select author</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->blogusers_id }}" @selected(old('author_id', $author_id) == $author->blogusers_id)>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select id="category_id" name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">No category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" id="title" name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $title) }}" maxlength="255" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" id="description" name="description"
                    class="form-control @error('description') is-invalid @enderror"
                    value="{{ old('description', $description) }}" maxlength="255">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Tags</label>
                @foreach ($tags as $tag)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox"
                            id="tag-{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}"
                            @checked(in_array($tag->id, old('tags', $selected)))>
                        <label class="form-check-label" for="tag-{{ $tag->id }}">#{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>

            <div class="mb-4">
                <label class="form-label">Body</label>
                <input type="hidden" id="body" name="body" value="{{ old('body', $body) }}">
                <trix-editor input="body" class="form-control @error('body') is-invalid @enderror" style="min-height: 200px"></trix-editor>
                @error('body')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">{{ $button }}</button>
                <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
