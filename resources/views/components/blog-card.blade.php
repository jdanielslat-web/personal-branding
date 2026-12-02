<div class="blog-card">

    @if($post->thumbnail)
        <img
            src="{{ filter_var($post->thumbnail, FILTER_VALIDATE_URL)
                ? $post->thumbnail
                : asset('storage/' . $post->thumbnail) }}"
            alt="{{ $post->title }}"
            class="blog-image"
        >
    @endif

    <div class="blog-content">

        <span class="blog-category">
            {{ $post->category?->name ?? 'Uncategorized' }}
        </span>

        <h3>{{ $post->title }}</h3>

        <span class="blog-date">
            {{ $post->created_at->format('d F Y') }}
        </span>

        <p>{{ $post->excerpt }}</p>

        <a href="{{ route('blog.show', $post->slug) }}"
           class="read-more">
            Read More
        </a>

    </div>

</div>
