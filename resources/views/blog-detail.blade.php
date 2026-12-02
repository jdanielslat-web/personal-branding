@extends('layouts.app')

@section('title', $post->title . ' | Julio Slat')

@section('content')

<section class="page-section">

    <a href="{{ route('blog') }}" class="read-more">
        &larr; Back to Blog
    </a>

    <br><br>

    <span class="tag">
        {{ $post->category->name ?? 'Uncategorized' }}
    </span>

    <h1 class="page-title">
        {{ $post->title }}
    </h1>

    <span class="blog-date">
        Published on
        {{ $post->created_at->format('d F Y') }}
    </span>

    @if($post->thumbnail)
    <img
        src="{{ Str::startsWith($post->thumbnail, ['http://', 'https://'])
            ? $post->thumbnail
            : asset('storage/' . $post->thumbnail) }}"
        alt="{{ $post->title }}"
        class="blog-detail-image"
    >
@endif

    <div class="blog-detail-content">
        <p>{{ $post->content }}</p>
    </div>

    <div class="comment-section">
    <h2>Comments</h2>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('blog.comments.store', $post->slug) }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                maxlength="255"
            >
            @error('name')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                maxlength="255"
            >
            @error('email')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="comment">Comment</label>
            <textarea
                id="comment"
                name="comment"
                rows="5"
                required
                maxlength="255"
            >{{ old('comment') }}</textarea>
            @error('comment')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Submit Comment</button>
    </form>

    <div class="comments-list">
        <h3>All Comments ({{ $post->comments->count() }})</h3>

        @forelse ($post->comments as $comment)
            <div class="comment-item">
                <strong>{{ $comment->name }}</strong>
                <small>{{ $comment->created_at->format('d M Y') }}</small>
                <p>{{ $comment->comment }}</p>
            </div>
        @empty
            <p>No comments yet. Be the first to comment!</p>
        @endforelse
    </div>
</div>

</section>

@endsection
