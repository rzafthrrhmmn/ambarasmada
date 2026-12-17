import { ROLES } from '@/Access/capabilities.js';

/**
 * Model navigasi aplikasi.
 *
 * Seluruh sidebar (desktop, drawer mobile, rail ringkas, bottom nav) hanya
 * membaca file ini. Menambah, memindahkan, atau menyembunyikan menu cukup
 * dilakukan di sini, bukan di template.
 *
 * Bentuk entri:
 *   key         identifier unik, dipakai sebagai :key dan untuk pengujian.
 *   href        tujuan rute Inertia.
 *   label       teks tombol.
 *   icon        nama ikon pada Navigation/icons.js.
 *   hint        keterangan pendek, dipakai sebagai tooltip saat rail ringkas.
 *   capabilities kapabilitas yang boleh melihat entri. Diambil dari
 *               Access/capabilities.js, bukan daftar peran terpisah, sehingga
 *               menu sidebar dan isi halaman memakai satu aturan yang sama.
 *   exact       true bila hanya cocok pada path persis, bukan turunannya.
 *   keywords    kata kunci tambahan untuk pencarian menu di sidebar.
 */

export { ROLES };

export const navigationModel = [
    {
        key: 'utama',
        label: 'Utama',
        items: [
            {
                key: 'dashboard',
                href: '/dashboard',
                label: 'Pangkalan',
                hint: 'Ringkasan aktivitas ambalan',
                icon: 'dashboard',
                exact: true,
                capabilities: ['app.access'],
                keywords: ['beranda', 'ringkasan', 'pangkalan', 'home'],
            },
            {
                key: 'notifikasi',
                href: '/notifications',
                label: 'Pemberitahuan',
                hint: 'Pemberitahuan terbaru',
                icon: 'bell',
                capabilities: ['app.access'],
                badge: { source: 'unreadNotificationCount' },
                keywords: ['pemberitahuan', 'bell', 'notifikasi'],
            },
            {
                key: 'kegiatan',
                href: '/events',
                label: 'Kegiatan',
                hint: 'Agenda dan jadwal kegiatan',
                icon: 'events',
                capabilities: ['events.access'],
                keywords: ['kegiatan', 'event', 'agenda', 'jadwal'],
            },
        ],
    },
    {
        key: 'keanggotaan',
        label: 'Keanggotaan',
        items: [
            {
                key: 'anggota',
                href: '/members',
                label: 'Anggota',
                hint: 'Direktorium anggota ambalan',
                icon: 'members',
                capabilities: ['members.access'],
                keywords: ['anggota', 'member', 'daftar', 'direktori'],
            },
            {
                key: 'menunggu-persetujuan',
                href: '/members/pending',
                label: 'Menunggu Persetujuan',
                hint: 'Verifikasi anggota baru',
                icon: 'pending',
                capabilities: ['members.verify'],
                badge: { source: 'pendingCount' },
                keywords: ['verifikasi', 'approve', 'pending', 'calon'],
            },
            {
                key: 'kehadiran',
                href: '/attendance',
                label: 'Kehadiran',
                hint: 'Rekap absensi kegiatan',
                icon: 'attendance',
                capabilities: ['attendance.access'],
                keywords: ['kehadiran', 'absensi', 'presensi', 'hadir'],
            },
            {
                key: 'sku-tku',
                href: '/sku',
                label: 'SKU / TKU',
                hint: 'Satuan Kompetensi dan Tunai',
                icon: 'sku',
                capabilities: ['app.access'],
                keywords: ['sku', 'tku', 'kompetsi', 'lipatan'],
            },
        ],
    },
    {
        key: 'laporan',
        label: 'Laporan',
        items: [
            {
                key: 'laporan',
                href: '/reports',
                label: 'Laporan',
                hint: 'Rekap dan cetakan',
                icon: 'reports',
                capabilities: ['reports.view'],
                keywords: ['laporan', 'report', 'rekap', 'cetak'],
            },
        ],
    },
    {
        key: 'konten',
        label: 'Konten',
        items: [
            {
                key: 'pengumuman',
                href: '/announcements',
                label: 'Pengumuman',
                hint: 'Info resmi ambalan',
                icon: 'announcements',
                capabilities: ['content.access'],
                keywords: ['pengumuman', 'announcement', 'info'],
            },
            {
                key: 'galeri',
                href: '/galleries',
                label: 'Galeri',
                hint: 'Dokumentasi kegiatan',
                icon: 'galleries',
                capabilities: ['content.access'],
                keywords: ['galeri', 'foto', 'dokumentasi', 'gallery'],
            },
        ],
    },
    {
        key: 'sistem',
        label: 'Sistem',
        items: [
            {
                key: 'inventaris',
                href: '/inventory',
                label: 'Inventaris',
                hint: 'Barang dan aset ambalan',
                icon: 'inventory',
                capabilities: ['inventory.manage'],
                keywords: ['inventaris', 'barang', 'aset', 'stok'],
            },
            {
                key: 'pengaturan',
                href: '/ambalan',
                label: 'Pengaturan',
                hint: 'Identitas ambalan dan ketersediaan halaman',
                icon: 'settings',
                capabilities: ['settings.manage'],
                keywords: ['pengaturan', 'settings', 'ambalan', 'konfigurasi', 'profil ambalan'],
            },
        ],
    },
    {
        key: 'akun',
        label: 'Akun',
        items: [
            {
                key: 'profil',
                href: '/profile',
                label: 'Profil',
                hint: 'Data dan riwayat pribadi',
                icon: 'profile',
                capabilities: ['profile.access'],
                keywords: ['profil', 'profile', 'akun', 'saya', 'password'],
            },
        ],
    },
    {
        key: 'purna-ambalan',
        label: 'Purna Ambalan',
        items: [
            {
                key: 'portal-purna',
                href: '/alumni/dashboard',
                label: 'Portal Purna',
                hint: 'Jaringan dan donasi purna ambalan',
                icon: 'alumni',
                capabilities: ['alumni.access'],
                keywords: ['purna', 'alumni', 'lulusan', 'donasi', 'direktori purna'],
            },
            {
                key: 'direktori-purna',
                href: '/alumni/direktori',
                label: 'Direktori Purna',
                hint: 'Data purna ambalan dan kontak',
                icon: 'mapPin',
                capabilities: ['alumni.access'],
                keywords: ['direktori', 'purna', 'alumni', 'kontak', 'domisili'],
            },
            {
                key: 'arsip-kepengurusan',
                href: '/alumni/arsip-kepengurusan',
                label: 'Arsip Kepengurusan',
                hint: 'Sejarah struktur dewan',
                icon: 'archive',
                capabilities: ['alumni.access'],
                keywords: ['arsip', 'kepengurusan', 'sejarah', 'dewan', 'periode'],
            },
        ],
    },
];

/**
 * Bottom nav mobile dibatasi lima entri agar target sentuhnya tetap nyaman;
 * sisanya tetap terjangkau lewat drawer sidebar.
 */
export const bottomNavModel = [
    { key: 'beranda', href: '/dashboard', label: 'Beranda', icon: 'dashboard', exact: true, capabilities: ['app.access'] },
    { key: 'kehadiran-nav', href: '/attendance', label: 'Kehadiran', icon: 'attendance', capabilities: ['attendance.access'] },
    { key: 'sku-nav', href: '/sku', label: 'SKU', icon: 'sku', capabilities: ['app.access'] },
    { key: 'kegiatan-nav', href: '/events', label: 'Kegiatan', icon: 'events', capabilities: ['events.access'] },
    { key: 'profil-nav', href: '/profile', label: 'Profil', icon: 'profile', capabilities: ['profile.access'] },
];

/**
 * Kartu ajakan di kaki sidebar ikut berubah mengikuti data nyata pengguna,
 * bukan teks statis. Urutan prioritas: hal yang butuh tindakan lebih dulu.
 */
export function resolveSidebarFooter({ counts = {} } = {}) {
    const pending = Number(counts.pendingCount) || 0;
    const unread = Number(counts.unreadNotificationCount) || 0;

    if (pending > 0) {
        return {
            key: 'pending',
            tone: 'warning',
            icon: 'pending',
            title: 'Anggota Menunggu Verifikasi',
            description: `${pending} pengajuan perlu ditinjau sebelum masuk ke direktori.`,
            href: '/members/pending',
            cta: 'Tinjau Sekarang',
        };
    }

    if (unread > 0) {
        return {
            key: 'unread',
            tone: 'info',
            icon: 'bell',
            title: 'Notifikasi Belum Dibaca',
            description: `${unread} pemberitahuan menunggu untuk dibaca.`,
            href: '/notifications',
            cta: 'Lihat Notifikasi',
        };
    }

    return {
        key: 'default',
        tone: 'default',
        icon: 'points',
        title: 'Siap berlatih?',
        description: 'Kelola kegiatan ambalan dengan data yang tertib dan transparan.',
        href: '/events',
        cta: 'Buka Kegiatan',
    };
}