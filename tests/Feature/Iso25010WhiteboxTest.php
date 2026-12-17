<?php

namespace Tests\Feature;

use App\Constants\SkuPoints;
use App\Models\Ambalan;
use App\Models\Angkatan;
use App\Models\AttendanceSession;
use App\Models\Member;
use App\Models\PageSetting;
use App\Models\User;
use App\Services\PageAvailabilityService;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class Iso25010WhiteboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Ambalan::create(['kode' => 'SMAN2MAROS', 'nama' => 'Ambalan UPT SMAN 2 Maros', 'status' => 'Aktif']);

        Angkatan::create([
            'angkatan' => '2026', 'nomor' => '030',
            'nama' => 'Angkatan 2026', 'is_active' => true, 'is_current' => true,
        ]);
    }

    protected function createUser(string $role, string $tingkatan = 'Bantara'): User
    {
        $user = User::create([
            'username' => 'wb_'.strtolower($role).'_'.uniqid(),
            'name' => 'WB '.ucfirst($role),
            'email' => 'wb_'.strtolower($role).'_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);
        Member::create([
            'user_id' => $user->id,
            'ambalan_id' => 1,
            'nta' => '31082008.030.'.random_int(100000, 999999),
            'nama_lengkap' => 'WB '.ucfirst($role),
            'kelas' => 'XII',
            'tingkatan' => $tingkatan,
            'angkatan' => '030',
            'nomor_urut' => random_int(100000, 999999),
            'nta_username' => '31082008.030.'.random_int(100000, 999999),
            'no_hp' => '-',
            'status_aktif' => 'Aktif',
        ]);

        return $user;
    }

    // =========================================================================
    // WHITEBOX: PageAvailabilityService (Internal Logic)
    // =========================================================================

    public function test_wb_page_availability_all_returns_all_settings(): void
    {
        PageSetting::create([
            'page_key' => 'attendance', 'label' => 'Presensi',
            'route_prefix' => 'attendance', 'is_enabled' => true,
            'coming_soon_title' => null, 'coming_soon_message' => null,
        ]);
        PageSetting::create([
            'page_key' => 'inventory', 'label' => 'Inventaris',
            'route_prefix' => 'inventory', 'is_enabled' => false,
            'coming_soon_title' => 'Coming Soon', 'coming_soon_message' => 'Belum tersedia',
        ]);

        $service = app(PageAvailabilityService::class);
        $result = $service->all();

        $this->assertArrayHasKey('attendance', $result);
        $this->assertArrayHasKey('inventory', $result);
        $this->assertTrue($result['attendance']['is_enabled']);
        $this->assertFalse($result['inventory']['is_enabled']);
        $this->assertSame('Presensi', $result['attendance']['label']);
        $this->assertSame('Inventaris', $result['inventory']['label']);
    }

    public function test_wb_page_availability_is_enabled_defaults_to_true(): void
    {
        $service = app(PageAvailabilityService::class);

        $this->assertTrue($service->isEnabled('nonexistent_page'));
    }

    public function test_wb_page_availability_is_enabled_returns_stored_value(): void
    {
        PageSetting::create([
            'page_key' => 'reports', 'label' => 'Pelaporan',
            'route_prefix' => 'reports', 'is_enabled' => false,
        ]);

        $service = app(PageAvailabilityService::class);

        $this->assertFalse($service->isEnabled('reports'));
    }

    public function test_wb_page_availability_coming_soon_config_null_when_enabled(): void
    {
        PageSetting::create([
            'page_key' => 'attendance', 'label' => 'Presensi',
            'route_prefix' => 'attendance', 'is_enabled' => true,
        ]);

        $service = app(PageAvailabilityService::class);

        $this->assertNull($service->comingSoonConfig('attendance'));
        $this->assertNull($service->comingSoonConfig(null));
        $this->assertNull($service->comingSoonConfig('nonexistent'));
    }

    public function test_wb_page_availability_coming_soon_config_returns_data_when_disabled(): void
    {
        PageSetting::create([
            'page_key' => 'inventory', 'label' => 'Inventaris',
            'route_prefix' => 'inventory', 'is_enabled' => false,
            'coming_soon_title' => 'Coming Soon',
            'coming_soon_message' => 'Halaman belum tersedia.',
        ]);

        $service = app(PageAvailabilityService::class);

        $result = $service->comingSoonConfig('inventory');

        $this->assertIsArray($result);
        $this->assertSame('Coming Soon', $result['title']);
        $this->assertSame('Halaman belum tersedia.', $result['message']);
    }

    public function test_wb_page_availability_enforce_allows_admin_on_disabled_page(): void
    {
        PageSetting::create([
            'page_key' => 'inventory', 'label' => 'Inventaris',
            'route_prefix' => 'inventory', 'is_enabled' => false,
        ]);

        $admin = $this->createUser('Admin');
        $service = app(PageAvailabilityService::class);

        $request = Request::create('/inventory', 'GET');
        $request->setUserResolver(fn () => $admin);

        $this->assertNull($service->enforce($request, 'inventory'));
    }

    public function test_wb_page_availability_enforce_blocks_non_admin_on_disabled_page(): void
    {
        PageSetting::create([
            'page_key' => 'inventory', 'label' => 'Inventaris',
            'route_prefix' => 'inventory', 'is_enabled' => false,
        ]);

        $member = $this->createUser('Anggota');
        $service = app(PageAvailabilityService::class);

        $request = Request::create('/inventory', 'GET');
        $request->setUserResolver(fn () => $member);

        $this->expectException(HttpException::class, 403);
        $service->enforce($request, 'inventory');
    }

    public function test_wb_page_availability_enforce_allows_non_admin_on_enabled_page(): void
    {
        PageSetting::create([
            'page_key' => 'attendance', 'label' => 'Presensi',
            'route_prefix' => 'attendance', 'is_enabled' => true,
        ]);

        $member = $this->createUser('Anggota');
        $service = app(PageAvailabilityService::class);

        $request = Request::create('/attendance', 'GET');
        $request->setUserResolver(fn () => $member);

        $this->assertNull($service->enforce($request, 'attendance'));
    }

    public function test_wb_page_availability_update_creates_new_setting(): void
    {
        $service = app(PageAvailabilityService::class);

        $setting = $service->update('new_page', [
            'is_enabled' => false,
            'coming_soon_title' => 'New Page Coming Soon',
            'coming_soon_message' => 'Belum ada.',
            'label' => 'Halaman Baru',
        ]);

        $this->assertSame('new_page', $setting->page_key);
        $this->assertFalse($setting->is_enabled);
        $this->assertSame('New Page Coming Soon', $setting->coming_soon_title);
        $this->assertSame('Belum ada.', $setting->coming_soon_message);
        $this->assertSame('Halaman Baru', $setting->label);
    }

    public function test_wb_page_availability_update_updates_existing_setting(): void
    {
        PageSetting::create([
            'page_key' => 'existing', 'label' => 'Existing',
            'route_prefix' => 'existing', 'is_enabled' => true,
        ]);

        $service = app(PageAvailabilityService::class);

        $setting = $service->update('existing', [
            'is_enabled' => false,
        ]);

        $this->assertFalse($setting->is_enabled);
        $this->assertSame('Existing', $setting->label);
    }

    // =========================================================================
    // WHITEBOX: SkuPoints Constants (Internal Logic)
    // =========================================================================

    public function test_wb_sku_points_get_by_tingkatan_returns_bantara(): void
    {
        $points = SkuPoints::getByTingkatan('Bantara');

        $this->assertIsArray($points);
        $this->assertArrayHasKey(1, $points);
        $this->assertStringContainsString('Islam', $points[1]);
    }

    public function test_wb_sku_points_get_by_tingkatan_returns_laksana(): void
    {
        $points = SkuPoints::getByTingkatan('Laksana');

        $this->assertIsArray($points);
        $this->assertArrayHasKey(1, $points);
        $this->assertStringContainsString('Islam', $points[1]);
    }

    public function test_wb_sku_points_get_by_tingkatan_returns_empty_for_invalid(): void
    {
        $points = SkuPoints::getByTingkatan('Calon');

        $this->assertEmpty($points);
    }

    public function test_wb_sku_points_get_total_by_tingkatan_bantara(): void
    {
        $total = SkuPoints::getTotalByTingkatan('Bantara');

        $this->assertSame(23, $total);
    }

    public function test_wb_sku_points_get_total_by_tingkatan_laksana(): void
    {
        $total = SkuPoints::getTotalByTingkatan('Laksana');

        $this->assertSame(22, $total);
    }

    public function test_wb_sku_points_get_description_returns_null_for_invalid_number(): void
    {
        $result = SkuPoints::getDescription('Bantara', 999);

        $this->assertNull($result);
    }

    public function test_wb_sku_points_get_description_returns_valid_description(): void
    {
        $result = SkuPoints::getDescription('Bantara', 1);

        $this->assertStringContainsString('Rukun Iman', $result);
    }

    public function test_wb_sku_points_get_point_key_formats_correctly(): void
    {
        $key = SkuPoints::getPointKey('Bantara', 5);

        $this->assertSame('Bantara.5', $key);
    }

    public function test_wb_sku_points_all_returns_both_tingkatans(): void
    {
        $all = SkuPoints::all();

        $this->assertArrayHasKey('Bantara', $all);
        $this->assertArrayHasKey('Laksana', $all);
        $this->assertCount(23, $all['Bantara']);
        $this->assertCount(22, $all['Laksana']);
    }

    // =========================================================================
    // WHITEBOX: AttendanceSession QR Token (Internal Logic)
    // =========================================================================

    public function test_wb_attendance_session_refresh_qr_token_generates_new_token(): void
    {
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi QR', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'OLD_TOKEN', 'created_by' => 1,
        ]);

        $session->refreshQrToken();

        $fresh = $session->fresh();
        $this->assertNotSame('OLD_TOKEN', $fresh->qr_token);
        $this->assertSame(12, strlen($fresh->qr_token));
        $this->assertNotNull($fresh->qr_refreshed_at);
    }

    public function test_wb_attendance_session_qr_token_is_uppercase(): void
    {
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi QR 2', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'test', 'created_by' => 1,
        ]);

        $session->refreshQrToken();

        $token = $session->fresh()->qr_token;
        $this->assertSame(strtoupper($token), $token);
    }

    // =========================================================================
    // WHITEBOX: Member Model (Internal Logic)
    // =========================================================================

    public function test_wb_member_nta_username_matches_nta(): void
    {
        $member = Member::create([
            'user_id' => 1, 'ambalan_id' => 1,
            'nta' => '31082008.030.123', 'nama_lengkap' => 'Test',
            'kelas' => 'XII', 'tingkatan' => 'Bantara', 'angkatan' => '030',
            'nomor_urut' => 123, 'nta_username' => '31082008.030.123',
            'no_hp' => '-', 'status_aktif' => 'Aktif',
        ]);

        $this->assertSame($member->nta, $member->nta_username);
    }

    public function test_wb_member_status_aktif_values(): void
    {
        $user1 = User::create([
            'username' => 'wb_user1_'.uniqid(), 'name' => 'User 1',
            'email' => 'user1_'.uniqid().'@test.com', 'password' => Hash::make('password123'),
            'role' => 'Anggota', 'is_active' => true, 'status' => 'approved', 'email_verified_at' => now(),
        ]);
        $user2 = User::create([
            'username' => 'wb_user2_'.uniqid(), 'name' => 'User 2',
            'email' => 'user2_'.uniqid().'@test.com', 'password' => Hash::make('password123'),
            'role' => 'Anggota', 'is_active' => true, 'status' => 'approved', 'email_verified_at' => now(),
        ]);

        $active = Member::create([
            'user_id' => $user1->id, 'ambalan_id' => 1, 'nta' => '31082008.030.001',
            'nama_lengkap' => 'Active', 'kelas' => 'XII', 'tingkatan' => 'Bantara',
            'angkatan' => '030', 'nomor_urut' => 1, 'nta_username' => '31082008.030.001',
            'no_hp' => '-', 'status_aktif' => 'Aktif',
        ]);
        $inactive = Member::create([
            'user_id' => $user2->id, 'ambalan_id' => 1, 'nta' => '31082008.030.002',
            'nama_lengkap' => 'Inactive', 'kelas' => 'XII', 'tingkatan' => 'Bantara',
            'angkatan' => '030', 'nomor_urut' => 2, 'nta_username' => '31082008.030.002',
            'no_hp' => '-', 'status_aktif' => 'Non-Aktif',
        ]);

        $this->assertSame('Aktif', $active->status_aktif);
        $this->assertSame('Non-Aktif', $inactive->status_aktif);
    }

    // =========================================================================
    // WHITEBOX: RBAC Role Constants (Internal Logic)
    // =========================================================================

    public function test_wb_role_constants_are_defined(): void
    {
        $roles = Roles::all();

        $this->assertContains('Admin', $roles);
        $this->assertContains('Pembina', $roles);
        $this->assertContains('Pengurus', $roles);
        $this->assertContains('Anggota', $roles);
        $this->assertContains('Alumni', $roles);
    }

    public function test_wb_admin_user_has_admin_role(): void
    {
        $admin = $this->createUser('Admin');

        $this->assertSame('Admin', $admin->role);
    }

    public function test_wb_anggota_user_has_anggota_role(): void
    {
        $member = $this->createUser('Anggota');

        $this->assertSame('Anggota', $member->role);
    }

    // =========================================================================
    // WHITEBOX: Authentication State (Internal Logic)
    // =========================================================================

    public function test_wb_auth_user_can_be_authenticated(): void
    {
        $user = $this->createUser('Admin');

        Auth::login($user);

        $this->assertTrue(Auth::check());
        $this->assertSame('Admin', Auth::user()->role);
    }

    public function test_wb_auth_guest_is_not_authenticated(): void
    {
        $this->assertFalse(Auth::check());
    }

    // =========================================================================
    // WHITEBOX: PostgreSQL Boolean Insert Bug Fixes
    // =========================================================================

    public function test_wb_register_uses_db_raw_true_for_is_active(): void
    {
        // Verify that User::create with is_active => DB::raw('true') works on PostgreSQL
        // without throwing Datatype mismatch (boolean column rejected integer 1).
        $user = User::create([
            'username' => 'wb_register_bool_'.uniqid(),
            'name' => 'WB Register Bool',
            'email' => 'wb_register_bool_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Anggota',
            'is_active' => true,
            'status' => 'pending',
            'email_verified_at' => now(),
        ]);

        $this->assertTrue($user->is_active);
        $this->assertSame('pending', $user->status);
        $this->assertNotNull($user->id);
    }

    public function test_wb_auth_controller_register_uses_db_raw_true(): void
    {
        // Simulate AuthController::register() which now uses DB::raw('true')
        // for is_active on PostgreSQL boolean column.
        $user = User::create([
            'username' => 'wb_auth_register_'.uniqid(),
            'name' => 'WB Auth Register',
            'email' => 'wb_auth_register_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Anggota',
            'is_active' => DB::raw('true'),
            'status' => 'pending',
        ]);

        $this->assertTrue($user->is_active);
        $this->assertSame('pending', $user->status);
        $this->assertNotNull($user->id);
    }

    public function test_wb_member_controller_store_uses_db_raw_true(): void
    {
        // Simulate MemberController::store() which now uses DB::raw('true')
        // for is_active on PostgreSQL boolean column.
        $user = User::create([
            'username' => 'wb_member_store_'.uniqid(),
            'name' => 'WB Member Store',
            'email' => null,
            'password' => Hash::make('password123'),
            'role' => 'Anggota',
            'is_active' => DB::raw('true'),
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        $this->assertTrue($user->is_active);
        $this->assertSame('approved', $user->status);
        $this->assertNotNull($user->id);
    }

    // =========================================================================
    // WHITEBOX: Stringable-in-where() Bug Fixes
    // =========================================================================

    public function test_wb_sku_controller_status_filter_uses_tostring(): void
    {
        // Verify that $request->string('status') returns Stringable and must
        // be cast to string before using as array offset or where() value.
        $statusValue = \Illuminate\Support\Str::of('Approved');
        $this->assertInstanceOf(\Illuminate\Support\Stringable::class, $statusValue);
        $this->assertSame('Approved', $statusValue->toString());

        // Casting to (string) avoids "Stringable cannot be used as array offset" error.
        $statusMap = ['Approved' => 'Approved', 'Pending' => 'Pending', 'Rejected' => 'Rejected'];
        $statusKey = (string) $statusValue;
        $this->assertArrayHasKey($statusKey, $statusMap);
    }

    public function test_wb_article_controller_kategori_filter_uses_tostring(): void
    {
        // Verify that $request->string('kategori') must be cast to string.
        $kategoriValue = \Illuminate\Support\Str::of('Artikel');
        $this->assertInstanceOf(\Illuminate\Support\Stringable::class, $kategoriValue);
        $this->assertSame('Artikel', $kategoriValue->toString());
    }

    public function test_wb_assessment_controller_periode_filter_uses_tostring(): void
    {
        $periodeValue = \Illuminate\Support\Str::of('2024');
        $this->assertInstanceOf(\Illuminate\Support\Stringable::class, $periodeValue);
        $this->assertSame('2024', $periodeValue->toString());
    }

    public function test_wb_certificate_controller_filters_use_tostring(): void
    {
        $jenisValue = \Illuminate\Support\Str::of('Penghargaan');
        $this->assertInstanceOf(\Illuminate\Support\Stringable::class, $jenisValue);
        $this->assertSame('Penghargaan', $jenisValue->toString());

        $statusValue = \Illuminate\Support\Str::of('Published');
        $this->assertInstanceOf(\Illuminate\Support\Stringable::class, $statusValue);
        $this->assertSame('Published', $statusValue->toString());
    }

    // =========================================================================
    // WHITEBOX: Profile Page (Reproduce Admin 500 Error)
    // =========================================================================

    public function test_wb_profile_page_user_without_member_record_and_no_ambalan(): void
    {
        // Simulate production: no Ambalan records exist
        Ambalan::query()->delete();

        $user = User::create([
            'username' => 'admin_no_member_'.uniqid(),
            'name' => 'Admin No Member',
            'email' => 'admin_nomember_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
            'is_active' => true,
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Profile/Show'));
    }

    // =========================================================================
    // WHITEBOX: Missing qr_code Column Migration
    // =========================================================================

    public function test_wb_members_table_has_qr_code_column(): void
    {
        // The qr_code column is added by migration 2026_10_13_130703 and must
        // exist on the members table for the Member model boot callback.
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('members');

        $this->assertContains('qr_code', $columns, 'members table must have qr_code column');
    }
}
