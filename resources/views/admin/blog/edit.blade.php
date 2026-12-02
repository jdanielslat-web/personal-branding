@extends('layouts.app')

@section('title', 'Edit Article | Admin')

@section('content')

<section class="page-section">

    <span class="tag">ADMINISTRATION</span>

    <h1 class="page-title">Edit Article</h1>

    <p class="page-description">
        Update your existing blog article.
    </p>

    <form action="{{ route('admin.blog.update', $blog) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Article Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $blog->title) }}"
                   required>
            @error('title')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Excerpt</label>
            <textarea name="excerpt" rows="3">{{ old('excerpt', $blog->excerpt) }}</textarea>
            @error('excerpt')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Article Content</label>
            <textarea name="content" rows="10" required>{{ old('content', $blog->content) }}</textarea>
            @error('content')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Current Thumbnail</label>

            @if ($blog->thumbnail)
                <img
                    src="{{ filter_var($blog->thumbnail, FILTER_VALIDATE_URL) ? $blog->thumbnail : asset('storage/' . $blog->thumbnail) }}"
                    alt="{{ $blog->title }}"
                    style="display:block; width:200px; margin:10px 0; border-radius:8px;"
                >
            @endif

            <label>Change Thumbnail (Optional)</label>
            <input type="file" name="thumbnail" accept="image/*">

            @error('thumbnail')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn-primary">
            Update Article
        </button>

        <a href="{{ route('admin.blog') }}" class="btn-secondary">
            Cancel
        </a>

    </form>

</section>

@endsection
