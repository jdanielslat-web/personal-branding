<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'newest');

        $query = Blog::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('admin.blog.index', compact(
            'posts', 'search', 'sort'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|max:5120',
        ]);

        $validated['slug'] = $this->generateSlug($validated['title']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('blogs', 'public');
        }

        Blog::create($validated);

        return redirect()
            ->route('admin.blog')
            ->with('success', 'Article created successfully!');
    }

    public function edit(Blog $blog)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.blog.edit', compact(
            'blog', 'categories'
        ));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|max:5120',
        ]);

        if ($validated['title'] !== $blog->title) {
            $validated['slug'] = $this->generateSlug(
                $validated['title'],
                $blog->id
            );
        }

        if ($request->hasFile('thumbnail')) {
            if ($blog->thumbnail &&
                !Str::startsWith($blog->thumbnail, ['http://', 'https://'])) {
                Storage::disk('public')->delete($blog->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('blogs', 'public');
        }

        $blog->update($validated);

        return redirect()
            ->route('admin.blog')
            ->with('success', 'Article updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->thumbnail &&
            !Str::startsWith($blog->thumbnail, ['http://', 'https://'])) {
            Storage::disk('public')->delete($blog->thumbnail);
        }

        $blog->delete();

        return redirect()
            ->route('admin.blog')
            ->with('success', 'Article deleted successfully!');
    }

    private function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }
}
