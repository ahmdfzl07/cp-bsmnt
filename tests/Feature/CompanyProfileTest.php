<?php

namespace Tests\Feature;

use App\Models\CompanySetting;
use App\Models\Hardware;
use App\Models\Inquiry;
use App\Models\OrganizationMember;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_and_visitor_can_submit_inquiry(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Jasa Pembuatan Sistem')
            ->assertSee('Komisaris')
            ->assertSee('Direktur')
            ->assertSee('Akuntansi')
            ->assertSee('HR')
            ->assertSee('Programmer')
            ->assertSee('IT Support')
            ->assertSee('Jaringan');
        $this->get('/jasa-sistem')->assertOk();
        $this->get('/katalog-hardware')->assertOk();
        $this->get('/portofolio')->assertOk();
        $this->get('/struktur-organisasi')
            ->assertOk()
            ->assertSee('Komisaris')
            ->assertSee('Direktur')
            ->assertSee('Akuntansi')
            ->assertSee('HR')
            ->assertSee('Programmer')
            ->assertSee('IT Support')
            ->assertSee('Jaringan');

        $response = $this->post('/kontak', [
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'phone' => '08123456789',
            'company_name' => 'PT Sinar Jaya',
            'interest_type' => 'Sistem + Hardware',
            'subject' => 'Penawaran Sistem Gudang dan Scanner',
            'message' => 'Mohon kirimkan proposal dan daftar harga.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'email' => 'andi@example.com',
            'subject' => 'Penawaran Sistem Gudang dan Scanner',
        ]);
    }

    public function test_admin_routes_require_authenticated_admin_user(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/services')->assertRedirect('/admin/login');

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)
            ->get('/admin')
            ->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'email' => $regularUser->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_login_and_upload_dynamic_company_content(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'email' => 'admin@test.local',
            'password' => 'Secret123!',
            'is_admin' => true,
        ]);

        // Login
        $this->post('/admin/login', [
            'email' => 'admin@test.local',
            'password' => 'Secret123!',
        ])->assertRedirect('/admin');

        $this->actingAs($admin)->get('/admin')->assertOk();

        // Update company settings with uploaded logo & hero image
        $logo = UploadedFile::fake()->image('logo.png', 200, 200);
        $hero = UploadedFile::fake()->image('hero.jpg', 1200, 600);

        $this->actingAs($admin)->put('/admin/profil-perusahaan', [
            'company_name' => 'PT TechSolusi Dinamis',
            'tagline' => 'Sistem & Hardware Terpadu',
            'hero_title' => 'Solusi Sistem & Hardware Perusahaan Modern',
            'years_experience' => 10,
            'projects_completed' => 200,
            'hardware_sold' => 5000,
            'clients_count' => 150,
            'logo' => $logo,
            'hero_image' => $hero,
        ])->assertRedirect('/admin/profil-perusahaan');

        $setting = CompanySetting::first();
        $this->assertNotNull($setting);
        $this->assertSame('PT TechSolusi Dinamis', $setting->company_name);
        Storage::disk('public')->assertExists($setting->logo_path);
        Storage::disk('public')->assertExists($setting->hero_image_path);

        // Create service with image
        $serviceImg = UploadedFile::fake()->image('service.jpg', 800, 500);
        $this->actingAs($admin)->post('/admin/services', [
            'title' => 'Sistem HRIS & Payroll Kustom',
            'category' => 'Enterprise System',
            'short_description' => 'Kelola absensi, lembur, dan penggajian otomatis.',
            'features_text' => "Absensi GPS\nHitung PPh21 Otomatis",
            'starting_price' => 'Rp 18.000.000',
            'is_active' => '1',
            'is_featured' => '1',
            'image' => $serviceImg,
        ])->assertRedirect('/admin/services');

        $service = Service::where('title', 'Sistem HRIS & Payroll Kustom')->firstOrFail();
        Storage::disk('public')->assertExists($service->image_path);
        $this->assertSame(['Absensi GPS', 'Hitung PPh21 Otomatis'], $service->features);

        // Create hardware with image & specifications
        $hwImg = UploadedFile::fake()->image('server.jpg', 800, 600);
        $this->actingAs($admin)->post('/admin/hardwares', [
            'name' => 'HPE ProLiant DL360 Gen11',
            'category' => 'Server & Storage',
            'brand' => 'HPE',
            'sku' => 'HPE-DL360-G11',
            'price' => 45000000,
            'stock_status' => 'in_stock',
            'short_description' => 'Server enterprise 1U dual socket.',
            'specifications_text' => "CPU: Intel Xeon Silver\nRAM: 64GB DDR5",
            'is_active' => '1',
            'is_featured' => '1',
            'image' => $hwImg,
        ])->assertRedirect('/admin/hardwares');

        $hardware = Hardware::where('sku', 'HPE-DL360-G11')->firstOrFail();
        Storage::disk('public')->assertExists($hardware->image_path);
        $this->assertSame(['CPU' => 'Intel Xeon Silver', 'RAM' => '64GB DDR5'], $hardware->specifications);

        // Create portfolio
        $this->actingAs($admin)->post('/admin/portfolios', [
            'title' => 'Proyek ERP Manufaktur',
            'category' => 'hybrid',
            'summary' => 'Integrasi ERP dan 10 unit server.',
            'is_active' => '1',
            'is_featured' => '1',
        ])->assertRedirect('/admin/portfolios');

        $this->assertDatabaseHas('portfolios', ['title' => 'Proyek ERP Manufaktur']);

        // Create organization member with photo
        $orgPhoto = UploadedFile::fake()->image('komisaris.jpg', 400, 400);
        $this->actingAs($admin)->post('/admin/struktur-organisasi', [
            'position_title' => 'Komisaris Utama',
            'person_name' => 'Bambang Sudjatmiko',
            'division' => 'Dewan Komisaris',
            'description' => 'Pengawas strategis perusahaan.',
            'sort_order' => 1,
            'is_active' => '1',
            'photo' => $orgPhoto,
        ])->assertRedirect('/admin/struktur-organisasi');

        $orgMember = OrganizationMember::where('person_name', 'Bambang Sudjatmiko')->firstOrFail();
        Storage::disk('public')->assertExists($orgMember->photo_path);

        // Verify newly uploaded content renders dynamically on public homepage
        $this->get('/')
            ->assertOk()
            ->assertSee('PT TechSolusi Dinamis')
            ->assertSee('Sistem HRIS &amp; Payroll Kustom', false)
            ->assertSee('HPE ProLiant DL360 Gen11')
            ->assertSee('Proyek ERP Manufaktur');

        // Verify inquiry management
        $inquiry = Inquiry::create([
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'interest_type' => 'Pembelian Hardware',
            'subject' => 'Tanya Harga Server',
            'message' => 'Apakah ready stock?',
        ]);

        $this->actingAs($admin)->get("/admin/inquiries/{$inquiry->id}")->assertOk();
        $this->assertTrue($inquiry->fresh()->is_read);
    }
}
