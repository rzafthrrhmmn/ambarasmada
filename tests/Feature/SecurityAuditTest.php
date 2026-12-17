<?php

namespace Tests\Feature;

use App\Models\Ambalan;
use App\Models\Member;
use App\Models\SkuSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected ?User $admin = null;

    protected ?User $pembina = null;

    protected ?User $pengurus = null;

    protected ?User $anggota = null;

    protected function setUp(): void
    {
        parent::setUp();
        Ambalan::create(['kode' => 'TEST', 'nama' => 'Test Ambalan']);
    }

    protected function createUser(string $role): User
    {
        $user = User::create([
            'username' => $role.'_user_'.uniqid(),
            'name' => ucfirst($role),
            'email' => strtolower($role).'@test.com',
            'password' => bcrypt('password'),
            'role' => $role,
            'is_active' => true,
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);
        Member::create([
            'user_id' => $user->id,
            'ambalan_id' => 1,
            'nta' => $role.'_nta_'.uniqid(),
            'nama_lengkap' => ucfirst($role).' User',
            'kelas' => 'X',
            'tingkatan' => 'Bantara',
            'angkatan' => '018',
            'nomor_urut' => $user->id,
            'nta_username' => $role.'_user_'.uniqid(),
            'status_aktif' => 'Aktif',
        ]);

        return $user;
    }

    protected function getAdmin(): User
    {
        return $this->admin ??= $this->createUser('Admin');
    }

    protected function getPembina(): User
    {
        return $this->pembina ??= $this->createUser('Pembina');
    }

    protected function getPengurus(): User
    {
        return $this->pengurus ??= $this->createUser('Pengurus');
    }

    protected function getAnggota(): User
    {
        return $this->anggota ??= $this->createUser('Anggota');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $this->actingAs($this->getAdmin())
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_anggota_can_access_dashboard(): void
    {
        $this->actingAs($this->getAnggota())
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_sku_approve_forbidden_for_anggota(): void
    {
        $member = $this->getAnggota()->member;
        $submission = SkuSubmission::create([
            'member_id' => $member->id,
            'sku_point_key' => 'Bantara.1',
            'bukti_kegiatan' => 'test.pdf',
            'status' => 'Pending',
            'catatan' => 'Test submission',
        ]);

        $this->actingAs($this->getAnggota())
            ->post("/sku/{$submission->id}/approve")
            ->assertForbidden();
    }

    public function test_login_page_accessible_without_auth(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_dashboard_requires_auth(): void
    {
        $this->get('/dashboard')->assertRedirect('login');
    }

    public function test_no_duplicate_route_names(): void
    {
        $routes = app('router')->getRoutes();
        $names = [];
        foreach ($routes as $route) {
            $name = $route->getName();
            if ($name) {
                if (isset($names[$name])) {
                    $this->fail("Duplicate route name: {$name}");
                }
                $names[$name] = true;
            }
        }
        $this->assertTrue(true, 'No duplicate route names found');
    }

    public function test_pwa_device_registration_requires_auth(): void
    {
        $this->post('/pwa/devices')->assertRedirect('login');
    }
}
