@extends('layouts.app')

@section('title', 'Edit Portfolio')

@section('content')
<section class="page-section">
    <span class="tag">PORTFOLIO MANAGEMENT</span>
    <h1 class="page-title">Edit Portfolio</h1>

    <form action="{{ route('portfolio.update', $portfolio) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Project Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $portfolio->title) }}"
                   required>
            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required>{{ old('description', $portfolio->description) }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Current Image</label>

            @if ($portfolio->image)
                <img src="{{ asset('storage/' . $portfolio->image) }}"
                     alt="{{ $portfolio->title }}"
                     style="max-width: 200px; display: block; margin-bottom: 10px;">
            @else
                <p>No image uploaded.</p>
            @endif

            <label>Change Image</label>
            <input type="file" name="image" accept="image/*">

            @error('image')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Project URL</label>
            <input type="url"
                   name="project_url"
                   value="{{ old('project_url', $portfolio->project_url) }}">

            @error('project_url')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Technologies</label>

            @foreach ($technologies as $technology)
                <div>
                    <input type="checkbox"
                           name="technologies[]"
                           value="{{ $technology->id }}"
                           {{ in_array($technology->id, old('technologies', $portfolio->technologies->pluck('id')->all())) ? 'checked' : '' }}>

                    {{ $technology->name }}
                </div>
            @endforeach

            @error('technologies')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Update Portfolio</button>

        <a href="{{ route('portfolio') }}">Cancel</a>
    </form>
</section>
@endsection
