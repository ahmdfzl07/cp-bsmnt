<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::latest()->paginate(12);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        return view('admin.portfolios.form', [
            'portfolio' => new Portfolio(['is_active' => true, 'category' => 'hybrid', 'completed_year' => date('Y')]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePortfolio($request);
        $data['slug'] = MediaHelper::uniqueSlug(Portfolio::class, $data['title']);
        $data['image_path'] = MediaHelper::uploadImage($request->file('image'), 'portfolios');

        Portfolio::create($data);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio proyek berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.form', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $this->validatePortfolio($request);

        if ($portfolio->title !== $data['title']) {
            $data['slug'] = MediaHelper::uniqueSlug(Portfolio::class, $data['title'], $portfolio->id);
        }

        if ($request->boolean('remove_image')) {
            MediaHelper::deleteImage($portfolio->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaHelper::uploadImage($request->file('image'), 'portfolios', $portfolio->image_path);
        }

        $portfolio->update($data);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        MediaHelper::deleteImage($portfolio->image_path);
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePortfolio(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'in:system,hardware,hybrid'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'tech_stack' => ['nullable', 'string', 'max:250'],
            'completed_year' => ['nullable', 'string', 'max:10'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        unset($validated['image']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
