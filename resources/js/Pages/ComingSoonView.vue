<template>
  <AppLayout>
    <div class="section-animate animate-fade-up flex min-h-[30vh] flex-col items-center justify-center text-center px-6">
      <div class="rounded-2xl border border-daun-400/30 bg-hutan-600/60 p-8 md:p-12 shadow-lg shadow-daun-500/10 max-w-lg w-full">
        <div class="inline-flex items-center justify-center h-16 w-16 rounded-full border border-daun-400/50 bg-daun-500/10 mb-6">
          <AppIcon name="clock" class="h-8 w-8 text-emas-400" />
        </div>

        <h2 class="text-2xl font-bold text-emas-400 mb-2">{{ comingSoon.title }}</h2>
        <p class="text-sm text-krem-300 mb-8 leading-relaxed">{{ comingSoon.message }}</p>

        <a
            href="/dashboard"
            class="rounded-lg bg-gradient-to-r from-daun-400 to-[#6F9435] px-6 py-2.5 text-sm font-semibold text-white hover:brightness-110 transition-colors inline-flex items-center justify-center gap-2"
        >
          <AppIcon name="arrowLeft" class="h-4 w-4" />
          Kembali ke Pangkalan
        </a>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppIcon from '@/Components/AppIcon.vue';
import AppLayout from '@/Components/AppLayout.vue';

const props = defineProps({
    title: { type: String, default: 'Coming Soon' },
    message: { type: String, default: 'Halaman ini sedang tidak tersedia untuk pengguna umum.' },
});

const comingSoon = {
    title: props.title,
    message: props.message,
};
</script>
