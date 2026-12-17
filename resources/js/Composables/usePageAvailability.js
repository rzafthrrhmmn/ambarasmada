import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

/**
 * Ketersediaan halaman per page_key, dibaca dari props Inertia `pageSettings`
 * yang dibagikan HandleInertiaRequests ke seluruh halaman.
 *
 * Pola pakai:
 *
 *   const { isEnabled, comingSoon, isAdmin } = usePageAvailability('inventory');
 *
 *   if (!isEnabled.value && !isAdmin.value) {
 *     return <ComingSoonView ... />;
 *   }
 *
 *   return <IsiHalamanSebenarnya />;
 */
export function usePageAvailability(pageKey) {
    const page = usePage();
    const settings = computed(() => page.props.pageSettings ?? {});
    const auth = computed(() => page.props.auth ?? {});

    const setting = computed(() => settings.value[pageKey] ?? null);

    /** Apakah halaman aktif (is_enabled === true). */
    const isEnabled = computed(() => Boolean(setting.value?.is_enabled));

    /** Konfigurasi coming soon (null bila halaman aktif atau tidak terdaftar). */
    const comingSoon = computed(() => {
        if (!setting.value || isEnabled.value) {
            return null;
        }

        return {
            title: setting.value.coming_soon_title ?? 'Coming Soon',
            message: setting.value.coming_soon_message ?? 'Halaman ini sedang tidak tersedia untuk pengguna umum.',
        };
    });

    /** Apakah pengguna saat ini adalah Admin. */
    const isAdmin = computed(() => auth.value.user?.role === 'Admin');

    /** Apakah halaman boleh ditampilkan isinya asli (aktif, atau Admin meskipun nonaktif). */
    const isAccessible = computed(() => isEnabled.value || isAdmin.value);

    return {
        pageSettings: settings,
        setting,
        isEnabled,
        comingSoon,
        isAdmin,
        isAccessible,
    };
}
