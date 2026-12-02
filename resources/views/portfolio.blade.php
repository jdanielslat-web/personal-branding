@extends('layouts.app')

@section('title', 'Portfolio | Julio Slat')

@section('content')

<section class="page-section">

    <span class="tag">MY RECENT WORK</span>

    <h1 class="page-title">My Portfolio</h1>

    <a href="{{ route('portfolio.create') }}" class="btn-add">
    + Add Portfolio
</a>

    <p class="page-description">
        Here are some of my projects and creative works
        related to software development, technology,
        and design.
    </p>

{{-- Search and Filter --}}
<form method="GET"
      action="{{ route('portfolio') }}"
      class="blog-filter-form">

    <div class="search-group">

        <input
            type="text"
            name="search"
            placeholder="Search projects..."
            value="{{ request('search') }}"
        >

        <select name="technology">
            <option value="">All Technologies</option>

            @foreach ($technologies as $technology)
                <option
                    value="{{ $technology->id }}"
                    {{ request('technology') == $technology->id ? 'selected' : '' }}
                >
                    {{ $technology->name }}
                </option>
            @endforeach
        </select>

        <select name="sort">
            <option value="latest"
                {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                Newest
            </option>

            <option value="oldest"
                {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                Oldest
            </option>

            <option value="title"
                {{ request('sort') == 'title' ? 'selected' : '' }}>
                Title A-Z
            </option>

            <option value="title_desc"
                {{ request('sort') == 'title_desc' ? 'selected' : '' }}>
                Title Z-A
            </option>
        </select>

        <button type="submit">Apply</button>

        <a href="{{ route('portfolio') }}" class="clear-filter">
            Clear
        </a>

    </div>

</form>

    {{-- Portfolio Cards --}}
    <div class="portfolio-grid">

        @forelse ($projects as $project)

            <x-portfolio-card :project="$project" />

        @empty

            <p>No portfolio projects found.</p>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="pagination-container">
        {{ $projects->links() }}
    </div>

</section>

@endsection
