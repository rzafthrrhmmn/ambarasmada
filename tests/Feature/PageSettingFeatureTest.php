<?php

namespace Tests\Feature;

use App\Models\PageSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSettingFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        \App\Models\Ambalan::create(['kode' => 'TEST', 'nama' => 'Test Ambalan']);
    }

    protected function createUser(string $role): User
    {
        return User::create([
            'username' => $role.'_ps_'.uniqid(),
            'name' => ucfirst($role).' User',
            'email' => strtolower($role).'_ps_'.uniqid().'@test.com',
            'password' => bcrypt('password'),
            'role' => $role,
            'is_active' => true,
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);
    }

    protected function getAdmin(): User
    {
        return $this->createUser('Admin');
    }

    protected function getAnggota(): User
    {
        return $this->createUser('Anggota');
    }

    protected function disablePage(string $pageKey): void
    {
        PageSetting::updateOrCreate(
            ['page_key' => $pageKey],
            [
                'label' => ucfirst($pageKey),
                'is_enabled' => false,
                'coming_soon_title' => 'Halaman Tutup Sementara',
                'coming_soon_message' => 'Halaman ini sedang dalam perbaikan.',
            ],
        );
    }

    public function test_halaman_aktif_tampil_normal_bagi_pengguna_berhak(): void
    {
        PageSetting::updateOrCreate(
            ['page_key' => 'inventory'],
            ['label' => 'Inventaris', 'is_enabled' => true],
        );

        $this->actingAs($this->getAdmin())
            ->get('/inventory')
            ->assertOk();
    }

    public function test_halaman_dinonaktifkan_menampilkan_coming_soon_dan_tolak_mutasi_bagi_non_admin(): void
    {
        $this->disablePage('inventory');

        $anggota = $this->getAnggota();

        // Mengambil data halaman dinonaktifkan ditolak (403 / coming soon).
        $this->actingAs($anggota)
            ->get('/inventory')
            ->assertForbidden();

        // Aksi mutasi pada halaman dinonaktifkan ditolak (403).
        $this->actingAs($anggota)
            ->post('/inventory', ['nama_barang' => 'Test', 'jenis' => 'Aset', 'jumlah' => 1])
            ->assertForbidden();
    }

    public function test_halaman_dinonaktifkan_tetap_diakses_oleh_admin(): void
    {
        $this->disablePage('inventory');

        $this->actingAs($this->getAdmin())
            ->get('/inventory')
            ->assertOk();
    }

    public function test_non_admin_tidak_boleh_mengubah_status_halaman(): void
    {
        $pageSetting = PageSetting::create([
            'page_key' => 'inventory',
            'label' => 'Inventaris',
            'is_enabled' => true,
        ]);

        $this->actingAs($this->getAnggota())
            ->patch("/page-settings/{$pageSetting->id}", [
                'is_enabled' => false,
            ])
            ->assertForbidden();
    }
}
