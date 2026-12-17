<?php

namespace App\Services;

use App\Models\PageSetting;
use Illuminate\Http\Request;

/**
 * Ketersediaan halaman ("Coming Soon") yang dikontrol Admin.
 *
 * Mengelola status Aktif / Dinonaktifkan dari tabel page_settings dan
 * menegakkan batasan akses: non-admin dilarang melakukan mutasi atau
 * mengambil data pada halaman yang dinonaktifkan, sementara Admin tetap
 * berpenakses penuh.
 */
class PageAvailabilityService
{
    /**
     * Ambil semua pengaturan halaman sebagai kunci => atribut.
     */
    public function all(): array
    {
        return PageSetting::all()->keyBy('page_key')->map(fn ($setting) => [
            'label' => $setting->label,
            'route_prefix' => $setting->route_prefix,
            'is_enabled' => (bool) $setting->is_enabled,
            'coming_soon_title' => $setting->coming_soon_title,
            'coming_soon_message' => $setting->coming_soon_message,
        ])->toArray();
    }

    /**
     * Apakah halaman dengan page_key aktif.
     *
     * Halaman yang belum memiliki catatan PageSetting dianggap aktif
     * (default true), sehingga fitur Coming Soon hanya memblokir halaman
     * yang secara eksplisit dinonaktifkan oleh Admin.
     */
    public function isEnabled(string $pageKey): bool
    {
        $setting = PageSetting::where('page_key', $pageKey)->first();

        return $setting ? (bool) $setting->is_enabled : true;
    }

    /**
     * Ambil konfigurasi coming soon untuk page_key, null bila aktif atau tidak ditemukan.
     */
    public function comingSoonConfig(?string $pageKey): ?array
    {
        if (blank($pageKey)) {
            return null;
        }

        $setting = PageSetting::where('page_key', $pageKey)->first();

        if (! $setting || (bool) $setting->is_enabled) {
            return null;
        }

        return [
            'title' => $setting->coming_soon_title ?? 'Coming Soon',
            'message' => $setting->coming_soon_message ?? 'Halaman ini sedang tidak tersedia untuk pengguna umum.',
        ];
    }

    /**
     * Terapkan penegasan ketersediaan halaman pada request yang masuk.
     *
     * Admin berkewajiban dan berhak mengakses halaman dinonaktifkan. Non-admin
     * mendapat respons 403 (coming soon) saat mencoba memutar data atau
     * memutasi halaman yang dinonaktifkan.
     */
    public function enforce(Request $request, string $pageKey): void
    {
        $user = $request->user();

        if (! $user || $user->role !== 'Admin') {
            if (! $this->isEnabled($pageKey)) {
                abort(403, 'Halaman ini sedang tersedia secara terbatas (Coming Soon).');
            }
        }
    }

    /**
     * Perbarui status dan pesan coming soon untuk sebuah halaman (hanya Admin).
     */
    public function update(string $pageKey, array $data): PageSetting
    {
        $setting = PageSetting::where('page_key', $pageKey)->first()
            ?? PageSetting::create(['page_key' => $pageKey, 'label' => ucfirst($pageKey)]);

        $setting->update(array_intersect_key($data, array_flip([
            'is_enabled',
            'coming_soon_title',
            'coming_soon_message',
            'label',
        ])));

        return $setting->fresh();
    }
}
