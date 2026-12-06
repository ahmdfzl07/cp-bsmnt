<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hardware;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HardwareController extends Controller
{
    public function index(): View
    {
        $hardwares = Hardware::ordered()->paginate(12);

        return view('admin.hardwares.index', compact('hardwares'));
    }

    public function create(): View
    {
        return view('admin.hardwares.form', [
            'hardware' => new Hardware(['is_active' => true, 'stock_status' => 'in_stock', 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateHardware($request);
        $data['slug'] = MediaHelper::uniqueSlug(Hardware::class, $data['name']);
        $data['image_path'] = MediaHelper::uploadImage($request->file('image'), 'hardwares');

        Hardware::create($data);

        return redirect()->route('admin.hardwares.index')->with('success', 'Produk hardware berhasil ditambahkan.');
    }

    public function edit(Hardware $hardware): View
    {
        return view('admin.hardwares.form', compact('hardware'));
    }

    public function update(Request $request, Hardware $hardware): RedirectResponse
    {
        $data = $this->validateHardware($request);

        if ($hardware->name !== $data['name']) {
            $data['slug'] = MediaHelper::uniqueSlug(Hardware::class, $data['name'], $hardware->id);
        }

        if ($request->boolean('remove_image')) {
            MediaHelper::deleteImage($hardware->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaHelper::uploadImage($request->file('image'), 'hardwares', $hardware->image_path);
        }

        $hardware->update($data);

        return redirect()->route('admin.hardwares.index')->with('success', 'Produk hardware berhasil diperbarui.');
    }

    public function destroy(Hardware $hardware): RedirectResponse
    {
        MediaHelper::deleteImage($hardware->image_path);
        $hardware->delete();

        return redirect()->route('admin.hardwares.index')->with('success', 'Produk hardware berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateHardware(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],
            'sku' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'integer', 'min:0'],
            'stock_status' => ['required', 'in:in_stock,pre_order,out_of_stock'],
            'warranty' => ['nullable', 'string', 'max:150'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'specifications_text' => ['nullable', 'string', 'max:4000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $validated['specifications'] = MediaHelper::parseKeyValueLines($validated['specifications_text'] ?? null);
        unset($validated['specifications_text'], $validated['image']);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
