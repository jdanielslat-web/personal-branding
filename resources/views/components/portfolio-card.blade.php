<div class="portfolio-card">

    {{-- Project Image --}}
    <div class="portfolio-image-wrapper">
        @if($project->image)
            <img
                src="{{ \Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://'])
                    ? $project->image
                    : asset('storage/' . $project->image) }}"
                alt="{{ $project->title }}"
                class="portfolio-image"
            >
        @else
            <div class="portfolio-placeholder">
                <span>Project Preview</span>
            </div>
        @endif
    </div>

    <div class="portfolio-content">

        <h3>{{ $project->title }}</h3>

        <p>{{ $project->description }}</p>

        {{-- Technologies --}}
        <div class="portfolio-technologies">
            @forelse ($project->technologies as $technology)
                <span class="technology">
                    {{ $technology->name }}
                </span>
            @empty
                <span class="technology">
                    No technologies listed
                </span>
            @endforelse
        </div>

        {{-- Project Link --}}
        @if ($project->project_url)
            <a
                href="{{ $project->project_url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="project-link"
            >
                View Project →
            </a>
        @endif

        {{-- Actions --}}
        <div class="portfolio-actions">

            <a href="{{ route('portfolio.edit', $project->id) }}"
               class="btn-edit">
                Edit
            </a>

            <form
                action="{{ route('portfolio.destroy', $project->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this project?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn-delete">
                    Delete
                </button>
            </form>

        </div>

    </div>

</div>
