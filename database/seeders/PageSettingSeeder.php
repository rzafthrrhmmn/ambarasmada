<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageSettingSeeder extends Seeder
{
    /**
     * Halaman yang tersedia dalam ruang lingkup skripsi. Kunci halaman
     * disesuaikan dengan route yang ada di routes/web.php.
     */
    private const PAGES = [
        'dashboard' => [
            'label' => 'Pangkalan (Dashboard)',
            'route_prefix' => '/dashboard',
            'is_enabled' => true,
            'coming_soon_title' => 'Halaman Pangkalan',
            'coming_soon_message' => 'Halaman pangkalan sedang tidak tersedia untuk pengguna umum.',
        ],
        'announcements' => [
            'label' => 'Pengumuman',
            'route_prefix' => '/announcements',
            'is_enabled' => true,
            'coming_soon_title' => 'Pengumuman',
            'coming_soon_message' => 'Halaman pengumuman sedang tidak tersedia.',
        ],
        'inventory' => [
            'label' => 'Inventaris',
            'route_prefix' => '/inventory',
            'is_enabled' => true,
            'coming_soon_title' => 'Inventaris',
            'coming_soon_message' => 'Halaman inventaris sedang tidak tersedia.',
        ],
        'members' => [
            'label' => 'Anggota',
            'route_prefix' => '/members',
            'is_enabled' => true,
            'coming_soon_title' => 'Anggota',
            'coming_soon_message' => 'Halaman data anggota sedang tidak tersedia.',
        ],
        'attendance' => [
            'label' => 'Kehadiran',
            'route_prefix' => '/attendance',
            'is_enabled' => true,
            'coming_soon_title' => 'Kehadiran',
            'coming_soon_message' => 'Halaman pencatatan kehadiran sedang tidak tersedia.',
        ],
        'sku' => [
            'label' => 'SKU / TKU',
            'route_prefix' => '/sku',
            'is_enabled' => true,
            'coming_soon_title' => 'SKU / TKU',
            'coming_soon_message' => 'Halaman pengajuan SKU sedang tidak tersedia.',
        ],
        'reports' => [
            'label' => 'Laporan',
            'route_prefix' => '/reports',
            'is_enabled' => true,
            'coming_soon_title' => 'Laporan',
            'coming_soon_message' => 'Halaman rekapitulasi laporan sedang tidak tersedia.',
        ],
        'events' => [
            'label' => 'Kegiatan',
            'route_prefix' => '/events',
            'is_enabled' => true,
            'coming_soon_title' => 'Kegiatan',
            'coming_soon_message' => 'Halaman kegiatan sedang tidak tersedia.',
        ],
        'profile' => [
            'label' => 'Profil',
            'route_prefix' => '/profile',
            'is_enabled' => true,
            'coming_soon_title' => 'Profil',
            'coming_soon_message' => 'Halaman profil sedang tidak tersedia.',
        ],
    ];

    public function run(): void
    {
        foreach (self::PAGES as $pageKey => $data) {
            DB::table('page_settings')->updateOrInsert(
                ['page_key' => $pageKey],
                [
                    'page_key' => $pageKey,
                    'label' => $data['label'],
                    'route_prefix' => $data['route_prefix'],
                    'is_enabled' => DB::raw('true'),
                    'coming_soon_title' => $data['coming_soon_title'],
                    'coming_soon_message' => $data['coming_soon_message'],
                    'updated_at' => now(),
                ],
            );
        }
    }
}
