<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Hardware;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'services' => Service::count(),
            'active_services' => Service::active()->count(),
            'hardwares' => Hardware::count(),
            'active_hardwares' => Hardware::active()->count(),
            'portfolios' => Portfolio::count(),
            'unread_inquiries' => Inquiry::where('is_read', false)->count(),
            'total_inquiries' => Inquiry::count(),
        ];

        $recentInquiries = Inquiry::latest()->take(5)->get();
        $setting = CompanySetting::current();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'setting'));
    }
}
