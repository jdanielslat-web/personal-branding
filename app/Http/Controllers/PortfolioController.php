<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioController extends Controller
{
    // Display portfolio with search, sorting, and pagination
    public function index(Request $request)
    {
        $query = Portfolio::with('technologies');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

    // Filter by technology
    if ($request->filled('technology')) {
        $technologyId = $request->technology;

        $query->whereHas('technologies', function ($q) use ($technologyId) {
            $q->where('technologies.id', $technologyId);
        });
    }

        // Sorting
        $sort = $request->get('sort', 'latest');

        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;

            case 'title':
                $query->orderBy('title', 'asc');
                break;

            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        // Pagination
        $projects = $query->paginate(3)->withQueryString();

        $technologies = Technology::orderBy('name')->get();

        return view('portfolio', compact('projects', 'technologies'));
    }

    // Show create form
    public function create()
    {
        $technologies = Technology::orderBy('name')->get();

        return view('portfolio-create', compact('technologies'));
    }

    // Store new portfolio
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'project_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('portfolios', 'public');
        }

        $data = $validated;
unset($data['technologies']);

$portfolio = Portfolio::create($data);

        $portfolio->technologies()->sync(
            $validated['technologies'] ?? []
        );

        return redirect()->route('portfolio')
            ->with('success', 'Portfolio created successfully.');
    }

    // Show edit form
    public function edit(Portfolio $portfolio)
    {
        $technologies = Technology::orderBy('name')->get();

        $portfolio->load('technologies');

        return view('portfolio-edit', compact(
            'portfolio',
            'technologies'
        ));
    }

    // Update portfolio
    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'project_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {
            if (
    $portfolio->image &&
    !Str::startsWith($portfolio->image, ['http://', 'https://'])
) {
    Storage::disk('public')->delete($portfolio->image);
}

            $validated['image'] = $request->file('image')
                ->store('portfolios', 'public');
        }

        $data = $validated;
unset($data['technologies']);

$portfolio->update($data);

        $portfolio->technologies()->sync(
            $validated['technologies'] ?? []
        );

        return redirect()->route('portfolio')
            ->with('success', 'Portfolio updated successfully.');
    }

    // Delete portfolio
    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()->route('portfolio')
            ->with('success', 'Portfolio deleted successfully.');
    }
}
