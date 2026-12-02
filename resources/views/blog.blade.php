@extends('layouts.app')

@section('title', 'Blog | Julio Slat')

@section('content')

<section class="page-section">

    <span class="tag">MY ARTICLES</span>

    <h1 class="page-title">My Blog</h1>

    <p class="page-description">
        Welcome to my blog! Here I share articles,
        tutorials, and experiences about programming,
        technology, design, and student life.
    </p>

    <form action="{{ route('blog') }}" method="GET" class="blog-filter-form">

        <div class="search-group">

            <input
                type="text"
                name="search"
                placeholder="Search articles..."
                value="{{ $search ?? '' }}"
            >

            <select name="category">
                <option value="">All Categories</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ ($categoryId ?? '') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="sort">
                <option value="newest" {{ ($sort ?? 'newest') == 'newest' ? 'selected' : '' }}>
                    Newest
                </option>

                <option value="oldest" {{ ($sort ?? '') == 'oldest' ? 'selected' : '' }}>
                    Oldest
                </option>

                <option value="title_asc" {{ ($sort ?? '') == 'title_asc' ? 'selected' : '' }}>
                    Title A-Z
                </option>

                <option value="title_desc" {{ ($sort ?? '') == 'title_desc' ? 'selected' : '' }}>
                    Title Z-A
                </option>
            </select>

            <button type="submit">Apply</button>

            <a href="{{ route('blog') }}" class="clear-filter">
                Clear
            </a>

        </div>

    </form>

    <div class="blog-grid">

        @forelse ($posts as $post)

            <x-blog-card :post="$post" />

        @empty

            <p class="no-posts">
                No articles found. Try another search or category.
            </p>

        @endforelse

    </div>

    <div class="pagination-container">
        {{ $posts->links() }}
    </div>

</section>

@endsection
