@extends('common.blogmain')
@section('title', 'Create Blog')

@section('blogcontent')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h4 class="mb-4">Create Blog</h4>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('blogs.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Author</label>
                    <select name="author_id" class="form-select">
                        <option value="">Select author</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('author_id') == $user->id)>
                                {{ $user->name ?? $user->first_name . ' ' . $user->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">No category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" value="{{ old('description') }}">
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Tags</label>
                @foreach ($tags as $tag)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                        <label class="form-check-label" for="tag{{ $tag->id }}">#{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>

            <div class="mb-3">
                <label class="form-label">Body</label>
                <textarea name="body" rows="6" class="form-control">{{ old('body') }}</textarea>
            </div>

            <button type="submit" class="btn btn-dark">Publish blog</button>
        </form>
    </div>
</div>
@endsection