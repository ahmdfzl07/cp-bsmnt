<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\Hardware;
use App\Models\Inquiry;
use App\Models\OrganizationMember;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nexacore.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin123!'),
                'is_admin' => true,
            ]
        );

        if (CompanySetting::count() === 0) {
            CompanySetting::create([
                'company_name' => 'NexaCore Solusi Teknologi',
                'tagline' => 'System Development & Enterprise Hardware Partner',
                'hero_badge' => 'Mitra Teknologi Terpadu Sejak 2018',
                'hero_title' => 'Jasa Pembuatan Sistem Bisnis & Penjualan Hardware Resmi',
                'hero_subtitle' => 'Kami merancang perangkat lunak kustom—mulai dari ERP, POS, hingga aplikasi web & mobile—serta menyediakan server, jaringan, dan perangkat kasir bergaransi resmi.',
                'about_title' => 'Integrasi Sempurna Antara Software Kustom dan Hardware Andal',
                'about_description' => "NexaCore Solusi Teknologi hadir untuk menjawab kebutuhan perusahaan modern yang membutuhkan satu pintu layanan IT. Tim engineer kami membangun sistem informasi yang tepat guna sesuai alur kerja bisnis Anda.\n\nDi sisi lain, divisi hardware kami menyediakan perangkat kelas enterprise dan komersial—mulai dari server rack, firewall jaringan, hingga paket POS kasir siap pakai—lengkap dengan instalasi dan garansi resmi.",
                'vision' => 'Menjadi mitra transformasi digital dan infrastruktur IT nomor satu yang mendorong efisiensi dan pertumbuhan bisnis di Indonesia.',
                'mission' => 'Menghadirkan solusi perangkat lunak yang aman, skalabel, dan mudah digunakan, serta menyuplai perangkat keras original dengan dukungan teknis responsif.',
                'years_experience' => 8,
                'projects_completed' => 145,
                'hardware_sold' => 3400,
                'clients_count' => 98,
                'phone' => '+62 21 5550 8899',
                'whatsapp' => '6281234567890',
                'email' => 'hello@nexacore.id',
                'address' => 'Gedung CyberTech Lt. 5, Jl. HR Rasuna Said Kav. 12, Jakarta Selatan',
                'business_hours' => 'Senin – Jumat, 08:30 – 17:30 WIB',
                'footer_text' => 'Solusi Pembuatan Sistem Informasi & Pengadaan Hardware Terpercaya.',
            ]);
        }

        $services = [
            [
                'title' => 'Pengembangan Sistem ERP & Inventory Kustom',
                'slug' => 'pengembangan-sistem-erp-inventory-kustom',
                'category' => 'Enterprise System',
                'short_description' => 'Sistem manajemen operasional terpadu untuk gudang, pembelian, produksi, keuangan, dan laporan multi-cabang secara real-time.',
                'description' => "Kami merancang sistem ERP yang disesuaikan 100% dengan SOP perusahaan Anda—tanpa biaya lisensi per user yang membengkak.\n\nTerintegrasi dengan barcode scanner, printer thermal, serta sinkronisasi stok antar gudang dan cabang secara real-time.",
                'features' => [
                    'Manajemen Multi-Gudang & Multi-Cabang',
                    'Pembelian, Penjualan & Invoicing Otomatis',
                    'Integrasi Barcode Scanner & Printer Thermal',
                    'Hak Akses Role-Based & Audit Log Lengkap',
                    'Dashboard Analitik Keuangan Real-Time',
                ],
                'starting_price' => 'Mulai Rp 25.000.000',
                'estimated_duration' => '6 – 12 Minggu',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Pembuatan Aplikasi Web & Portal Perusahaan',
                'slug' => 'pembuatan-aplikasi-web-portal-perusahaan',
                'category' => 'Web Application',
                'short_description' => 'Aplikasi berbasis web modern dengan performa tinggi, keamanan berlapis, dan antarmuka responsif untuk operasional internal maupun publik.',
                'description' => "Dari portal pelanggan B2B, sistem booking & reservasi, hingga dashboard manajemen proyek internal.\n\nDibangun menggunakan arsitektur modern yang mudah dirawat, cepat diakses, dan siap terhubung dengan API pihak ketiga seperti payment gateway dan ekspedisi.",
                'features' => [
                    'Desain UI/UX Modern & Mobile Responsive',
                    'Integrasi Payment Gateway & WhatsApp API',
                    'Keamanan HTTPS, CSRF, & Enkripsi Data',
                    'Deployment Cloud / On-Premise Server',
                ],
                'starting_price' => 'Mulai Rp 12.000.000',
                'estimated_duration' => '3 – 6 Minggu',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Aplikasi Mobile Android & iOS',
                'slug' => 'aplikasi-mobile-android-ios',
                'category' => 'Mobile Development',
                'short_description' => 'Aplikasi mobile untuk sales lapangan, absensi GPS, kurir logistik, hingga aplikasi pelanggan yang terhubung langsung ke server pusat.',
                'description' => "Perluas jangkauan sistem bisnis Anda ke genggaman karyawan dan pelanggan. Mendukung mode offline-first untuk area minim sinyal, notifikasi push real-time, serta pelacakan lokasi.",
                'features' => [
                    'Kompatibel Android & iOS',
                    'Sinkronisasi Data Real-Time dengan Backend',
                    'Absensi Wajah / GPS & Scan QR Code',
                    'Publikasi ke Google Play Store & App Store',
                ],
                'starting_price' => 'Mulai Rp 20.000.000',
                'estimated_duration' => '6 – 10 Minggu',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Integrasi Hardware, IoT & Sistem Jaringan',
                'slug' => 'integrasi-hardware-iot-sistem-jaringan',
                'category' => 'System Integration',
                'short_description' => 'Menghubungkan mesin absensi biometrik, timbangan digital, gate parkir, sensor gudang, dan infrastruktur server ke sistem informasi Anda.',
                'description' => "Keunggulan utama kami adalah kemampuan menjembatani software dengan perangkat keras fisik di lapangan. Cocok untuk pabrik, rumah sakit, ritel, dan pergudangan.",
                'features' => [
                    'Integrasi Timbangan Digital & Sensor Suhu IoT',
                    'Setup Server Lokal, VPN Antar Cabang & Backup',
                    'Integrasi Mesin Kasir POS & EDC',
                    'Maintenance & SLA Support Berkala',
                ],
                'starting_price' => 'Mulai Rp 10.000.000',
                'estimated_duration' => '2 – 5 Minggu',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }

        $hardwares = [
            [
                'name' => 'Dell PowerEdge R250 Rack Server 1U',
                'slug' => 'dell-poweredge-r250-rack-server-1u',
                'category' => 'Server & Storage',
                'brand' => 'Dell Technologies',
                'sku' => 'SRV-DL-R250',
                'price' => 28500000,
                'stock_status' => 'in_stock',
                'warranty' => '3 Tahun Garansi Resmi ProSupport',
                'short_description' => 'Server rackmount 1U bertenaga Intel Xeon E-2336 untuk hosting ERP, database perusahaan, dan virtualisasi kantor.',
                'description' => 'Server ringkas namun bertenaga tinggi yang dirancang khusus untuk kebutuhan UKM hingga korporasi menengah. Mendukung RAID hardware dan manajemen jarak jauh iDRAC9.',
                'specifications' => [
                    'Processor' => 'Intel Xeon E-2336 2.9GHz (6 Core / 12 Thread)',
                    'Memory' => '32GB DDR4 ECC UDIMM (Up to 128GB)',
                    'Storage' => '2x 960GB Enterprise SATA SSD (RAID 1)',
                    'Network' => 'Dual 1GbE LOM + iDRAC9 Basic',
                    'Form Factor' => '1U Rackmount Chassis',
                ],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Paket Kasir POS Pro Touchscreen + Printer & Scanner',
                'slug' => 'paket-kasir-pos-pro-touchscreen',
                'category' => 'POS & Kasir',
                'brand' => 'Sunmi / NexaPOS',
                'sku' => 'POS-NX-PRO01',
                'price' => 6850000,
                'stock_status' => 'in_stock',
                'warranty' => '1 Tahun Garansi Resmi + Support Setup',
                'short_description' => 'Paket perangkat keras kasir lengkap siap pakai: terminal layar sentuh 15.6", printer thermal 80mm, laci uang, dan barcode scanner 2D.',
                'description' => 'Solusi perangkat kasir lengkap untuk restoran, kafe, minimarket, apotek, dan toko ritel. Sudah teruji kompatibel dengan sistem POS berbasis web maupun Android.',
                'specifications' => [
                    'Layar Utama' => '15.6" Full HD Capacitive Touchscreen',
                    'Spesifikasi Terminal' => 'Intel Core i5 / 8GB RAM / 256GB SSD',
                    'Printer' => 'Thermal Auto-Cutter 80mm USB + LAN',
                    'Scanner' => '2D Omnidirectional Barcode & QR Scanner',
                    'Cash Drawer' => 'Metal 5 Bill / 8 Coin RJ11 Heavy Duty',
                ],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'MikroTik CCR2004-16G-2S+ Cloud Core Router',
                'slug' => 'mikrotik-ccr2004-16g-2s-router',
                'category' => 'Networking & Security',
                'brand' => 'MikroTik',
                'sku' => 'NET-MT-CCR2004',
                'price' => 9400000,
                'stock_status' => 'in_stock',
                'warranty' => '1 Tahun Garansi Distributor Resmi',
                'short_description' => 'Router enterprise dengan 16 port Gigabit Ethernet dan 2 slot SFP+ 10G untuk manajemen bandwidth, VPN site-to-site, dan failover ISP.',
                'description' => 'Ideal sebagai core router kantor pusat maupun cabang dengan trafik tinggi, mendukung multiple ISP load balancing dan VPN terenkripsi antar cabang.',
                'specifications' => [
                    'CPU' => 'AL32400 1.7 GHz ARM 64-bit (4 Core)',
                    'RAM' => '4GB DDR4',
                    'Port Ethernet' => '16x 10/100/1000 Gigabit Ports',
                    'Fiber Uplink' => '2x 10G SFP+ Cages',
                    'Power' => 'Dual Redundant AC Power Supply',
                ],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Lenovo ThinkStation P3 Tiny Workstation',
                'slug' => 'lenovo-thinkstation-p3-tiny-workstation',
                'category' => 'Workstation & PC',
                'brand' => 'Lenovo',
                'sku' => 'WS-LN-P3TINY',
                'price' => 17900000,
                'stock_status' => 'in_stock',
                'warranty' => '3 Tahun Garansi Resmi On-Site',
                'short_description' => 'Workstation ultra-ringkas berstandar ISV untuk tim engineering, desain CAD, pengolahan data, dan operasional kantor intensif.',
                'description' => 'Performa desktop workstation penuh dalam bodi 1 liter yang hemat tempat dan hemat daya, mendukung hingga 6 layar monitor sekaligus.',
                'specifications' => [
                    'Processor' => 'Intel Core i7-13700 (16 Core)',
                    'Memory' => '16GB DDR5-4800 (Upgradeable to 64GB)',
                    'Storage' => '512GB NVMe PCIe Gen4 SSD',
                    'Graphics' => 'NVIDIA T400 4GB GDDR6',
                    'OS' => 'Windows 11 Pro Original',
                ],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Synology RackStation RS1221+ NAS Storage 8-Bay',
                'slug' => 'synology-rackstation-rs1221-nas-8-bay',
                'category' => 'Server & Storage',
                'brand' => 'Synology',
                'sku' => 'STR-SYN-RS1221',
                'price' => 24200000,
                'stock_status' => 'pre_order',
                'warranty' => '3 Tahun Garansi Resmi Synology',
                'short_description' => 'Penyimpanan jaringan 8-bay rackmount 2U untuk backup otomatis data perusahaan, file server tim, dan arsip dokumen.',
                'description' => 'Dilengkapi prosesor AMD Ryzen Quad-Core dengan kedalaman sasis pendek sehingga cocok untuk wall-mount maupun rack server standar.',
                'specifications' => [
                    'CPU' => 'AMD Ryzen V1500B Quad-Core 2.2 GHz',
                    'RAM' => '4GB DDR4 ECC (Up to 32GB)',
                    'Drive Bays' => '8x 3.5"/2.5" SATA HDD/SSD',
                    'LAN Ports' => '4x 1GbE RJ-45 (Link Aggregation)',
                    'Expansion' => '1x PCIe Gen3 x8 Slot (10GbE Ready)',
                ],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'ZKTeco SpeedFace V5L Terminal Absensi & Akses Pintu',
                'slug' => 'zkteco-speedface-v5l-absensi-akses',
                'category' => 'IoT & Security',
                'brand' => 'ZKTeco',
                'sku' => 'IOT-ZK-SFV5L',
                'price' => 4350000,
                'stock_status' => 'in_stock',
                'warranty' => '1 Tahun Garansi Resmi',
                'short_description' => 'Mesin absensi biometrik pengenalan wajah & telapak tangan dengan API siap integrasi ke sistem HRIS perusahaan.',
                'description' => 'Mempercepat proses absensi karyawan tanpa kontak fisik, dilengkapi kontrol akses pintu magnetik dan sinkronisasi log ke server HRIS.',
                'specifications' => [
                    'Kapasitas Wajah' => '6.000 Wajah / 3.000 Telapak Tangan',
                    'Kapasitas Log' => '200.000 Catatan Transaksi',
                    'Koneksi' => 'TCP/IP, WiFi, RS485, Wiegand',
                    'Layar' => '5-Inch Touch Screen',
                    'Integrasi' => 'SDK / Push API ke Web HRIS',
                ],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($hardwares as $hardware) {
            Hardware::updateOrCreate(['slug' => $hardware['slug']], $hardware);
        }

        $portfolios = [
            [
                'title' => 'Implementasi Sistem ERP Gudang & Pengadaan Server PT Mitra Logistik',
                'slug' => 'erp-gudang-server-pt-mitra-logistik',
                'client_name' => 'PT Mitra Logistik Nusantara',
                'category' => 'hybrid',
                'summary' => 'Pembangunan sistem manajemen stok 6 gudang terintegrasi barcode scanner beserta instalasi server rack on-premise dan VPN antar cabang.',
                'description' => 'Klien membutuhkan sistem pencatatan barang masuk/keluar yang akurat sekaligus infrastruktur server lokal yang stabil. Tim kami membangun web ERP Laravel, menyuplai 2 unit Dell PowerEdge Server, router MikroTik di 6 cabang, serta 24 unit handheld barcode scanner.',
                'tech_stack' => 'Laravel, MySQL, Dell PowerEdge, MikroTik VPN',
                'completed_year' => '2026',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Aplikasi POS Multi-Outlet & Pengadaan 18 Set Hardware Kasir',
                'slug' => 'aplikasi-pos-multi-outlet-kopi-senja',
                'client_name' => 'Jaringan Ritel Kopi Senja',
                'category' => 'hybrid',
                'summary' => 'Pembuatan aplikasi kasir cloud terpusat dan pengadaan paket hardware kasir touchscreen lengkap untuk 18 gerai di Jabodetabek.',
                'description' => 'Memudahkan pemilik memantau omzet harian dan stok bahan baku seluruh cabang secara real-time, lengkap dengan paket POS touchscreen, thermal printer, dan cash drawer.',
                'tech_stack' => 'Web POS, REST API, Sunmi Terminal, Thermal Printer',
                'completed_year' => '2025',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Sistem Informasi Klinik & Rekam Medis Elektronik',
                'slug' => 'sistem-informasi-klinik-medika-sehat',
                'client_name' => 'Klinik Utama Medika Sehat',
                'category' => 'system',
                'summary' => 'Digitalisasi antrean pasien, rekam medis dokter, resep farmasi, hingga integrasi klaim dan laporan keuangan klinik.',
                'description' => 'Mengurangi waktu tunggu pasien hingga 45% dengan modul pendaftaran digital, antrean poli real-time, dan kontrol stok obat dengan peringatan kadaluarsa.',
                'tech_stack' => 'Laravel, Tailwind CSS, MySQL, Bridging API',
                'completed_year' => '2025',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Modernisasi Jaringan & NAS Backup Gedung Perkantoran',
                'slug' => 'modernisasi-jaringan-nas-backup-kantor',
                'client_name' => 'PT Graha Karya Mandiri',
                'category' => 'hardware',
                'summary' => 'Pengadaan dan konfigurasi Core Router, Switch Managed Gigabit, Access Point Enterprise, dan Synology NAS 64TB.',
                'description' => 'Meningkatkan stabilitas jaringan untuk 150+ workstation serta menerapkan jadwal backup otomatis harian yang terenkripsi.',
                'tech_stack' => 'MikroTik CCR, Synology RS1221+, VLAN & Failover',
                'completed_year' => '2026',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::updateOrCreate(['slug' => $portfolio['slug']], $portfolio);
        }

        if (Inquiry::count() === 0) {
            Inquiry::create([
                'name' => 'Budi Santoso',
                'email' => 'budi@majuabadi.co.id',
                'phone' => '081299887766',
                'company_name' => 'PT Maju Abadi Sejahtera',
                'interest_type' => 'Sistem + Hardware',
                'subject' => 'Permintaan Penawaran Sistem ERP & 5 Unit PC Kasir',
                'message' => 'Halo tim NexaCore, kami berencana membangun sistem inventory untuk 3 cabang beserta pengadaan perangkat kasirnya. Mohon jadwal demo minggu ini.',
                'is_read' => false,
            ]);
        }

        if (OrganizationMember::count() === 0) {
            $komisaris = OrganizationMember::create([
                'parent_id' => null,
                'position_title' => 'Komisaris',
                'person_name' => 'Hendra Wijaya, S.T., M.M.',
                'division' => 'Dewan Komisaris',
                'description' => 'Pengawasan tata kelola perusahaan, strategi bisnis jangka panjang, dan persetujuan kebijakan utama.',
                'sort_order' => 1,
                'is_active' => true,
            ]);

            $direktur = OrganizationMember::create([
                'parent_id' => $komisaris->id,
                'position_title' => 'Direktur',
                'person_name' => 'Rizky Pratama, S.Kom.',
                'division' => 'Direksi',
                'description' => 'Memimpin operasional harian perusahaan, pengembangan proyek sistem informasi, serta kemitraan hardware.',
                'sort_order' => 2,
                'is_active' => true,
            ]);

            $divisions = [
                [
                    'position_title' => 'Akuntansi',
                    'person_name' => 'Sari Wulandari, S.E.',
                    'division' => 'Keuangan & Akuntansi',
                    'description' => 'Pengelolaan pembukuan, invoicing proyek sistem, pengadaan hardware, perpajakan, dan laporan keuangan.',
                    'sort_order' => 3,
                ],
                [
                    'position_title' => 'HR',
                    'person_name' => 'Nadia Putri, S.Psi.',
                    'division' => 'Human Resources',
                    'description' => 'Rekrutmen talenta IT, pengembangan SDM, administrasi kepegawaian, dan budaya kerja perusahaan.',
                    'sort_order' => 4,
                ],
                [
                    'position_title' => 'Programmer',
                    'person_name' => 'Bagas Ramadhan, S.Kom.',
                    'division' => 'Divisi Pembuatan Sistem',
                    'description' => 'Analisis kebutuhan, arsitektur perangkat lunak, pengembangan aplikasi web, mobile, ERP, dan API.',
                    'sort_order' => 5,
                ],
                [
                    'position_title' => 'IT Support',
                    'person_name' => 'Dimas Saputra, A.Md.',
                    'division' => 'Divisi Hardware & Support',
                    'description' => 'Perakitan & pengujian hardware, instalasi perangkat POS/server di klien, serta layanan purna jual.',
                    'sort_order' => 6,
                ],
                [
                    'position_title' => 'Jaringan',
                    'person_name' => 'Fajar Nugroho, S.T.',
                    'division' => 'Divisi Infrastruktur Jaringan',
                    'description' => 'Konfigurasi router enterprise, firewall, VPN antar cabang, VLAN, server rack, dan keamanan jaringan.',
                    'sort_order' => 7,
                ],
            ];

            foreach ($divisions as $member) {
                OrganizationMember::create(array_merge($member, [
                    'parent_id' => $direktur->id,
                    'is_active' => true,
                ]));
            }
        }
    }
}
