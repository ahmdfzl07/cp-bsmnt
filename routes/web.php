<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanySettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HardwareController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\OrganizationMemberController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Company Profile Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/jasa-sistem', [PublicController::class, 'services'])->name('services.index');
Route::get('/jasa-sistem/{slug}', [PublicController::class, 'serviceShow'])->name('services.show');
Route::get('/katalog-hardware', [PublicController::class, 'hardware'])->name('hardware.index');
Route::get('/katalog-hardware/{slug}', [PublicController::class, 'hardwareShow'])->name('hardware.show');
Route::get('/portofolio', [PublicController::class, 'portfolio'])->name('portfolio.index');
Route::get('/struktur-organisasi', [PublicController::class, 'organization'])->name('organization.index');
Route::post('/kontak', [PublicController::class, 'storeInquiry'])->name('contact.store');

// Fallback media route for shared hosting when public/storage symlink is absent
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
    abort_if($cleanPath === '' || ! Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath), 404);

    return Illuminate\Support\Facades\Storage::disk('public')->response($cleanPath);
})->where('path', '.*')->name('storage.fallback');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin CMS Routes
    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil-perusahaan', [CompanySettingController::class, 'edit'])->name('settings.edit');
        Route::put('/profil-perusahaan', [CompanySettingController::class, 'update'])->name('settings.update');

        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('hardwares', HardwareController::class)->except(['show']);
        Route::resource('portfolios', PortfolioController::class)->except(['show']);
        Route::resource('struktur-organisasi', OrganizationMemberController::class)
            ->names('organization')
            ->parameters(['struktur-organisasi' => 'organization'])
            ->except(['show']);

        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/inquiries/{inquiry}/toggle-read', [InquiryController::class, 'toggleRead'])->name('inquiries.toggle-read');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/akun', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
    });
});
