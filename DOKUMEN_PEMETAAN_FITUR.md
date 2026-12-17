# PEMETAAN FITUR & BATASAN RUANG LINGKAP PENELITIAN

**Project:** Sistem PWA Ambalan (Sistem Ekosistem Digital Kepramukaan Ambalan UPT SMAN 2 Maros)  
**App:** AMBARA-SISTEM DIGITAL  
**Referensi:** PROPOSAL PENELITIAN (230209501015_Reza Fathurrahman)(REVISI SEMINAR).pdf  
**File ini berfungsi sebagai batasan (constraint) agar tidak ada fitur yang melewati batas ruang lingkup penelitian.**

---

## 1. RUANG LINGKUP PENELITIAN (MODUL INTI) — DARI PROPOSAL

Berdasarkan proposal (halaman 40/32, 43/35, 46/38, 49/41), modul inti yang menjadi fokus pengujian penelitian adalah:

| No | Modul Inti | Keterangan Proposal |
|----|-----------|---------------------|
| M1 | **Manajemen Keanggotaan** | Tata kelola administrasi anggota ambalan (data anggota, NTA, angkatan, status) |
| M2 | **Presensi QR Code** | Pencatatan kehadiran latihan berbasis QR Code, rekapitulasi, refresh QR token |
| M3 | **Verifikasi SKU/SKK** | Pengajuan dan verifikasi bertingkat Syarat Kecakapan Umum/Khusus |
| M4 | **Pelaporan (Laporan)** | Rekapitulasi data, ekspor CSV/PDF (keuangan, anggota, kehadiran, SKU) |
| M5 | **Caching Offline-First** | Service Worker, Cache Storage, IndexedDB, sinkronisasi offline-online |
| M6 | **RBAC (Role-Based Access Control)** | Pembatasan hak akses sesuai peran: Admin, Pembina, Pengurus, Anggota, Alumni |
| M7 | **Dashboard sesuai Peran** | Ringkasan aktivitas ambalan yang disesuaikan peran pengguna |

**Kutipan proposal (hal. 40):**  
> "modul lain seperti pengelolaan inventaris perlengkapan tetap diakomodasi dalam kerangka ekosistem dan/atau pengembangan lanjutan"

**Kutipan proposal (hal. 43):**  
> "fitur, aktor, maupun tabel/relasi pendukung di luar modul inti pengujian (seperti inventaris, keuangan, dan fitur lanjutan) diakomodasi dalam kerangka ekosistem/pengembangan lanjutan"

**Kutipan proposal (hal. 46):**  
> "Seluruh modul inti operasional (manajemen keanggotaan, presensi QR, verifikasi SKU/SKK, pelaporan, serta caching offline) digabungkan ke dalam satu ekosistem sistem digital PWA yang terintegrasi"

**Kutipan proposal (hal. 49):**  
> "Modul pendukung di luar modul inti (seperti pendataan inventaris/logistik) tetap diakomodasi dalam kerangka ekosistem dan/atau pengembangan lanjutan, sementara pengujian utama difokuskan pada modul inti operasional Ambalan."

---

## 2. PEMETAAN SEMUA FITUR YANG SUDAH ADA DI PROJECT

### A. MODUL INTI (DI DALAM RUANG LINGKUP PENELITIAN) — BOLEH DIKEMBANGKAN & DIIUJI

| # | Fitur | Route | File Vue | Status | Keterangan |
|---|-------|-------|----------|--------|------------|
| M1.1 | Dashboard / Pangkalan | `/dashboard` | `Dashboard.vue` | ✅ INTI | Dashboard sesuai peran (M7) |
| M1.2 | Manajemen Anggota | `/members` | `Members\Index.vue` | ✅ INTI | Manajemen keanggotaan (M1) |
| M1.3 | Angkatan | `/angkatan` | `Members\AngkatanIndex.vue` | ✅ INTI | Pendukung manajemen keanggotaan |
| M1.4 | Anggota Menunggu Persetujuan | `/members/pending` | `Members\PendingUsers.vue` | ✅ INTI | Verifikasi anggota baru (RBAC) |
| M1.5 | Posisi Anggota | `/members/{member}/position` | (API only) | ✅ INTI | Data struktural anggota |
| M2.1 | Presensi / Kehadiran | `/attendance` | `Attendance\Index.vue` | ✅ INTI | Presensi QR Code (M2) |
| M2.2 | Presensi Scan (Anggota) | `/attendance/scan/{qr_token}` | `Attendance\Scan.vue` | ✅ INTI | QR scan oleh anggota |
| M2.3 | Presensi Check-in Member | `/attendance/check-in` | (API only) | ✅ INTI | Self check-in anggota |
| M2.4 | Detail Sesi Presensi | `/attendance/{id}` | `Attendance\Show.vue` | ✅ INTI | Rekap presensi |
| M3.1 | SKU / TKU | `/sku` | `Sku\Index.vue` | ✅ INTI | Verifikasi SKU/SKK (M3) |
| M3.2 | TKK Points | `/tkk/points` | (API only) | ✅ INTI | Pendukung verifikasi SKK |
| M4.1 | Laporan / Reports | `/reports` | `Reports\Index.vue` | ✅ INTI | Pelaporan (M4) |
| M4.2 | Laporan Keuangan PDF | `/reports/finance/pdf` | (API only) | ✅ INTI | Ekspor laporan |
| M4.3 | Laporan Anggota CSV | `/reports/members/csv` | (API only) | ✅ INTI | Ekspor laporan |
| M4.4 | Laporan Kehadiran PDF | `/reports/attendance/pdf` | (API only) | ✅ INTI | Ekspor laporan |
| M4.5 | Laporan SKU PDF | `/reports/sku/pdf` | (API only) | ✅ INTI | Ekspor laporan |
| M5.1 | PWA Offline-First | Service Worker, `sw.js`, `manifest.webmanifest` | `public/sw.js` | ✅ INTI | Caching offline-first (M5) |
| M5.2 | PWA Device Register | `/pwa/devices` | (API only) | ✅ INTI | Registrasi perangkat PWA |
| M6.1 | RBAC / Role-Based Access | Middleware `role:`, `juru-uang` | `app/Http/Middleware/` | ✅ INTI | Pembatasan hak akses (M6) |
| M6.2 | User Permissions | `/permissions` | `Permissions\Index.vue` | ✅ INTI | Manajemen izin per pengguna |
| M7.1 | Profil Pengguna | `/profile` | `Profile\Show.vue` | ✅ INTI | Data pribadi pengguna |

### B. MODUL PENDUKUNG / LUAR RUANG LINGKUP INTI (PENGEMBANGAN LANJUTAN) — BOLEH ADA TAPI TIDAK DIIUJI SEBAGAI FOKUS PENELITIAN

| # | Fitur | Route | File Vue | Status | Keterangan |
|---|-------|-------|----------|--------|------------|
| P1 | Pengumuman | `/announcements` | `Announcements\Index.vue` | ⚠️ PENDUKUNG | Konten informasi (bukan modul inti) |
| P2 | Inventaris / Barang & Aset | `/inventory` | `Inventory\Index.vue` | ⚠️ PENDUKUNG | **DI LUAR SCOPE INTI** (proposal hal. 40, 43, 49) |
| P3 | Keuangan | `/finance` | `Finance\Index.vue` | ⚠️ PENDUKUNG | **DI LUAR SCOPE INTI** (proposal hal. 43) |
| P4 | Keuangan Kategori & Periode | `/finance/categories`, `/finance/periods` | `Finance\Categories.vue`, `Finance\Periods.vue` | ⚠️ PENDUKUNG | Pendukung keuangan |
| P5 | Juru Uang (post/reverse keuangan) | `/finance/{id}/post`, `/reverse` | (API only) | ⚠️ PENDUKUNG | Sub-role keuangan |
| P6 | Kegiatan / Events | `/events` | `Events\Index.vue` | ⚠️ PENDUKUNG | Agenda kegiatan |
| P7 | Galeri / Dokumentasi | `/galleries` | `Galleries\Index.vue` | ⚠️ PENDUKUNG | Dokumentasi kegiatan |
| P8 | Artikel / Berita | `/articles`, `/berita` | `Articles\Index.vue` | ⚠️ PENDUKUNG | Konten publik |
| P9 | Media | `/medias` | `Medias\Index.vue` | ⚠️ PENDUKUNG | Media ambalan |
| P10 | Materi Pembelajaran (E-learning) | `/materials` | `Materials\Index.vue` | ⚠️ PENDUKUNG | E-learning materi kepramukaan |
| P11 | Panduan Kegiatan / Activity Guides | `/guides` | `Guides\Index.vue` | ⚠️ PENDUKUNG | Panduan kegiatan pramuka |
| P12 | Peta / Map | `/peta` | `Peta\Index.vue` | ⚠️ PENDUKUNG | Lokasi kegiatan (geotagged) |
| P13 | Surat / Letters | `/letters` | `Letters\Index.vue` | ⚠️ PENDUKUNG | Persuratan, template surat |
| P14 | Rapat / Meetings | `/meetings` | `Meetings\Index.vue` | ⚠️ PENDUKUNG | Notulen rapat |
| P15 | Tim / Teams | `/teams` | `Teams\Index.vue` | ⚠️ PENDUKUNG | Pengelolaan tim |
| P16 | Pengaturan Ambalan | `/settings`, `/ambalan` | `Settings\Index.vue` | ⚠️ PENDUKUNG | Identitas ambalan |
| P17 | Page Settings / Coming Soon Toggle | `/page-settings` | `PageSetting\Index.vue` | ⚠️ PENDUKUNG | Fitur admin tambahan (bukan modul inti penelitian) |
| P18 | Portal Purna Ambalan / Alumni | `/alumni/dashboard` | `Alumni\Dashboard.vue` | ⚠️ PENDUKUNG | Donasi alumni, direktori alumni |
| P19 | Direktori Purna Ambalan | `/alumni/direktori` | `Alumni\Directory.vue` | ⚠️ PENDUKUNG | Direktori alumni |
| P20 | Arsip Kepengurusan Alumni | `/alumni/arsip-kepengurusan` | `Alumni\History.vue` | ⚠️ PENDUKUNG | Sejarah dewan |
| P21 | Audit Logs | `/audit-logs` | `AuditLogs\Index.vue` | ⚠️ PENDUKUNG | Pencatatan aktivitas sistem |
| P22 | System Tools (Backup, Webhook) | `/system/tools/...` | `SystemTools\Backups.vue`, `Webhooks.vue` | ⚠️ PENDUKUNG | Alat sistem |
| P23 | Notifications | `/notifications` | `Notifications\Index.vue` | ⚠️ PENDUKUNG | Pemberitahuan |
| P24 | Broadcasting | `/broadcasting/auth` | (API only) | ⚠️ PENDUKUNG | Real-time notifikasi |
| P25 | Reminders | `/reminders` | `Reminders\Index.vue` | ⚠️ PENDUKUNG | Pengingat |
| P26 | Calon Anggota / Candidates | `/candidates` | `Candidates\Index.vue` | ⚠️ PENDUKUNG | Manajemen calon |
| P27 | Sertifikat / Certificates | `/certificates` | `Certificates\Index.vue` | ⚠️ PENDUKUNG | Penerbitan sertifikat |
| P28 | Sangga (struktur kepramukaan) | `/sanggas` | `Sangga\Index.vue` | ⚠️ PENDUKUNG | Struktural kepramukaan |
| P29 | Asesmen / Assessments | `/assessments` | `Assessments\Index.vue` | ⚠️ PENDUKUNG | Penilaian keterampilan |
| P30 | Panduan Lapangan / Field Guides | `/field-guides` | `FieldGuides\Index.vue` | ⚠️ PENDUKUNG | Panduan lapangan |
| P31 | Kesehatan & Keselamatan | `/health/safety/records` | `HealthSafety\HealthRecords.vue` | ⚠️ PENDUKUNG | Catatan kesehatan |
| P32 | Sistem Poin | `/system/points` | `SystemPoints\Index.vue` | ⚠️ PENDUKUNG | Poin sistem |
| P33 | Pelatihan / Trainings | `/trainings` | `Trainings\Index.vue` | ⚠️ PENDUKUNG | Manajemen pelatihan |
| P34 | Pencarian Global | `/search` | `Search\Index.vue` | ⚠️ PENDUKUNG | Fitur pencarian |

### C. INFRASTRUKTUR / AUTENTIKASI (TIDAK ADALAH MODUL BISNIS)

| # | Fitur | Route | File Vue | Keterangan |
|---|-------|-------|----------|------------|
| I1 | Login / Register | `/login`, `/register` | `Auth\Login.vue`, `Auth\Register.vue` | Autentikasi |
| I2 | Email Verification | `/email/verify/...` | `Auth\VerifyEmail.vue` | Verifikasi email |
| I3 | Forgot / Reset Password | `/forgot-password`, `/reset-password/...` | `Auth\ForgotPassword.vue`, `Auth\ResetPassword.vue` | Pengaturan sandi |
| I4 | Pending Approval | `/pending-approval` | `Auth\PendingApproval.vue` | Menunggu persetujuan |
| I5 | Landing Page (Guest) | `/`, `/tentang`, `/adat-sandi` | `Guest\Home.vue`, `About.vue`, `AdatSandi.vue` | Halaman publik |
| I6 | Daftar / Public Registration | `/daftar` | `Registration\PublicForm.vue` | Pendaftaran publik |
| I7 | Logout | `/logout` | (Controller) | Keluar sesi |

---

## 3. BATASAN RUANG LINGKAP (CONSTRAINT)

Berdasarkan proposal, berikut adalah **batasan yang harus dipatuhi**:

### 3.1 Fitur yang BOLEH diuji sebagai fokus penelitian (MODUL INTI)
Hanya 7 modul inti berikut yang menjadi sasaran evaluasi dan pengujian utama:
1. Manajemen Keanggotaan
2. Presensi QR Code
3. Verifikasi SKU/SKK
4. Pelaporan
5. Caching Offline-First (PWA)
6. RBAC
7. Dashboard sesuai Peran

### 3.2 Fitur yang DI LUAR ruang lingkup inti (PENGEMBANGAN LANJUTAN)
Fitur berikut **tidak boleh menjadi fokus pengujian penelitian** dan boleh di-disable/di-sembunyikan melalui toggle "Coming Soon" untuk menjaga fokus penelitian:
- Inventaris (P2)
- Keuangan (P3, P4, P5)
- Semua fitur pendukung lainnya (P1, P6–P34)

### 3.3 Aturan Penggunaan Toggle "Coming Soon"
- Admin dapat menonaktifkan halaman-halaman di luar modul inti melalui `PageSettingController` (`/page-settings`).
- Halaman yang di-disable akan menampilkan `ComingSoonView.vue` sebagai pengganti konten.
- Ini menjaga agar fitur di luar scope penelitian tidak mengganggu evaluasi modul inti.

### 3.4 Hal yang TIDAK BOLEH ditambahkan tanpa evaluasi ulang proposal
- Fitur bisnis baru yang tidak tercantum dalam 7 modul inti di atas
- Fitur yang menambah kompleksitas di luar ruang lingkup modul keanggotaan, presensi, SKU/SKK, dan pelaporan

---

## 4. REKOMENDASI PENATAAN SIDEBAR MENGIKUTI BATASAN

Untuk menjaga fokus penelitian, navigasi sidebar (`resources/js/Navigation/model.js`) sebaiknya mengelompokkan:

**Utama (Modul IntPenelitian):**
- Pangkalan (Dashboard)
- Kehadiran (Presensi QR)
- Anggota (Manajemen Keanggotaan)
- SKU / TKU (Verifikasi SKU/SKK)
- Laporan (Pelaporan)

**Pendukung (Di luar scope inti, bisa di-toggle Coming Soon):**
- Pengumuman, Inventaris, Keuangan, Kegiatan, Galeri, Artikel, Media, Materi, Panduan, Peta, Surat, Rapat, Tim, Pengaturan, dll.

**Purna Ambalan (Alumni - di luar scope inti):**
- Portal Purna, Direktori Purna, Arsip Kepengurusan

**Akun:**
- Profil

---

## 5. PENGUJIAN BERDASARKAN BATASAN INI

Pengujian kualitas perangkat lunak (ISO/IEC 25010:2023) difokuskan pada:
- **Functional Suitability:** Kelengkapan modul inti (keanggotaan, presensi QR, verifikasi SKU/SKK, laporan)
- **Usability:** Kemudahan presensi, verifikasi SKU/SKK, ekspor data
- **Security:** RBAC, validasi input, autentikasi sesi
- **Efisiensi Waktu Operasional:** Perbandingan pre-test vs post-test pada modul inti

Fitur di luar modul inti (inventaris, keuangan, dll.) **tidak termasuk dalam persentase pencapaian functional suitability** karena tidak menjadi fokus penelitian.

---

**File ini merupakan referensi batasan untuk seluruh pengembangan fitur selanjutnya. Setiap fitur baru harus diklasifikasikan ke dalam salah satu kategori di atas sebelum diimplementasi.**
