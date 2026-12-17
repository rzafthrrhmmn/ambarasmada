<template>
  <AppLayout>
    <PageGuard pageKey="profile">
    <div class="mb-6">
      <p class="text-sm font-medium text-emas-400">Akun Saya</p>
      <h1 class="mt-1 text-2xl font-bold text-krem-100">Profil Anggota</h1>
      <p class="mt-1 text-sm text-krem-300">Perbarui data pribadi, foto profil, dan cetak KTA.</p>
    </div>

    <section class="grid gap-5 xl:grid-cols-3">
      <div class="rounded-2xl border border-[#6F9435] bg-hutan-600 p-5 shadow-sm border-[#6F9435] xl:col-span-2">
        <h2 class="font-semibold text-krem-100">Data Profil</h2>
        <form @submit.prevent="handleSubmit" @change="debouncedClearErrors" class="mt-4 grid gap-3 sm:grid-cols-2">
          <div class="sm:col-span-2">
            <label class="block"><span class="text-xs font-medium">Foto Profil</span></label>
            <div class="mt-1 flex items-center gap-4">
              <div class="h-16 w-16 rounded-lg border-2 border-[#6F9435] bg-hutan-800 overflow-hidden flex items-center justify-center">
                <img v-if="photoUrl" :src="photoUrl" alt="Foto" class="h-full w-full object-cover" />
                <span v-else class="text-xs text-krem-300">No foto</span>
              </div>
              <div>
                <input type="file" @change="handleFileChange" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-[#d4dc9a] file:mr-3 file:rounded-lg file:border-0 file:bg-daun-500 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white" />
                <button v-if="member.user?.foto || form.foto" type="button" @click="form.foto = null; form.delete_foto = true; if (photoObjectUrl.value) { URL.revokeObjectURL(photoObjectUrl.value); photoObjectUrl.value = null; }" class="mt-1 text-xs text-[#ef4419] hover:underline">Hapus foto</button>
          <p v-if="form.errors.foto" class="text-xs text-[#ef4419] mt-1">{{ form.errors.foto }}</p>
          <p v-else class="text-xs text-krem-300 mt-1">Format: JPG, PNG, WebP • Maks 2MB • Rasio 3:4</p>
              </div>
            </div>
          </div>
          <label class="block"><span class="text-xs font-medium">Nama Lengkap</span><input v-model="form.nama_lengkap" required class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]" /></label>
          <p v-if="form.errors.nama_lengkap" class="text-xs text-[#ef4419] mt-1">{{ form.errors.nama_lengkap }}</p>
          
          <label class="block"><span class="text-xs font-medium">Tempat Lahir</span><input v-model="form.tempat_lahir" class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]" /></label>
          <p v-if="form.errors.tempat_lahir" class="text-xs text-[#ef4419] mt-1">{{ form.errors.tempat_lahir }}</p>
          
          <label class="block"><span class="text-xs font-medium">Tanggal Lahir</span><input v-model="form.tanggal_lahir" type="date" class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]" /></label>
          <p v-if="form.errors.tanggal_lahir" class="text-xs text-[#ef4419] mt-1">{{ form.errors.tanggal_lahir }}</p>
          
          <label class="block"><span class="text-xs font-medium">Jenis Kelamin</span><select v-model="form.jenis_kelamin" class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]"><option value="">Pilih</option><option>Laki-laki</option><option>Perempuan</option></select></label>
          <p v-if="form.errors.jenis_kelamin" class="text-xs text-[#ef4419] mt-1">{{ form.errors.jenis_kelamin }}</p>
          
          <label class="block"><span class="text-xs font-medium">Nomor HP</span><input v-model="form.no_hp" class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]" /></label>
          <p v-if="form.errors.no_hp" class="text-xs text-[#ef4419] mt-1">{{ form.errors.no_hp }}</p>
          
          <label class="block"><span class="text-xs font-medium">NTA</span><input :value="member.nta || '-'" disabled class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-800 px-3 py-2 text-sm text-krem-300 border-[#6F9435]" /></label>
          
          <label class="block"><span class="text-xs font-medium">Kelas</span><input v-model="form.kelas" :disabled="!canEditAcademic" required class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330] disabled:bg-hutan-800 disabled:text-krem-300" /></label>
          <p v-if="form.errors.kelas" class="text-xs text-[#ef4419] mt-1">{{ form.errors.kelas }}</p>
          
          <label class="block"><span class="text-xs font-medium">Tingkatan</span><select v-model="form.tingkatan" :disabled="!canEditAcademic" required class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330] disabled:bg-hutan-800 disabled:text-krem-300"><option>Tamu</option><option>Calon</option><option>Bantara</option><option>Laksana</option><option>Alumni</option></select></label>
          <p v-if="form.errors.tingkatan" class="text-xs text-[#ef4419] mt-1">{{ form.errors.tingkatan }}</p>
          
          <label class="block"><span class="text-xs font-medium">Tahun Lulus</span><input v-model.number="form.tahun_lulus" type="number" min="2000" max="2100" class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330]" /></label>
          <p v-if="form.errors.tahun_lulus" class="text-xs text-[#ef4419] mt-1">{{ form.errors.tahun_lulus }}</p>
          
          <label class="block"><span class="text-xs font-medium">Status Aktif</span><select v-model="form.status_aktif" :disabled="!canEditAcademic" required class="mt-1 w-full rounded-lg border border-[#6F9435] bg-hutan-600 px-3 py-2 text-sm text-krem-100 outline-none focus:border-[#EDD330] disabled:bg-hutan-800 disabled:text-krem-300"><option>Aktif</option><option>Non-Aktif</option><option>Alumni</option></select></label>
          <p v-if="form.errors.status_aktif" class="text-xs text-[#ef4419] mt-1">{{ form.errors.status_aktif }}</p>
          <div class="sm:col-span-2 flex items-end gap-3">
            <button type="submit" :disabled="form.processing" class="rounded-lg bg-gradient-to-r from-daun-400 to-[#6F9435] px-6 py-2.5 text-sm font-semibold text-white transition hover:brightness-110 disabled:opacity-50">
              <span v-if="form.processing" class="flex items-center gap-2">
                <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                Menyimpan...
              </span>
              <span v-else>Perbarui Profil</span>
            </button>
            <button type="button" @click="printKTA" :disabled="printing" class="rounded-lg border-2 border-emas-400 px-4 py-2 text-sm font-semibold text-emas-400 transition hover:bg-[#EDD330]/10 disabled:opacity-50">
              <span v-if="printing">Mempersiapkan...</span>
              <span v-else>Cetak KTA</span>
            </button>
            <button type="button" @click="toggleKtaPreview" class="rounded-lg border-2 border-daun-400 px-4 py-2 text-sm font-semibold text-daun-400 transition hover:bg-daun-400/10">{{ showKtaPreview ? 'Sembunyikan Preview' : 'Tampilkan Preview' }}</button>
          </div>
        </form>
      </div>
      <aside class="space-y-4">
        <div class="rounded-2xl border border-[#6F9435] bg-hutan-600 p-5 shadow-sm border-[#6F9435]">
          <p class="text-xs text-krem-300">Tingkatan</p>
          <p class="mt-1 text-xl font-bold">{{ member.tingkatan }}</p>
          <p class="mt-3 text-xs text-krem-300">Status keanggotaan</p>
          <p class="mt-1 text-lg font-semibold">{{ member.status_aktif }}</p>
        </div>
        <div class="rounded-2xl border border-[#6F9435] bg-hutan-600 p-5 shadow-sm border-[#6F9435]">
          <p class="text-xs text-krem-300">Total presensi</p>
          <p class="mt-1 text-2xl font-bold">{{ member.attendances?.length || 0 }}</p>
        </div>
      </aside>
    </section>

    <section v-show="showKtaPreview" class="mt-6">
      <div class="rounded-2xl border border-emas-400/40 bg-gradient-to-br from-[#335233] to-[#263D26] p-4 shadow-lg">
        <div class="flex items-center justify-between mb-3">
          <h2 class="font-semibold text-krem-100 flex items-center gap-2">
            <svg class="h-5 w-5 text-emas-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m-16.5 0a2.25 2.25 0 00-2.25 2.25v11.25A2.25 2.25 0 006 16.5h2.25m-9.75 0l9 9" /></svg>
            Preview KTA
          </h2>
          <button @click="toggleKtaPreview" class="text-xs text-krem-300 hover:text-emas-400 transition">Tutup</button>
        </div>
        <div class="flex justify-center">
          <KtaCard ref="ktaCard" :member="member" :ambalan="ambalan" />
        </div>
      </div>
    </section>

    <section class="mt-6 rounded-2xl border border-[#6F9435] bg-hutan-600 p-5 shadow-sm border-[#6F9435]">
      <h2 class="font-semibold text-krem-100">Riwayat presensi</h2>
      <div class="mt-4 space-y-2">
        <div v-for="item in member.attendances || []" :key="item.id" class="flex items-center justify-between rounded-xl bg-hutan-800 p-3 text-sm">
          <span>{{ item.session?.nama || formatDate(item.created_at) }}</span>
          <span class="rounded-full bg-hutan-600 px-2.5 py-1 text-xs text-emas-400">{{ item.keterangan }}</span>
        </div>
        <p v-if="!member.attendances?.length" class="empty-inline">Belum ada presensi.</p>
      </div>
    </section>

    <CropModal
      :show="showCropModal"
      :image-url="cropImageUrl"
      @close="closeCropModal"
      @crop="handleCrop"
    />
    </PageGuard>
  </AppLayout>
</template>
<script setup>
import { computed, onUnmounted, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';
import AppLayout from '@/Components/AppLayout.vue';
import KtaCard from '@/Components/KtaCard.vue';
import CropModal from '@/Components/CropModal.vue';
import PageGuard from '@/Components/PageGuard.vue';
import { useAccess } from '@/Composables/useAccess.js';
import ktaCardCss from '../../../css/kta-card.css?raw';
import printCss from '../../../css/print.css?raw';

const props = defineProps({ member: Object });
const page = usePage();
const { can } = useAccess(page);
const ambalan = computed(() => page.props.ambalan || null);
const ktaCard = ref(null);
const member = computed(() => props.member);
const showKtaPreview = ref(true);
const printing = ref(false);
const toast = useToast();
// Tulisannya pernah 'pembina' huruf kecil, sedangkan server mengirim 'Pembina',
// sehingga kelas, tingkatan, dan status aktif selalu terkunci termasuk untuk
// Pembina. Sekarang aturan yang sama dipakai server lewat MemberController.
const canEditAcademic = computed(() => {
  const user = page.props.auth?.user;
  return can('members.profile.edit_academic') || user?.role === 'Pembina' || user?.role === 'Admin';
});
const photoObjectUrl = ref(null);
const showCropModal = ref(false);
const cropImageUrl = ref(null);

const form = useForm({
  nama_lengkap: props.member?.nama_lengkap || '',
  tempat_lahir: props.member?.tempat_lahir || '',
  tanggal_lahir: props.member?.tanggal_lahir || '',
  jenis_kelamin: props.member?.jenis_kelamin || '',
  kelas: props.member?.kelas || '',
  tingkatan: props.member?.tingkatan || '',
  tahun_lulus: props.member?.tahun_lulus ?? null,
  status_aktif: props.member?.status_aktif || '',
  no_hp: props.member?.no_hp || '',
  foto: null,
  delete_foto: false,
});

const validationRules = {
  nama_lengkap: (val) => val?.trim() ? null : 'Nama lengkap wajib diisi',
  kelas: (val) => val?.trim() ? null : 'Kelas wajib diisi',
  tingkatan: (val) => ['Tamu', 'Calon', 'Bantara', 'Laksana', 'Alumni'].includes(val) ? null : 'Tingkatan tidak valid',
  status_aktif: (val) => ['Aktif', 'Non-Aktif', 'Alumni'].includes(val) ? null : 'Status aktif tidak valid',
  tahun_lulus: (val) => val === null || (val >= 2000 && val <= 2100) ? null : 'Tahun lulus harus antara 2000-2100',
  no_hp: (val) => !val || /^[0-9+\-\s]{10,15}$/.test(val) ? null : 'Format nomor HP tidak valid',
  tanggal_lahir: (val) => !val || !isNaN(Date.parse(val)) ? null : 'Tanggal lahir tidak valid',
  jenis_kelamin: (val) => !val || ['Laki-laki', 'Perempuan'].includes(val) ? null : 'Jenis kelamin tidak valid',
};

const validateForm = () => {
  const errors = {};
  let hasErrors = false;
  for (const [field, rule] of Object.entries(validationRules)) {
    const error = rule(form[field]);
    if (error) {
      errors[field] = error;
      hasErrors = true;
    }
  }
  form.errors = { ...form.errors, ...errors };
  return !hasErrors;
};

const handleSubmit = () => {
  if (!validateForm()) {
    toast.error('Mohon perbaiki kesalahan pada form');
    return;
  }

  form.patch('/profile', {
    onSuccess: () => {
      form.reset('foto');
      syncFormToMember();
      toast.success('Profil berhasil diperbarui');
    },
    onError: (errors) => {
      if (errors) {
        toast.error('Gagal memperbarui profil');
      }
    },
  });
};

const syncFormToMember = () => {
  if (member.value) {
    Object.assign(member.value, {
      nama_lengkap: form.nama_lengkap,
      tempat_lahir: form.tempat_lahir,
      tanggal_lahir: form.tanggal_lahir,
      jenis_kelamin: form.jenis_kelamin,
      kelas: form.kelas,
      tingkatan: form.tingkatan,
      tahun_lulus: form.tahun_lulus,
      status_aktif: form.status_aktif,
      no_hp: form.no_hp,
      user: {
        ...member.value.user,
        name: form.nama_lengkap,
        foto: form.delete_foto ? null : (photoObjectUrl.value || member.value.user?.foto),
      },
    });
  }
};

const photoUrl = computed(() => {
  if (form.foto) {
    if (photoObjectUrl.value) {
      URL.revokeObjectURL(photoObjectUrl.value);
    }
    photoObjectUrl.value = URL.createObjectURL(form.foto);
    return photoObjectUrl.value;
  }
  if (member.value?.user?.foto) {
    const foto = member.value.user.foto;
    if (foto.startsWith('data:')) {
      return foto;
    }
    // Old storage paths don't work on Vercel - show placeholder
    return null;
  }
  return null;
});

onUnmounted(() => {
  if (photoObjectUrl.value) {
    URL.revokeObjectURL(photoObjectUrl.value);
  }
});

const validateFile = (file) => {
  const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
  const maxSize = 2 * 1024 * 1024;
  if (!allowedTypes.includes(file.type)) return 'Format file harus JPEG, PNG, atau WebP';
  if (file.size > maxSize) return 'Ukuran file maksimal 2MB';
  return null;
};

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    const error = validateFile(file);
    if (error) {
      form.errors.foto = error;
      event.target.value = '';
      toast.error(error);
      return;
    }
    if (cropImageUrl.value) {
      URL.revokeObjectURL(cropImageUrl.value);
    }
    cropImageUrl.value = URL.createObjectURL(file);
    form.errors.foto = null;
    showCropModal.value = true;
    event.target.value = '';
  }
};

const handleCrop = (croppedFile) => {
  form.foto = croppedFile;
  form.delete_foto = false;
  form.errors.foto = null;
  if (cropImageUrl.value) {
    URL.revokeObjectURL(cropImageUrl.value);
    cropImageUrl.value = null;
  }
};

const closeCropModal = () => {
  showCropModal.value = false;
  if (cropImageUrl.value && !form.foto) {
    URL.revokeObjectURL(cropImageUrl.value);
    cropImageUrl.value = null;
  }
};

function formatDate(value) { return value ? new Date(value).toLocaleDateString('id-ID') : '-'; }

function printKTA() {
  const card = ktaCard.value?.$el;
  if (!card || printing.value) return;

  printing.value = true;

  waitForCardImages(card)
    .then(() => openPrintWindow(card.outerHTML))
    .catch(() => openPrintWindow(card.outerHTML))
    .finally(() => {
      printing.value = false;
    });
}

function waitForCardImages(card) {
  const images = Array.from(card.querySelectorAll('img'));
  return Promise.all(images.map((img) => (img.complete
    ? Promise.resolve()
    : new Promise((resolve) => {
      img.addEventListener('load', resolve, { once: true });
      img.addEventListener('error', resolve, { once: true });
    }))));
}

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, (char) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
  }[char]));
}

function openPrintWindow(cardHtml) {
  const memberName = escapeHtml(props.member?.nama_lengkap ?? 'Anggota');
  const html = `<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak KTA - ${memberName}</title>
  <style>${ktaCardCss}</style>
  <style>${printCss}</style>
</head>
<body>
  ${cardHtml}
  <script>
    document.querySelectorAll('img').forEach(function (img) {
      img.addEventListener('error', function () { img.style.display = 'none'; });
    });
  <\/script>
</body>
</html>`;

  const iframe = document.createElement('iframe');
  iframe.setAttribute('aria-hidden', 'true');
  iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
  document.body.appendChild(iframe);

  const win = iframe.contentWindow;
  win.document.open();
  win.document.write(html);
  win.document.close();

  setTimeout(() => {
    win.focus();
    win.print();
    setTimeout(() => iframe.remove(), 1000);
  }, 350);
}

function toggleKtaPreview() {
  showKtaPreview.value = !showKtaPreview.value;
}
</script>