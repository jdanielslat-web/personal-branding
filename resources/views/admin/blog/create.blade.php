@extends('layouts.app')

@section('title', 'Add Article | Admin')

@section('content')

<section class="page-section">

    <span class="tag">ADMINISTRATION</span>
    <h1 class="page-title">Add New Article</h1>

    <p class="page-description">
        Create and publish a new blog article.
    </p>

    <form action="{{ route('admin.blog.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Article Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   required>
            @error('title')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Excerpt</label>
            <textarea name="excerpt" rows="3">{{ old('excerpt') }}</textarea>
            @error('excerpt')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Article Content</label>
            <textarea name="content"
                      rows="10"
                      required>{{ old('content') }}</textarea>
            @error('content')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Thumbnail Image</label>
            <input type="file"
                   name="thumbnail"
                   accept="image/*">
            @error('thumbnail')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn-primary">
            Publish Article
        </button>

        <a href="{{ route('admin.blog') }}" class="clear-filter">
            Cancel
        </a>

    </form>

</section>

@endsection
