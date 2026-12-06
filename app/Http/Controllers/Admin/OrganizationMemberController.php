<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationMember;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationMemberController extends Controller
{
    public function index(): View
    {
        $members = OrganizationMember::with('parent')
            ->ordered()
            ->paginate(20);

        return view('admin.organization.index', compact('members'));
    }

    public function create(): View
    {
        $parents = OrganizationMember::ordered()->get();

        return view('admin.organization.form', [
            'member' => new OrganizationMember(['is_active' => true, 'sort_order' => 0]),
            'parents' => $parents,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMember($request);
        $data['photo_path'] = MediaHelper::uploadImage($request->file('photo'), 'organization');

        OrganizationMember::create($data);

        return redirect()->route('admin.organization.index')
            ->with('success', 'Anggota struktur organisasi berhasil ditambahkan.');
    }

    public function edit(OrganizationMember $organization): View
    {
        $parents = OrganizationMember::where('id', '!=', $organization->id)
            ->ordered()
            ->get();

        return view('admin.organization.form', [
            'member' => $organization,
            'parents' => $parents,
        ]);
    }

    public function update(Request $request, OrganizationMember $organization): RedirectResponse
    {
        $data = $this->validateMember($request, $organization->id);

        if ($request->boolean('remove_photo')) {
            MediaHelper::deleteImage($organization->photo_path);
            $data['photo_path'] = null;
        }

        if ($request->hasFile('photo')) {
            $data['photo_path'] = MediaHelper::uploadImage($request->file('photo'), 'organization', $organization->photo_path);
        }

        $organization->update($data);

        return redirect()->route('admin.organization.index')
            ->with('success', 'Data struktur organisasi berhasil diperbarui.');
    }

    public function destroy(OrganizationMember $organization): RedirectResponse
    {
        MediaHelper::deleteImage($organization->photo_path);
        $organization->delete();

        return redirect()->route('admin.organization.index')
            ->with('success', 'Anggota struktur organisasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMember(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:organization_members,id'],
            'position_title' => ['required', 'string', 'max:120'],
            'person_name' => ['required', 'string', 'max:150'],
            'division' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($ignoreId && isset($validated['parent_id']) && (int) $validated['parent_id'] === $ignoreId) {
            $validated['parent_id'] = null;
        }

        unset($validated['photo']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
