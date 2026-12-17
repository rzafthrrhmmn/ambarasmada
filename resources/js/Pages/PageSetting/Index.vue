<template>
  <AppLayout>
    <div class="mb-6 section-animate animate-fade-up">
      <p class="text-sm font-medium text-emas-400">Pengaturan Halaman</p>
      <h1 class="mt-1 text-2xl font-bold text-krem-100">Kontrol Ketersediaan Halaman</h1>
      <p class="mt-1 text-sm text-krem-300">Atur halaman mana saja yang tersedia (Aktif) atau ditampilkan sebagai Coming Soon bagi pengguna non-Admin.</p>
    </div>

    <div class="grid gap-4 md:grid-cols-3 section-animate animate-stagger-reveal">
      <div
          v-for="setting in settings"
          :key="setting.page_key"
          class="rounded-2xl border border-[#6F9435] bg-hutan-600 p-5 shadow-sm"
      >
        <div class="flex items-center justify-between mb-3">
          <div>
            <p class="text-xs font-medium text-lumut-400 uppercase tracking-wider">{{ setting.route_prefix }}</p>
            <h3 class="mt-0.5 text-lg font-bold text-krem-100">{{ setting.label }}</h3>
          </div>
          <span
              :class="[
                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold',
                setting.is_enabled ? 'bg-daun-500/20 text-daun-400 border border-daun-400/40' : 'bg-[#ef4419]/20 text-[#ef4419] border border-[#ef4419]/50',
              ]"
          >
            <span class="relative h-1.5 w-1.5 rounded-full" :class="{ 'bg-current': setting.is_enabled, 'opacity-50': !setting.is_enabled }" />
            {{ setting.is_enabled ? 'Aktif' : 'Coming Soon' }}
          </span>
        </div>

        <form @submit.prevent="updateSetting(setting)" class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-[#d4dc9a] mb-1">Status</label>
            <select
                v-model="setting.is_enabled"
                class="w-full rounded-lg border border-[#6F9435] bg-hutan-800 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]"
            >
              <option value="true">Aktif</option>
              <option value="false">Coming Soon</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-medium text-[#d4dc9a] mb-1">Judul Coming Soon</label>
            <input
                v-model="setting.coming_soon_title"
                placeholder="Coming Soon"
                class="w-full rounded-lg border border-[#6F9435] bg-hutan-800 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-[#d4dc9a] mb-1">Pesan Coming Soon</label>
            <textarea
                v-model="setting.coming_soon_message"
                rows="2"
                placeholder="Halaman ini sedang tidak tersedia untuk pengguna umum."
                class="w-full rounded-lg border border-[#6F9435] bg-hutan-800 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]"
            />
          </div>

          <button
              type="submit"
              :disabled="processing[setting.page_key]"
              class="w-full rounded-lg bg-gradient-to-r from-daun-400 to-[#6F9435] px-4 py-2 text-sm font-semibold text-white hover:brightness-110 disabled:opacity-50 transition-colors"
          >
            {{ processing[setting.page_key] ? 'Menyimpan...' : 'Simpan' }}
          </button>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Components/AppLayout.vue';

const props = defineProps({
    settings: { type: Array, required: true },
});

const processing = ref({});

function updateSetting(setting) {
    processing.value = { ...processing.value, [setting.page_key]: true };

    const payload = {
        is_enabled: setting.is_enabled === true || setting.is_enabled === 'true',
        coming_soon_title: setting.coming_soon_title || null,
        coming_soon_message: setting.coming_soon_message || null,
    };

    useForm()
        .patch(`/page-settings/${setting.page_key}`, payload, {
            onSuccess: () => {
                processing.value = { ...processing.value, [setting.page_key]: false };
            },
            onError: () => {
                processing.value = { ...processing.value, [setting.page_key]: false };
            },
        });
}
</script>
