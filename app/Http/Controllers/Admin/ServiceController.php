<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::ordered()->paginate(12);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        $data['slug'] = MediaHelper::uniqueSlug(Service::class, $data['title']);
        $data['image_path'] = MediaHelper::uploadImage($request->file('image'), 'services');

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan pembuatan sistem berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request);

        if ($service->title !== $data['title']) {
            $data['slug'] = MediaHelper::uniqueSlug(Service::class, $data['title'], $service->id);
        }

        if ($request->boolean('remove_image')) {
            MediaHelper::deleteImage($service->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaHelper::uploadImage($request->file('image'), 'services', $service->image_path);
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        MediaHelper::deleteImage($service->image_path);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:100'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'features_text' => ['nullable', 'string', 'max:3000'],
            'starting_price' => ['nullable', 'string', 'max:100'],
            'estimated_duration' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $validated['features'] = MediaHelper::parseLines($validated['features_text'] ?? null);
        unset($validated['features_text'], $validated['image']);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
