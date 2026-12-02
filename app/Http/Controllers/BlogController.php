<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // ==========================================
    // PUBLIC BLOG
    // ==========================================

    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category');
        $sort = $request->input('sort', 'newest');

        $query = Blog::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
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
                break;
        }

        $posts = $query->paginate(6)->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('blog', compact(
            'posts',
            'categories',
            'search',
            'categoryId',
            'sort'
        ));
    }

    public function show($slug)
    {
        $post = Blog::with([
            'category',
            'comments' => function ($query) {
                $query->latest();
            }
        ])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('blog-detail', compact('post'));
    }

    public function storeComment(Request $request, $slug)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string|max:255',
        ]);

        $post = Blog::where('slug', $slug)->firstOrFail();

        $post->comments()->create($validated);

        return redirect()
            ->route('blog.show', $post->slug)
            ->with('success', 'Your comment has been submitted successfully!');
    }


    // ==========================================
    // BLOG MANAGEMENT
    // ==========================================

    public function manage(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'newest');

        $query = Blog::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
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
                break;
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('admin.blog.index', compact(
            'posts',
            'search',
            'sort'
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
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $slug = Str::slug($validated['title']);

        $originalSlug = $slug;
        $counter = 1;

        while (Blog::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        $validated['thumbnail'] = $request
            ->file('thumbnail')
            ->store('blogs', 'public');

        Blog::create($validated);

        return redirect()
            ->route('admin.blog')
            ->with('success', 'Blog article created successfully!');
    }

    public function edit($blog)
    {
        $post = Blog::findOrFail($blog);
        $categories = Category::orderBy('name')->get();

        return view('admin.blog.edit', compact(
            'post',
            'categories'
        ));
    }

    public function update(Request $request, $blog)
    {
        $post = Blog::findOrFail($blog);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $originalSlug = $validated['slug'];
        $counter = 1;

        while (
            Blog::where('slug', $validated['slug'])
                ->where('id', '!=', $post->id)
                ->exists()
        ) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('thumbnail')) {
            if (
                $post->thumbnail &&
                !Str::startsWith($post->thumbnail, ['http://', 'https://'])
            ) {
                Storage::disk('public')->delete($post->thumbnail);
            }

            $validated['thumbnail'] = $request
                ->file('thumbnail')
                ->store('blogs', 'public');
        } else {
            unset($validated['thumbnail']);
        }

        $post->update($validated);

        return redirect()
            ->route('admin.blog')
            ->with('success', 'Blog article updated successfully!');
    }

    public function destroy($blog)
    {
        $post = Blog::findOrFail($blog);

        if (
            $post->thumbnail &&
            !Str::startsWith($post->thumbnail, ['http://', 'https://'])
        ) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->delete();

        return redirect()
            ->route('admin.blog')
            ->with('success', 'Blog article deleted successfully!');
    }
}
