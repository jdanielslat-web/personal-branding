@extends('layouts.app')

@section('title', 'Add Portfolio')

@section('content')
<section class="page-section">
    <span class="tag">PORTFOLIO MANAGEMENT</span>
    <h1 class="page-title">Add New Portfolio</h1>

    <form action="{{ route('portfolio.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Project Title</label>
            <input type="text" name="title"
                   value="{{ old('title') }}" required>
            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required>{{ old('description') }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Project Image</label>
            <input type="file" name="image" accept="image/*">
            @error('image')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Project URL</label>
            <input type="url" name="project_url"
                   value="{{ old('project_url') }}">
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
               {{ in_array($technology->id, old('technologies', [])) ? 'checked' : '' }}>
        {{ $technology->name }}
    </div>
@endforeach
        </div>

        <button type="submit">Save Portfolio</button>
        <a href="{{ route('portfolio') }}">Cancel</a>
    </form>
</section>
@endsection
