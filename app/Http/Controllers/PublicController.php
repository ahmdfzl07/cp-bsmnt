<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Hardware;
use App\Models\Inquiry;
use App\Models\OrganizationMember;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $setting = CompanySetting::current();

        $featuredServices = Service::active()
            ->ordered()
            ->orderByDesc('is_featured')
            ->take(4)
            ->get();

        $featuredHardwares = Hardware::active()
            ->ordered()
            ->orderByDesc('is_featured')
            ->take(6)
            ->get();

        $featuredPortfolios = Portfolio::active()
            ->orderByDesc('is_featured')
            ->latest()
            ->take(4)
            ->get();

        $orgRoots = $this->orgTree();

        return view('public.home', compact(
            'setting',
            'featuredServices',
            'featuredHardwares',
            'featuredPortfolios',
            'orgRoots'
        ));
    }

    public function services(Request $request): View
    {
        $setting = CompanySetting::current();
        $categories = Service::active()->distinct()->pluck('category')->filter()->values();
        $selectedCategory = $request->string('category')->toString();

        $services = Service::active()
            ->when($selectedCategory !== '', fn ($q) => $q->where('category', $selectedCategory))
            ->ordered()
            ->get();

        return view('public.services', compact('setting', 'services', 'categories', 'selectedCategory'));
    }

    public function serviceShow(string $slug): View
    {
        $setting = CompanySetting::current();
        $service = Service::active()->where('slug', $slug)->firstOrFail();
        $otherServices = Service::active()->where('id', '!=', $service->id)->ordered()->take(3)->get();

        return view('public.service-show', compact('setting', 'service', 'otherServices'));
    }

    public function hardware(Request $request): View
    {
        $setting = CompanySetting::current();
        $categories = Hardware::active()->distinct()->pluck('category')->filter()->values();
        $selectedCategory = $request->string('category')->toString();
        $search = $request->string('q')->trim()->toString();

        $hardwares = Hardware::active()
            ->when($selectedCategory !== '', fn ($q) => $q->where('category', $selectedCategory))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            })
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('public.hardware', compact('setting', 'hardwares', 'categories', 'selectedCategory', 'search'));
    }

    public function hardwareShow(string $slug): View
    {
        $setting = CompanySetting::current();
        $hardware = Hardware::active()->where('slug', $slug)->firstOrFail();
        $relatedHardwares = Hardware::active()
            ->where('id', '!=', $hardware->id)
            ->where('category', $hardware->category)
            ->ordered()
            ->take(3)
            ->get();

        return view('public.hardware-show', compact('setting', 'hardware', 'relatedHardwares'));
    }

    public function portfolio(Request $request): View
    {
        $setting = CompanySetting::current();
        $selectedCategory = $request->string('category')->toString();

        $portfolios = Portfolio::active()
            ->when($selectedCategory !== '', fn ($q) => $q->where('category', $selectedCategory))
            ->latest()
            ->get();

        return view('public.portfolio', compact('setting', 'portfolios', 'selectedCategory'));
    }

    public function organization(): View
    {
        $setting = CompanySetting::current();
        $orgRoots = $this->orgTree();

        return view('public.organization', compact('setting', 'orgRoots'));
    }

    private function orgTree()
    {
        return OrganizationMember::active()
            ->whereNull('parent_id')
            ->with(['activeChildren.activeChildren'])
            ->ordered()
            ->get();
    }

    public function storeInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'interest_type' => ['required', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        Inquiry::create($validated);

        return back()->with('inquiry_success', 'Terima kasih! Permintaan konsultasi/penawaran Anda telah kami terima dan akan segera ditindaklanjuti tim kami.');
    }
}
