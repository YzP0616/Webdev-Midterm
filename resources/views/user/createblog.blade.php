@extends('common.blogmain')

@section('title', 'Create Blog')

@section('blogcontent')

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-4">Create Blog</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($blogusers->isEmpty())
                <div class="alert alert-warning">
                    No authors registered yet. Please
                    <a href="{{ route('blogusers') }}" class="alert-link">register an author</a>
                    before creating a blog post.
                </div>
            @endif

            <form action="{{ route('blogs.store') }}" method="POST">
                @csrf

                {{-- Author --}}
                <div class="mb-3">
                    <label for="author_id" class="form-label">Author</label>

                    <select name="author_id" id="author_id"
                        class="form-select @error('author_id') is-invalid @enderror" required>
                        <option value="">Select Author</option>

                        @foreach ($blogusers as $bloguser)
                            <option value="{{ $bloguser->blogusers_id }}" @selected(old('author_id') == $bloguser->blogusers_id)>
                                {{ $bloguser->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title') }}"
                        maxlength="255"
                        placeholder="Enter blog title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" name="description" id="description"
                        class="form-control @error('description') is-invalid @enderror"
                        value="{{ old('description') }}"
                        maxlength="255"
                        placeholder="Enter a short description" required>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Body --}}
                <div class="mb-4">
                    <label for="body" class="form-label">Body</label>
                    <textarea name="body" id="body"
                        class="form-control @error('body') is-invalid @enderror"
                        rows="4"
                        placeholder="Write your blog content here..."
                        required>{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn btn-dark">
                    Publish Blog
                </button>

            </form>

        </div>
    </div>
</div>

@endsection

{{-- used to create a form for adding new blogs for user --}}