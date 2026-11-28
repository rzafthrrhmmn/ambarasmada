import { defineStore } from 'pinia';

export const useGuestStore = defineStore('guest', {
  state: () => ({
    ambalan: null,
    stats: {
      members: 0,
      alumni: 0,
      attendance_week: 0,
    },
    gallery: [],
    announcements: [],
    isHydrated: false,
  }),
  actions: {
    hydrate(props) {
      if (this.isHydrated) return;

      this.ambalan = props.ambalan ?? null;
      this.stats = {
        members: typeof props.stats?.members === 'number' ? props.stats.members : 0,
        alumni: typeof props.stats?.alumni === 'number' ? props.stats.alumni : 0,
        attendance_week: typeof props.stats?.attendance_week === 'number'
          ? props.stats.attendance_week
          : 0,
      };
      this.gallery = Array.isArray(props.gallery) ? props.gallery : [];
      this.announcements = Array.isArray(props.announcements) ? props.announcements : [];
      this.isHydrated = true;
    },

    setStats(stats) {
      this.stats = { ...this.stats, ...stats };
    },

    setGallery(gallery) {
      this.gallery = Array.isArray(gallery) ? gallery : [];
    },

    setAnnouncements(announcements) {
      this.announcements = Array.isArray(announcements) ? announcements : [];
    },

    reset() {
      this.ambalan = null;
      this.stats = { members: 0, alumni: 0, attendance_week: 0 };
      this.gallery = [];
      this.announcements = [];
      this.isHydrated = false;
    },
  },
});
