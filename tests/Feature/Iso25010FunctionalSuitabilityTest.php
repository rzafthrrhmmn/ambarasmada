<?php

namespace Tests\Feature;

use App\Constants\SkuPoints;
use App\Models\Ambalan;
use App\Models\Angkatan;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Finance;
use App\Models\Member;
use App\Models\PageSetting;
use App\Models\SkuSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

/**
 * ISO/IEC 25010:2023 — Functional Suitability (Black Box Testing)
 *
 * Uji kelengkapan fungsi (Functional Completeness) pada 4 modul inti penelitian:
 *  1. Manajemen Keanggotaan
 *  2. Presensi QR Code
 *  3. Verifikasi SKU/SKK
 *  4. Pelaporan (Laporan)
 *
 * Selain itu mencakup:
 *  5. Functional Correctness (ketepatan perhitungan rekapitulasi)
 *  6. Functional Appropriateness (kesesuaian alur kerja RBAC)
 *
 * Skala Guttman (0-1): setiap metode = 1 item, lulus jika assert tidak gagal.
 */
class Iso25010FunctionalSuitabilityTest extends TestCase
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
        $unique = uniqid('', true);
        $nomor = random_int(100000, 999999);
        $user = User::create([
            'username' => strtolower($role).'_iso_'.$unique,
            'name' => ucfirst($role).' ISO',
            'email' => strtolower($role)."_iso_{$unique}@test.com",
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);
        Member::create([
            'user_id' => $user->id,
            'ambalan_id' => 1,
            'nta' => '31082008.030.'.$nomor,
            'nama_lengkap' => ucfirst($role).' ISO',
            'kelas' => 'XII',
            'tingkatan' => $tingkatan,
            'angkatan' => '030',
            'nomor_urut' => $nomor,
            'nta_username' => '31082008.030.'.$nomor,
            'no_hp' => '-',
            'status_aktif' => 'Aktif',
        ]);

        return $user;
    }

    protected function makeMember(array $overrides = []): Member
    {
        $unique = uniqid('', true);
        $nomor = random_int(100000, 999999);
        $user = User::create([
            'username' => 'mem_iso_'.$unique,
            'name' => 'Member ISO',
            'email' => 'mem_iso_'.$unique.'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Anggota',
            'is_active' => true,
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        return Member::create(array_merge([
            'user_id' => $user->id,
            'ambalan_id' => 1,
            'nta' => '31082008.030.'.$nomor,
            'nama_lengkap' => 'Member ISO',
            'kelas' => 'XII',
            'tingkatan' => 'Bantara',
            'angkatan' => '030',
            'nomor_urut' => $nomor,
            'nta_username' => '31082008.030.'.$nomor,
            'no_hp' => '-',
            'status_aktif' => 'Aktif',
        ], $overrides));
    }

    // =========================================================================
    // MODUL 1: MANAJEMEN KEANGGOTAAN (Functional Completeness)
    // =========================================================================

    public function test_modul1_admin_can_view_member_list(): void
    {
        $admin = $this->createUser('Admin');
        $this->makeMember();
        $this->makeMember();
        $this->makeMember();

        $this->actingAs($admin)
            ->get('/members')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Members/Index')
                ->has('members.data'));
    }

    public function test_modul1_admin_can_search_members(): void
    {
        $admin = $this->createUser('Admin');
        $this->makeMember(['nama_lengkap' => 'Budi Santoso']);
        $this->makeMember(['nama_lengkap' => 'Siti Rahayu']);

        $response = $this->actingAs($admin)->get('/members?search=Budi');
        $response->assertOk();
        $response->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Members/Index')
            ->has('members.data', 1));
    }

    public function test_modul1_admin_can_filter_by_status(): void
    {
        $admin = $this->createUser('Admin');
        $this->makeMember(['nama_lengkap' => 'Aktif Satu', 'status_aktif' => 'Aktif']);
        $this->makeMember(['nama_lengkap' => 'Nonaktif Satu', 'status_aktif' => 'Non-Aktif']);

        $response = $this->actingAs($admin)->get('/members?status=Aktif');
        $response->assertOk();
        $response->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Members/Index')
            ->where('members.data', fn ($items) => collect($items)->every(fn ($m) => $m['status_aktif'] === 'Aktif')));
    }

    public function test_modul1_admin_can_create_member(): void
    {
        $admin = $this->createUser('Admin');

        $this->actingAs($admin)->post('/members', [
            'ambalan_id' => 1,
            'angkatan' => '030',
            'nama_lengkap' => 'Anggota Baru',
            'kelas' => 'XII',
            'tingkatan' => 'Calon',
            'status_aktif' => 'Aktif',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', ['nama_lengkap' => 'Anggota Baru', 'angkatan' => '030']);
    }

    public function test_modul1_admin_can_update_member(): void
    {
        $admin = $this->createUser('Admin');
        $member = $this->makeMember(['nama_lengkap' => 'Nama Lama']);

        $this->actingAs($admin)->patch("/members/{$member->id}", [
            'angkatan' => '030',
            'nama_lengkap' => 'Nama Baru',
            'kelas' => 'XII',
            'tingkatan' => 'Laksana',
            'status_aktif' => 'Aktif',
            'no_hp' => '08123456789',
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', ['id' => $member->id, 'nama_lengkap' => 'Nama Baru', 'tingkatan' => 'Laksana']);
    }

    public function test_modul1_admin_can_delete_member(): void
    {
        $admin = $this->createUser('Admin');
        $member = $this->makeMember(['nama_lengkap' => 'Akan Dihapus']);

        $this->actingAs($admin)->delete("/members/{$member->id}")->assertRedirect();

        $this->assertSoftDeleted('members', ['id' => $member->id]);
    }

    public function test_modul1_admin_can_view_angkatan_list(): void
    {
        $admin = $this->createUser('Admin');
        Angkatan::create(['angkatan' => '2025', 'nomor' => '029', 'nama' => 'Angkatan 2025', 'is_active' => true, 'is_current' => false]);

        $this->actingAs($admin)->get('/angkatan')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Members/AngkatanIndex')
                ->has('angkatan.data'));
    }

    public function test_modul1_anggota_cannot_access_member_management(): void
    {
        $anggota = $this->createUser('Anggota');

        $this->actingAs($anggota)->get('/members')->assertForbidden();
        $this->actingAs($anggota)->post('/members', [])->assertForbidden();
    }

    public function test_modul1_anggota_cannot_access_angkatan_management(): void
    {
        $anggota = $this->createUser('Anggota');

        $this->actingAs($anggota)->get('/angkatan')->assertForbidden();
        $this->actingAs($anggota)->post('/angkatan', [])->assertForbidden();
    }

    // =========================================================================
    // MODUL 2: PRESENSI QR CODE (Functional Completeness)
    // =========================================================================

    public function test_modul2_admin_can_view_attendance_sessions(): void
    {
        $admin = $this->createUser('Admin');
        for ($i = 1; $i <= 3; $i++) {
            AttendanceSession::create([
                'ambalan_id' => 1, 'nama' => "Sesi Test {$i}",
                'tanggal' => now()->toDateString(), 'lokasi' => 'Lapangan',
                'qr_token' => 'TEST'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'created_by' => $admin->id,
            ]);
        }

        $this->actingAs($admin)->get('/attendance')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Attendance/Index')
                ->has('sessions.data'));
    }

    public function test_modul2_admin_can_create_attendance_session(): void
    {
        $admin = $this->createUser('Admin');

        $this->actingAs($admin)->post('/attendance', [
            'nama' => 'Latihan Rutin Minggu Ini',
            'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan SMAN 2 Maros',
            'latitude' => -5.1384,
            'longitude' => 119.4089,
            'radius' => 150,
        ])->assertRedirect(route('attendance.index'));

        $this->assertDatabaseHas('attendance_sessions', ['nama' => 'Latihan Rutin Minggu Ini']);
    }

    public function test_modul2_admin_can_update_attendance_session(): void
    {
        $admin = $this->createUser('Admin');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Latihan Lama',
            'tanggal' => now()->toDateString(), 'lokasi' => 'Lapangan',
            'qr_token' => 'TEST123', 'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->patch("/attendance/{$session->id}", [
            'nama' => 'Latihan Baru',
            'tanggal' => now()->toDateString(),
            'lokasi' => 'Aula',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('attendance_sessions', ['id' => $session->id, 'nama' => 'Latihan Baru']);
    }

    public function test_modul2_admin_can_delete_empty_attendance_session(): void
    {
        $admin = $this->createUser('Admin');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi Kosong',
            'tanggal' => now()->toDateString(), 'lokasi' => 'Lapangan',
            'qr_token' => 'TEST456', 'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->delete("/attendance/{$session->id}")->assertRedirect();

        $this->assertSoftDeleted('attendance_sessions', ['id' => $session->id]);
    }

    public function test_modul2_admin_cannot_delete_session_with_attendance(): void
    {
        $admin = $this->createUser('Admin');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi Berisi',
            'tanggal' => now()->toDateString(), 'lokasi' => 'Lapangan',
            'qr_token' => 'TEST789', 'created_by' => $admin->id,
        ]);
        Attendance::create([
            'attendance_session_id' => $session->id, 'member_id' => $admin->member->id,
            'keterangan' => 'Hadir', 'checked_at' => now(),
        ]);

        $this->actingAs($admin)->delete("/attendance/{$session->id}")->assertSessionHasErrors('session');

        $this->assertNotNull($session->fresh());
    }

    public function test_modul2_admin_can_bulk_delete_sessions(): void
    {
        $admin = $this->createUser('Admin');
        $empty1 = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Kosong 1', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'BK001', 'created_by' => $admin->id,
        ]);
        $empty2 = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Kosong 2', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'BK002', 'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->post('/attendance/bulk-destroy', ['ids' => [$empty1->id, $empty2->id]])
            ->assertRedirect(route('attendance.index'));

        $this->assertSoftDeleted('attendance_sessions', ['id' => $empty1->id]);
        $this->assertSoftDeleted('attendance_sessions', ['id' => $empty2->id]);
    }

    public function test_modul2_admin_can_add_manual_attendance(): void
    {
        $admin = $this->createUser('Admin');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi Manual', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'MANUAL01', 'created_by' => $admin->id,
        ]);
        $member = $this->makeMember();

        $this->actingAs($admin)->post("/attendance/{$session->id}/records", [
            'member_id' => $member->id,
            'keterangan' => 'Hadir',
            'catatan' => 'Datang tepat waktu',
        ])->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'attendance_session_id' => $session->id, 'member_id' => $member->id,
            'keterangan' => 'Hadir',
        ]);
    }

    public function test_modul2_admin_can_bulk_update_attendance(): void
    {
        $admin = $this->createUser('Admin');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi Bulk', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'BULK01', 'created_by' => $admin->id,
        ]);
        $m1 = $this->makeMember();
        $m2 = $this->makeMember();

        $a1 = Attendance::create(['attendance_session_id' => $session->id, 'member_id' => $m1->id, 'keterangan' => 'Hadir', 'checked_at' => now()]);
        $a2 = Attendance::create(['attendance_session_id' => $session->id, 'member_id' => $m2->id, 'keterangan' => 'Hadir', 'checked_at' => now()]);

        $this->actingAs($admin)->post('/attendance-records/bulk', [
            'ids' => [$a1->id, $a2->id],
            'action' => 'update',
            'attendance_session_id' => $session->id,
            'keterangan' => 'Alpa',
        ])->assertRedirect();

        $this->assertSame('Alpa', $a1->fresh()->keterangan);
        $this->assertSame('Alpa', $a2->fresh()->keterangan);
    }

    public function test_modul2_member_can_view_own_attendance(): void
    {
        $member = $this->createUser('Anggota');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi Anggota', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'ANG001', 'created_by' => 1,
            'latitude' => -5.1384, 'longitude' => 119.4089, 'radius' => 150,
        ]);
        Attendance::create([
            'attendance_session_id' => $session->id, 'member_id' => $member->member->id,
            'keterangan' => 'Hadir', 'checked_at' => now(),
        ]);

        $this->actingAs($member)->get('/attendance')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Attendance/MemberIndex')
                ->has('summary')
                ->missing('members')
                ->missing('filters'));
    }

    public function test_modul2_member_visibility_excludes_other_members_data(): void
    {
        $member = $this->createUser('Anggota');
        $other = $this->createUser('Anggota');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi Privacy', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'PRIV01', 'created_by' => 1,
            'latitude' => -5.1384, 'longitude' => 119.4089, 'radius' => 150,
        ]);
        Attendance::create(['attendance_session_id' => $session->id, 'member_id' => $member->member->id, 'keterangan' => 'Hadir', 'checked_at' => now()]);
        Attendance::create(['attendance_session_id' => $session->id, 'member_id' => $other->member->id, 'keterangan' => 'Alpa', 'catatan' => 'Rahasia', 'checked_at' => now()]);

        $payload = $this->actingAs($member)->get('/attendance')->assertOk()->viewData('page')['props'];

        $serialized = json_encode($payload['sessions']);
        $this->assertStringNotContainsString('Rahasia', $serialized);
        $this->assertStringNotContainsString($other->member->nta, $serialized);
        $this->assertStringNotContainsString('latitude', $serialized);
        $this->assertStringNotContainsString('longitude', $serialized);
    }

    public function test_modul2_anggota_cannot_create_session(): void
    {
        $anggota = $this->createUser('Anggota');

        $this->actingAs($anggota)->post('/attendance', [
            'nama' => 'Sesi Ilegal', 'tanggal' => now()->toDateString(),
        ])->assertForbidden();
    }

    public function test_modul2_anggota_cannot_delete_attendance(): void
    {
        $anggota = $this->createUser('Anggota');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'DEL01', 'created_by' => 1,
        ]);
        $attendance = Attendance::create([
            'attendance_session_id' => $session->id, 'member_id' => $anggota->member->id,
            'keterangan' => 'Hadir', 'checked_at' => now(),
        ]);

        $this->actingAs($anggota)->delete("/attendance-records/{$attendance->id}")->assertForbidden();

        $this->assertDatabaseHas('attendances', ['id' => $attendance->id]);
    }

    // =========================================================================
    // MODUL 3: VERIFIKASI SKU/SKK (Functional Completeness)
    // =========================================================================

    public function test_modul3_member_can_submit_sku(): void
    {
        $member = $this->createUser('Anggota', 'Bantara');

        $this->actingAs($member)->post('/sku', [
            'sku_point_key' => 'Bantara.1',
            'description' => 'Membuat tanda panah',
            'bukti_kegiatan' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect(route('sku.index'));

        $this->assertDatabaseHas('sku_submissions', [
            'sku_point_key' => 'Bantara.1', 'status' => 'Pending',
        ]);
    }

    public function test_modul3_admin_can_approve_sku(): void
    {
        $admin = $this->createUser('Admin');
        $member = $this->createUser('Anggota', 'Bantara');
        $submission = SkuSubmission::create([
            'member_id' => $member->member->id,
            'sku_point_key' => 'Bantara.1',
            'bukti_kegiatan' => 'test.pdf',
            'status' => 'Pending',
            'catatan' => 'Test',
        ]);

        $this->actingAs($admin)->post("/sku/{$submission->id}/approve", ['catatan' => 'Baik'])
            ->assertRedirect(route('sku.index'));

        $this->assertDatabaseHas('sku_submissions', ['id' => $submission->id, 'status' => 'Approved']);
    }

    public function test_modul3_admin_can_reject_sku(): void
    {
        $admin = $this->createUser('Admin');
        $member = $this->createUser('Anggota', 'Bantara');
        $submission = SkuSubmission::create([
            'member_id' => $member->member->id,
            'sku_point_key' => 'Bantara.1',
            'bukti_kegiatan' => 'test.pdf',
            'status' => 'Pending',
            'catatan' => 'Test',
        ]);

        $this->actingAs($admin)->post("/sku/{$submission->id}/reject", ['catatan' => 'Bukti tidak cukup'])
            ->assertRedirect(route('sku.index'));

        $this->assertDatabaseHas('sku_submissions', ['id' => $submission->id, 'status' => 'Rejected']);
    }

    public function test_modul3_member_cannot_approve_or_reject_sku(): void
    {
        $member = $this->createUser('Anggota', 'Bantara');
        $submission = SkuSubmission::create([
            'member_id' => $member->member->id,
            'sku_point_key' => 'Bantara.1',
            'bukti_kegiatan' => 'test.pdf',
            'status' => 'Pending',
        ]);

        $this->actingAs($member)->post("/sku/{$submission->id}/approve")->assertForbidden();
        $this->actingAs($member)->post("/sku/{$submission->id}/reject", ['catatan' => 'Test'])->assertForbidden();
    }

    public function test_modul3_sku_index_shows_submissions_and_stats(): void
    {
        $member = $this->createUser('Anggota', 'Bantara');
        SkuSubmission::create([
            'member_id' => $member->member->id, 'sku_point_key' => 'Bantara.1',
            'bukti_kegiatan' => 'test.pdf', 'status' => 'Pending',
        ]);

        $this->actingAs($member)->get('/sku')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Sku/Index')
                ->has('submissions.data')
                ->has('submissionStats'));
    }

    public function test_modul3_member_can_view_tkk_points_for_laksana(): void
    {
        $member = $this->createUser('Anggota', 'Laksana');

        $this->actingAs($member)->get('/sku')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->has('tkkPointsWithStatus'));
    }

    public function test_modul3_member_cannot_submit_sku_wrong_tingkatan(): void
    {
        $member = $this->createUser('Anggota', 'Bantara');

        $response = $this->actingAs($member)->post('/sku', [
            'sku_point_key' => 'Laksana.1',
            'description' => 'Wrong level',
            'bukti_kegiatan' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertStatus(422);
    }

    // =========================================================================
    // MODUL 4: PELAPORAN (Functional Completeness)
    // =========================================================================

    public function test_modul4_admin_can_access_reports_page(): void
    {
        $admin = $this->createUser('Admin');

        $this->actingAs($admin)->get('/reports')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Reports/Index'));
    }

    public function test_modul4_admin_can_download_finance_pdf(): void
    {
        $admin = $this->createUser('Admin');

        $this->actingAs($admin)->get('/reports/finance/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_modul4_admin_can_download_members_csv(): void
    {
        $admin = $this->createUser('Admin');
        $this->makeMember();
        $this->makeMember();
        $this->makeMember();

        $this->actingAs($admin)->get('/reports/members/csv')
            ->assertOk()
            ->assertHeaderContains('Content-Type', 'text/csv');
    }

    public function test_modul4_admin_can_download_attendance_pdf(): void
    {
        $admin = $this->createUser('Admin');
        AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi PDF', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'PDF01', 'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->get('/reports/attendance/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_modul4_admin_can_download_sku_pdf(): void
    {
        $admin = $this->createUser('Admin');
        $this->makeMember();
        $this->makeMember();

        $this->actingAs($admin)->get('/reports/sku/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_modul4_anggota_cannot_access_reports(): void
    {
        $anggota = $this->createUser('Anggota');

        $this->actingAs($anggota)->get('/reports')->assertForbidden();
        $this->actingAs($anggota)->get('/reports/finance/pdf')->assertForbidden();
        $this->actingAs($anggota)->get('/reports/members/csv')->assertForbidden();
    }

    // =========================================================================
    // MODUL 5: FUNCTIONAL CORRECTNESS (Ketepatan Perhitungan Rekapitulasi)
    // =========================================================================

    public function test_correctness_attendance_summary_percentage(): void
    {
        $member = $this->createUser('Anggota');
        $session1 = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi 1', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'CORR01', 'created_by' => 1,
        ]);
        $session2 = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi 2', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'CORR02', 'created_by' => 1,
        ]);

        Attendance::create(['attendance_session_id' => $session1->id, 'member_id' => $member->member->id, 'keterangan' => 'Hadir', 'checked_at' => now()]);
        Attendance::create(['attendance_session_id' => $session2->id, 'member_id' => $member->member->id, 'keterangan' => 'Alpa', 'checked_at' => now()]);

        $payload = $this->actingAs($member)->get('/attendance')->assertOk()->viewData('page')['props'];

        $this->assertSame(2, $payload['summary']['total']);
        $this->assertSame(1, $payload['summary']['hadir']);
        $this->assertSame(1, $payload['summary']['alpa']);
        $this->assertSame(50, $payload['summary']['percentage']);
    }

    public function test_correctness_finance_balance_calculation(): void
    {
        $admin = $this->createUser('Admin');

        Finance::create([
            'ambalan_id' => 1, 'member_id' => $admin->member->id,
            'jenis_transaksi' => 'Masuk', 'nominal' => 100000, 'keterangan' => 'Income',
            'status' => 'Posted', 'tgl_transaksi' => now()->toDateString(), 'created_by' => $admin->id,
            'receipt_no' => 'KAS-001',
        ]);
        Finance::create([
            'ambalan_id' => 1, 'member_id' => $admin->member->id,
            'jenis_transaksi' => 'Keluar', 'nominal' => 30000, 'keterangan' => 'Expense',
            'status' => 'Posted', 'tgl_transaksi' => now()->toDateString(), 'created_by' => $admin->id,
            'receipt_no' => 'KAS-002',
        ]);

        $response = $this->actingAs($admin)->get('/finance');
        $response->assertInertia(fn (AssertableInertia $page) => $page
            ->where('balance', 70000)
            ->where('income', 100000)
            ->where('expense', 30000));
    }

    public function test_correctness_sku_progress_calculation(): void
    {
        $member = $this->createUser('Anggota', 'Bantara');
        SkuSubmission::create([
            'member_id' => $member->member->id, 'sku_point_key' => 'Bantara.1',
            'bukti_kegiatan' => 'test.pdf', 'status' => 'Approved',
        ]);
        SkuSubmission::create([
            'member_id' => $member->member->id, 'sku_point_key' => 'Bantara.2',
            'bukti_kegiatan' => 'test.pdf', 'status' => 'Pending',
        ]);

        $this->actingAs($member)->get('/sku')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('progress.approved', 1)
                ->where('progress.total', SkuPoints::getTotalByTingkatan('Bantara')));
    }

    // =========================================================================
    // MODUL 6: FUNCTIONAL APPROPRIATENESS (RBAC Alur Kerja)
    // =========================================================================

    public function test_appropriateness_dashboard_access_all_active_roles(): void
    {
        foreach (['Admin', 'Pembina', 'Pengurus', 'Anggota'] as $role) {
            $user = $this->createUser($role);
            $this->actingAs($user)->get('/dashboard')->assertOk("Dashboard harus accessible untuk {$role}");
        }
    }

    public function test_appropriateness_dashboard_denied_for_pending_user(): void
    {
        $user = User::create([
            'username' => 'pending_iso_'.uniqid(), 'name' => 'Pending ISO',
            'email' => 'pending_iso_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin', 'is_active' => true, 'status' => 'pending',
        ]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect('pending-approval');
    }

    public function test_appropriateness_pembina_can_approve_members(): void
    {
        $pembina = $this->createUser('Pembina');
        $pendingUser = User::create([
            'username' => 'pend_iso_'.uniqid(), 'name' => 'Pending ISO',
            'email' => 'pend_iso_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Anggota', 'is_active' => true, 'status' => 'pending',
        ]);

        $this->actingAs($pembina)->get('/members/pending')->assertOk();
        $this->actingAs($pembina)->post("/members/pending/{$pendingUser->id}/approve")->assertRedirect();
    }

    public function test_appropriateness_anggota_cannot_approve_members(): void
    {
        $anggota = $this->createUser('Anggota');
        $pendingUser = User::create([
            'username' => 'pend2_iso_'.uniqid(), 'name' => 'Pending ISO 2',
            'email' => 'pend2_iso_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Anggota', 'is_active' => true, 'status' => 'pending',
        ]);

        $this->actingAs($anggota)->get('/members/pending')->assertForbidden();
        $this->actingAs($anggota)->post("/members/pending/{$pendingUser->id}/approve")->assertForbidden();
    }

    public function test_appropriateness_pengurus_can_manage_attendance(): void
    {
        $pengurus = $this->createUser('Pengurus');
        $session = AttendanceSession::create([
            'ambalan_id' => 1, 'nama' => 'Sesi Pengurus', 'tanggal' => now()->toDateString(),
            'lokasi' => 'Lapangan', 'qr_token' => 'PEN01', 'created_by' => $pengurus->id,
        ]);

        $this->actingAs($pengurus)->post("/attendance/{$session->id}/records", [
            'member_id' => $pengurus->member->id,
            'keterangan' => 'Hadir',
        ])->assertRedirect();
    }

    public function test_appropriateness_admin_can_access_page_settings(): void
    {
        $admin = $this->createUser('Admin');
        PageSetting::create(['page_key' => 'inventory', 'label' => 'Inventaris', 'is_enabled' => true]);

        $this->actingAs($admin)->get('/page-settings')->assertOk();
    }

    public function test_appropriateness_non_admin_cannot_access_page_settings(): void
    {
        $anggota = $this->createUser('Anggota');
        PageSetting::create(['page_key' => 'inventory', 'label' => 'Inventaris', 'is_enabled' => true]);

        $this->actingAs($anggota)->get('/page-settings')->assertForbidden();
        $this->actingAs($anggota)->patch('/page-settings/1', ['is_enabled' => false])->assertForbidden();
        $this->actingAs($anggota)->delete('/page-settings/1')->assertForbidden();
    }

    // =========================================================================
    // GUEST ACCESS (Public pages)
    // =========================================================================

    public function test_guest_can_access_home(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn ($page) => $page->component('Guest/Home'));
    }

    public function test_guest_can_access_login_and_register(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_guest_redirected_from_protected_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('login');
        $this->get('/members')->assertRedirect('login');
        $this->get('/attendance')->assertRedirect('login');
        $this->get('/sku')->assertRedirect('login');
        $this->get('/reports')->assertRedirect('login');
    }

    // =========================================================================
    // ALUMNI ISOLATION
    // =========================================================================

    public function test_alumni_redirected_from_core_modules(): void
    {
        $alumni = User::create([
            'username' => 'alumni_iso_'.uniqid(), 'name' => 'Alumni ISO',
            'email' => 'alumni_iso_'.uniqid().'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Alumni', 'is_active' => true, 'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($alumni)->get('/dashboard')->assertRedirect(route('alumni.dashboard'));
        $this->actingAs($alumni)->get('/members')->assertRedirect(route('alumni.dashboard'));
        $this->actingAs($alumni)->get('/attendance')->assertRedirect(route('alumni.dashboard'));
    }
}
