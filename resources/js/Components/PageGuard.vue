<template>
  <ComingSoonView
      v-if="!isAccessible"
      :title="comingSoon?.title"
      :message="comingSoon?.message"
  />

  <slot
      v-else
      :coming-soon="isDisabledForNonAdmin"
      :is-admin="isAdmin"
  />
</template>

<script setup>
import { computed } from 'vue';
import ComingSoonView from '@/Pages/ComingSoonView.vue';
import { usePageAvailability } from '@/Composables/usePageAvailability.js';

const props = defineProps({
    /** Kunci halaman yang cocok dengan page_settings.page_key. */
    pageKey: { type: String, required: true },
});

const {
    isEnabled,
    comingSoon,
    isAdmin,
    isAccessible,
} = usePageAvailability(props.pageKey);

/** Halaman dinonaktifkan bagi non-admin (aktif untuk Admin). */
const isDisabledForNonAdmin = computed(() => !isEnabled.value && isAdmin.value);
</script>
