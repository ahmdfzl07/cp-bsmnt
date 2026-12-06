<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanySettingController extends Controller
{
    public function edit(): View
    {
        $setting = CompanySetting::first() ?? CompanySetting::current();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'hero_badge' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:220'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'about_title' => ['nullable', 'string', 'max:200'],
            'about_description' => ['nullable', 'string', 'max:5000'],
            'vision' => ['nullable', 'string', 'max:1000'],
            'mission' => ['nullable', 'string', 'max:1000'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:200'],
            'projects_completed' => ['required', 'integer', 'min:0', 'max:100000'],
            'hardware_sold' => ['required', 'integer', 'min:0', 'max:10000000'],
            'clients_count' => ['required', 'integer', 'min:0', 'max:100000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'business_hours' => ['nullable', 'string', 'max:150'],
            'footer_text' => ['nullable', 'string', 'max:250'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'max:4096'],
            'about_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $setting = CompanySetting::first() ?? new CompanySetting();

        $imageFields = [
            'logo' => ['column' => 'logo_path', 'dir' => 'company', 'remove' => 'remove_logo'],
            'hero_image' => ['column' => 'hero_image_path', 'dir' => 'company', 'remove' => 'remove_hero_image'],
            'about_image' => ['column' => 'about_image_path', 'dir' => 'company', 'remove' => 'remove_about_image'],
        ];

        foreach ($imageFields as $input => $cfg) {
            $column = $cfg['column'];
            if ($request->boolean($cfg['remove'])) {
                MediaHelper::deleteImage($setting->{$column});
                $validated[$column] = null;
            }
            if ($request->hasFile($input)) {
                $validated[$column] = MediaHelper::uploadImage($request->file($input), $cfg['dir'], $setting->{$column});
            }
            unset($validated[$input]);
        }

        $setting->fill($validated);
        $setting->save();

        return redirect()->route('admin.settings.edit')->with('success', 'Profil perusahaan & media berhasil diperbarui.');
    }
}
