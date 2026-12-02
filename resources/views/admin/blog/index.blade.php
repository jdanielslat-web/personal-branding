@extends('layouts.app')

@section('title', 'Manage Blog | Julio Slat')

@section('content')

<section class="page-section">

    <span class="tag">ADMINISTRATION</span>

    <h1 class="page-title">Manage Blog</h1>

    <p class="page-description">
        Manage your articles, update content, and organize your blog.
    </p>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:12px;border-radius:6px;margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.blog.create') }}"
       class="btn-primary"
       style="display:inline-block;margin-bottom:25px;">
        + Add New Article
    </a>

    <form action="{{ route('admin.blog') }}" method="GET"
          style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:25px;">

        <input
            type="text"
            name="search"
            placeholder="Search articles..."
            value="{{ $search }}"
            style="padding:10px;border:1px solid #ddd;border-radius:6px;flex:1;min-width:180px;"
        >

        <select name="sort"
                style="padding:10px;border:1px solid #ddd;border-radius:6px;">
            <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest</option>
            <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
            <option value="title_asc" {{ $sort == 'title_asc' ? 'selected' : '' }}>Title A-Z</option>
            <option value="title_desc" {{ $sort == 'title_desc' ? 'selected' : '' }}>Title Z-A</option>
        </select>

        <button type="submit" class="btn-primary">Apply</button>

        <a href="{{ route('admin.blog') }}"
           style="padding:10px;color:#555;">
            Clear
        </a>
    </form>

    <div style="overflow-x:auto;">

        <table style="width:100%;border-collapse:collapse;background:white;">

            <thead>
                <tr style="background:#eef4ff;text-align:left;">
                    <th style="padding:14px;">Article</th>
                    <th style="padding:14px;">Category</th>
                    <th style="padding:14px;">Date</th>
                    <th style="padding:14px;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($posts as $post)

                    <tr style="border-bottom:1px solid #eee;">

                        <td style="padding:14px;">
                            <strong>{{ $post->title }}</strong>
                        </td>

                        <td style="padding:14px;">
                            {{ $post->category->name ?? 'Uncategorized' }}
                        </td>

                        <td style="padding:14px;">
                            {{ $post->created_at->format('d M Y') }}
                        </td>

                        <td style="padding:14px;white-space:nowrap;">

                            <a href="{{ route('admin.blog.edit', $post->id) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('admin.blog.destroy', $post->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this article?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" style="padding:20px;text-align:center;">
                            No articles found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container" style="margin-top:25px;">
        {{ $posts->links() }}
    </div>

    <p style="margin-top:15px;color:#777;font-size:13px;">
        Showing {{ $posts->firstItem() ?? 0 }}
        to {{ $posts->lastItem() ?? 0 }}
        of {{ $posts->total() }} articles.
    </p>

</section>

@endsection
