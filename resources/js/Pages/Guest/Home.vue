<template>
  <div ref="container" class="min-h-screen bg-hutan-800 font-sans text-krem-100 section-animate overflow-x-hidden flex flex-col">
    <!-- Particle Background -->
    <ParticleBackground
      :particle-count="isMobile ? 30 : 60"
      :colors="['#A7B92B', '#EDD330', '#6F9435', '#f0ead8']"
      :interactive="true && !prefersReducedMotion.value"
      :connection-distance="140"
      :mouse-influence="180"
      :reduced-motion="prefersReducedMotion.value"
      class="absolute inset-0"
    />

    <!-- Decorative Background Blobs -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
      <div class="absolute -top-24 -left-24 h-[500px] w-[500px] max-w-[85vw] rounded-full bg-gradient-to-br from-daun-400/10 via-daun-400/5 to-transparent blur-[120px] will-change-transform" data-parallax-bg></div>
      <div class="absolute -bottom-24 -right-24 h-[400px] w-[400px] max-w-[85vw] rounded-full bg-gradient-to-br from-emas-400/10 via-emas-400/5 to-transparent blur-[100px] will-change-transform"></div>
      <div class="guest-noise-overlay absolute inset-0 opacity-20" aria-hidden="true"></div>
    </div>

    <!-- Skip Link -->
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <main id="main-content" ref="scrollContainer" class="flex-1 overflow-y-auto mx-auto w-full max-w-[1400px] px-4 sm:px-6 lg:px-8 pt-20 sm:pt-28 lg:pt-40 pb-24 sm:pb-28 lg:pb-32" style="-webkit-overflow-scrolling: touch;">

      <!-- ========== HERO — Informasi inti ambalan, CTA primer ========== -->
      <section id="hero" class="relative pt-12 sm:pt-24 pb-16 sm:pb-32 overflow-hidden scroll-mt-20" data-parallax-hero>
        <div class="mx-auto max-w-3xl text-center z-10 relative">
          <ScrollReveal animation="fade-up" :delay="50">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-daun-500/40 bg-hutan-800/60 backdrop-blur-sm mb-6 sm:mb-8">
              <AppIcon name="sparkles" class="h-4 w-4 text-emas-400" />
              <span class="text-xs sm:text-sm font-black uppercase tracking-wider text-daun-400">Ekosistem Digital Kepramaraan Ambaran</span>
            </div>
          </ScrollReveal>

          <ScrollReveal animation="fade-up" :delay="150">
            <h1 class="text-5xl sm:text-6xl lg:text-8xl font-black tracking-tight text-transparent mb-6 sm:mb-10 leading-[1.02]" aria-level="1">
              <span class="guest-text-gradient block">{{ ambalanNama }}</span>
              <span class="relative inline-block guest-text-gradient-gold">Generasi Muda Berprestasi.</span>
            </h1>
          </ScrollReveal>

          <ScrollReveal animation="fade-up" :delay="250">
            <p class="mx-auto mt-4 sm:mt-8 max-w-2xl text-base sm:text-lg lg:text-xl leading-relaxed font-medium text-krem-300/90">
              Platform terpadu untuk anggota, pembina, pengurus, dan alumni Ambaran. Kelola SKU, presensi, kas, inventaris, dan kabar ambalan secara transparan dan efisien.
            </p>
          </ScrollReveal>

          <ScrollReveal animation="fade-up" :delay="350">
            <div class="mt-8 sm:mt-12 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
              <a
                href="/daftar"
                class="guest-focus-ring group relative isolate overflow-hidden rounded-[1.5rem] bg-gradient-to-r from-daun-400 via-emas-400 to-daun-400 px-8 sm:px-12 py-4 sm:py-5 text-base sm:text-lg font-black text-hutan-800 shadow-xl shadow-emas-400/30 transition-all duration-300 hover:scale-[1.03] hover:shadow-2xl hover:shadow-emas-400/50 active:scale-95 w-full sm:w-auto before:absolute before:inset-0 before:bg-white before:opacity-0 before:transition-opacity before:duration-300 hover:before:opacity-25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas-400"
              >
                <span class="relative z-10 flex items-center gap-1.5">
                  Bergabung Sekarang
                  <AppIcon name="arrowRight" class="h-4 w-4 sm:h-5 sm:w-5 transition group-hover:translate-x-1" />
                </span>
              </a>
              <a
                href="/login"
                class="guest-focus-ring rounded-[1.5rem] border-2 border-daun-500 bg-hutan-800/40 px-8 sm:px-12 py-4 sm:py-5 text-base sm:text-lg font-bold text-krem-300 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-emas-400 hover:bg-daun-500/20 hover:text-emas-400 hover:shadow-2xl hover:shadow-daun-500/30 active:scale-95 w-full sm:w-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas-400"
              >
                Masuk Portal
              </a>
            </div>
          </ScrollReveal>

          <!-- Info inti ambalan — gudep, pangkalan, tanggal berdiri -->
          <ScrollReveal animation="fade-up" :delay="450">
            <div class="mt-12 sm:mt-16 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 text-center sm:text-left">
              <div class="p-5 sm:p-7 rounded-[1.75rem] border border-daun-500/20 bg-hutan-800/40 backdrop-blur-lg shadow-xl shadow-black/30 group hover:border-daun-500/40 transition-all duration-300">
                <div class="h-10 w-10 rounded-xl bg-daun-500/20 flex items-center justify-center text-emas-400 mx-auto sm:mx-0 mb-4 sm:mb-3 group-hover:bg-daun-500/30 transition-colors">
                  <AppIcon name="badge" class="h-5 w-5" />
                </div>
                <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-lumut-400 block mb-1">Nomor Gudep</span>
                <span class="text-2xl sm:text-3xl font-black text-krem-100 tabular-nums">{{ ambalanGudep }}</span>
              </div>
              <div class="p-5 sm:p-7 rounded-[1.75rem] border border-daun-500/20 bg-hutan-800/40 backdrop-blur-lg shadow-xl shadow-black/30 group hover:border-daun-500/40 transition-all duration-300">
                <div class="h-10 w-10 rounded-xl bg-daun-500/20 flex items-center justify-center text-emas-400 mx-auto sm:mx-0 mb-4 sm:mb-3 group-hover:bg-daun-500/30 transition-colors">
                  <AppIcon name="map-pin" class="h-5 w-5" />
                </div>
                <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-lumut-400 block mb-1">Pangkalan</span>
                <span class="text-2xl sm:text-3xl font-black text-krem-100 break-words">{{ ambalanPangkalan }}</span>
              </div>
              <div class="p-5 sm:p-7 rounded-[1.75rem] border border-daun-500/20 bg-hutan-800/40 backdrop-blur-lg shadow-xl shadow-black/30 group hover:border-daun-500/40 transition-all duration-300">
                <div class="h-10 w-10 rounded-xl bg-daun-500/20 flex items-center justify-center text-emas-400 mx-auto sm:mx-0 mb-4 sm:mb-3 group-hover:bg-daun-500/30 transition-colors">
                  <AppIcon name="calendar" class="h-5 w-5" />
                </div>
                <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-lumut-400 block mb-1">Terdiri Sejak</span>
                <span class="text-2xl sm:text-3xl font-black text-krem-100 tabular-nums">{{ ambalanTanggalBerdiri }}</span>
              </div>
            </div>
          </ScrollReveal>

          <!-- Decorative hero glow -->
          <div class="absolute top-0 left-1/2 -translate-x-1/2 h-[600px] w-[600px] rounded-full bg-daun-400/10 blur-[120px] -z-10" aria-hidden="true"></div>
          <div class="absolute bottom-10 right-10 h-[400px] w-[400px] rounded-full bg-emas-400/10 blur-[120px] -z-10" aria-hidden="true"></div>
        </div>
      </section>

      <!-- ========== PROFIL AMBALAN — Nama, gudep, pangkalan, tanggal berdiri, alamat ========== -->
      <section id="profil" class="py-16 sm:py-24 lg:py-36 scroll-mt-20" aria-label="Profil ambalan">
        <div class="mx-auto max-w-6xl">
          <div class="mb-8 sm:mb-16 text-center">
            <ScrollReveal animation="fade-up">
              <h2 class="text-3xl sm:text-4xl font-extrabold text-transparent mb-3 sm:mb-6 guest-text-gradient">Profil Ambalan</h2>
            </ScrollReveal>
          </div>

          <div class="grid gap-10 sm:gap-16 lg:gap-24 md:grid-cols-2 items-start">
            <!-- Kartu informasi inti -->
            <div class="space-y-8 sm:space-y-12">
              <ScrollReveal animation="fade-left" :delay="50">
                <div class="p-6 sm:p-10 rounded-[2.5rem] border border-daun-500/30 bg-hutan-700/50 shadow-2xl shadow-daun-500/15 group hover:shadow-daun-500/20 transition-all duration-300">
                  <div class="flex items-center gap-4 sm:gap-5 mb-8">
                    <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-daun-400 to-emas-400 flex items-center justify-center shadow-lg shadow-daun-500/25">
                      <AppIcon name="info" class="h-7 w-7 text-hutan-800" />
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-krem-100 tracking-tight">Informasi Intis</h3>
                  </div>

                  <div class="space-y-6 sm:space-y-8">
                    <div class="flex items-start gap-5">
                      <div class="h-10 w-10 rounded-xl bg-daun-500/20 flex items-center justify-center text-emas-400 shrink-0 group-hover:scale-110 transition-transform">
                        <AppIcon name="map-pin" class="h-5 w-5" />
                      </div>
                      <div>
                        <p class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-lumut-400 block mb-1">Pangkalan</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-krem-100 break-words">{{ ambalanPangkalan }}</p>
                      </div>
                    </div>

                    <div class="flex items-start gap-5">
                      <div class="h-10 w-10 rounded-xl bg-daun-500/20 flex items-center justify-center text-emas-400 shrink-0 group-hover:scale-110 transition-transform">
                        <AppIcon name="badge" class="h-5 w-5" />
                      </div>
                      <div>
                        <p class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-lumut-400 block mb-1">Nomor Gudep</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-krem-100 tabular-nums">{{ ambalanGudep }}</p>
                      </div>
                    </div>

                    <div class="flex items-start gap-5">
                      <div class="h-10 w-10 rounded-xl bg-daun-500/20 flex items-center justify-center text-emas-400 shrink-0 group-hover:scale-110 transition-transform">
                        <AppIcon name="calendar" class="h-5 w-5" />
                      </div>
                      <div>
                        <p class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-lumut-400 block mb-1">Tanggal Berdiri</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-krem-100 tabular-nums">{{ ambalanTanggalBerdiri }}</p>
                      </div>
                    </div>

                    <div class="flex items-start gap-5">
                      <div class="h-10 w-10 rounded-xl bg-daun-500/20 flex items-center justify-center text-emas-400 shrink-0 group-hover:scale-110 transition-transform">
                        <AppIcon name="location" class="h-5 w-5" />
                      </div>
                      <div>
                        <p class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-lumut-400 block mb-1">Lokasi / Alamat</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-krem-100 break-words">{{ ambalanAlamat || '-' }}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </ScrollReveal>

              <!-- Deskripsi singkat -->
              <ScrollReveal animation="fade-left" :delay="150">
                <div class="p-6 sm:p-10 rounded-[2.5rem] border border-daun-500/30 bg-hutan-700/50 shadow-2xl shadow-daun-500/15">
                  <h4 class="text-lg sm:text-xl font-extrabold text-krem-100 mb-4 sm:mb-8">Tentang {{ ambalanNama }}</h4>
                  <p class="text-base sm:text-lg leading-relaxed font-medium text-krem-300/90">
                    {{ ambalanProfile || 'Ambalan ' + ambalanNama + ' adalah wadah pengembangan kepemudaan dan kepramaraan di ' + ambalanPangkalan + '. Dirikan jiwa kebersamaan, disiplin, dan prestasi bagi setiap anggotanya.' }}
                  </p>
                </div>
              </ScrollReveal>
            </div>

            <!-- Sambutan pembina -->
            <div class="relative rounded-[2.5rem] overflow-hidden border border-daun-500/30 bg-hutan-700/50 shadow-2xl shadow-daun-500/15 group">
              <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=1600')] bg-cover bg-center bg-no-repeat opacity-30 blend-mode-multiply group-hover:scale-105 transition-transform duration-700" aria-hidden="true"></div>
              <div class="absolute inset-0 bg-gradient-to-t from-hutan-800 via-hutan-800/70 to-transparent" aria-hidden="true"></div>
              <div class="relative p-8 sm:p-12 lg:p-20 text-center z-10">
                <ScrollReveal animation="fade-up">
                  <div class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full border border-daun-500/40 bg-daun-500/12 mb-8 inline-block">
                    <AppIcon name="profile" class="h-5 w-5 text-emas-400" />
                    <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-daun-400">Sambutan Pembina</span>
                  </div>
                </ScrollReveal>

                <ScrollReveal animation="fade-up" :delay="100">
                  <h2 class="text-3xl sm:text-4xl font-extrabold text-transparent mb-4 sm:mb-8 guest-text-gradient">
                    Sambutan dari Pembina {{ ambalanNama }}
                  </h2>
                </ScrollReveal>

                <ScrollReveal animation="fade-up" :delay="200">
                  <p class="mx-auto mt-2 sm:mt-6 max-w-2xl text-base sm:text-lg leading-relaxed font-medium text-krem-300/90">
                    {{ sambutanPembina || defaultSambutan }}
                  </p>
                </ScrollReveal>

                <ScrollReveal animation="fade-up" :delay="300">
                  <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-6 mt-10 sm:mt-14">
                    <button
                      type="button"
                      class="guest-focus-ring group relative isolate overflow-hidden rounded-[1.5rem] bg-gradient-to-r from-daun-400 via-emas-400 to-daun-400 px-8 sm:px-14 py-4 sm:py-5 text-base sm:text-lg font-black text-hutan-800 shadow-xl shadow-emas-400/30 transition-all duration-300 hover:scale-[1.03] hover:shadow-2xl hover:shadow-emas-400/50 active:scale-95 w-full sm:w-auto before:absolute before:inset-0 before:bg-white before:opacity-0 before:transition-opacity before:duration-300 hover:before:opacity-25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas-400"
                      @click="navigateTo('/daftar')"
                    >
                      <span class="relative z-10 flex items-center gap-1.5">
                        Daftar Anggota Baru
                        <AppIcon name="arrow-right" class="h-4 w-4 sm:h-5 sm:w-5 transition group-hover:translate-x-1" />
                      </span>
                    </button>
                    <button
                      type="button"
                      class="guest-focus-ring rounded-[1.5rem] border-2 border-daun-500/50 bg-hutan-800/40 px-8 sm:px-14 py-4 sm:py-5 text-base sm:text-lg font-bold text-krem-300 backdrop-blur-sm transition-all duration-300 hover:border-daun-500 hover:bg-daun-500/20 hover:text-emas-400 hover:-translate-y-1 active:scale-95 w-full sm:w-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas-400"
                      @click="navigateTo('/login')"
                    >
                      Masuk Portal
                    </button>
                  </div>
                </ScrollReveal>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ========== STATISTIK — Data asli ========== -->
      <section id="statistik" class="py-16 sm:py-24 lg:py-36 scroll-mt-20" aria-label="Statistik ambalan">
        <div class="mx-auto max-w-5xl">
          <div class="mb-8 sm:mb-16 text-center">
            <ScrollReveal animation="fade-up">
              <h2 class="text-3xl sm:text-4xl font-extrabold text-transparent mb-3 sm:mb-6 guest-text-gradient">Statistik Ambalan</h2>
            </ScrollReveal>
          </div>

          <div class="grid gap-8 sm:gap-10 lg:gap-12 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
            <StatsSection :stats-items="statsItems" :enable-repeat-animation="false" />
          </div>
        </div>
      </section>

      <!-- ========== FITUR — Layanan unggulan ========== -->
      <section id="fitur" class="py-16 sm:py-20 lg:py-28 bg-hutan-700/20 scroll-mt-20" aria-label="Layanan unggulan ambalan">
        <div class="mx-auto max-w-6xl">
          <div class="mb-8 sm:mb-12 text-center">
            <ScrollReveal animation="fade-up">
              <div class="inline-flex items-center gap-2 rounded-full border border-daun-500/40 bg-hutan-800/50 px-4 py-1.5 text-[10px] sm:text-xs font-black text-daun-400 inline-block mb-4 sm:mb-6 backdrop-blur-sm">
                <AppIcon name="layers" class="h-4 w-4" />
                Kapabilitas Sistem
              </div>
            </ScrollReveal>
            <ScrollReveal animation="fade-up" :delay="100">
              <h2 class="text-3xl sm:text-4xl font-extrabold text-transparent mb-3 sm:mb-5 guest-text-gradient">Layanan yang Tersedia</h2>
            </ScrollReveal>
          </div>

          <FeaturesSection :features="features" @feature-click="handleFeatureClick" section-id="fitur" :show-header="false" :asymmetrical="true" />
        </div>
      </section>

      <!-- ========== GALERI ========== -->
      <section id="galeri" class="py-16 sm:py-24 lg:py-36 scroll-mt-20" aria-label="Galeri kegiatan">
        <div class="mx-auto max-w-6xl">
          <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 sm:gap-6 mb-10 sm:mb-16">
            <div>
              <ScrollReveal animation="fade-up">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-transparent mb-3 sm:mb-6 guest-text-gradient">Dokumentasi Kegiatan</h2>
              </ScrollReveal>
            </div>
            <div class="text-right sm:text-left">
              <ScrollReveal animation="fade-up" :delay="100">
                <a href="/galeri" class="text-sm sm:text-base font-bold text-emas-400 hover:text-daun-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas-400 rounded group flex items-center gap-1">
                  Lihat Semua
                  <span class="transition-transform group-hover:translate-x-1">→</span>
                </a>
              </ScrollReveal>
            </div>
          </div>

          <GallerySection :gallery="guestStore.gallery" @gallery-item-click="handleGalleryItemClick" section-id="galeri" :show-header="false" />
        </div>
      </section>

      <!-- ========== PENGUMUMAN ========== -->
      <section id="pengumuman" class="py-16 sm:py-24 lg:py-36 scroll-mt-20" aria-label="Pengumuman terbaru">
        <div class="mx-auto max-w-6xl">
          <div class="mb-8 sm:mb-16 text-center">
            <ScrollReveal animation="fade-up">
              <h2 class="text-3xl sm:text-4xl font-extrabold text-transparent mb-3 sm:mb-6 guest-text-gradient">Pengumuman Terbaru</h2>
            </ScrollReveal>
          </div>

          <AnnouncementsSection :announcements="guestStore.announcements" :display-limit="6" section-id="pengumuman" :show-header="false" />
        </div>
      </section>

      <!-- ========== CTA ========== -->
      <section id="cta" class="py-24 sm:py-32 lg:py-40 relative overflow-hidden scroll-mt-20" aria-label="Akses cepat">
        <div class="relative mx-auto max-w-4xl rounded-[2.5rem] overflow-hidden border border-daun-500/40 shadow-2xl shadow-daun-500/20 p-8 sm:p-12 lg:p-20 text-center z-10 group">
          <!-- CTA background accent -->
          <div class="absolute top-0 right-0 h-32 w-32 rounded-full bg-daun-400/10 blur-[100px] -z-10 group-hover:bg-daun-400/20 transition-all duration-700" aria-hidden="true"></div>
          <div class="absolute bottom-0 left-0 h-32 w-32 rounded-full bg-emas-400/10 blur-[100px] -z-10 group-hover:bg-emas-400/20 transition-all duration-700" aria-hidden="true"></div>

          <ScrollReveal animation="fade-up">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-daun-500/40 bg-hutan-800/40 px-4 py-1.5 text-[10px] sm:text-xs font-black text-daun-400 inline-block mb-6 sm:mb-8 backdrop-blur-sm">
              <AppIcon name="sparkles" class="h-4 w-4 text-emas-400" />
              <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-daun-400">Siap Bergabung?</span>
            </div>
          </ScrollReveal>

          <ScrollReveal animation="fade-up" :delay="100">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-transparent mb-4 sm:mb-8 guest-text-gradient">Wujudkan Prestasimu bersama {{ ambalanNama }}</h2>
          </ScrollReveal>

          <ScrollReveal animation="fade-up" :delay="200">
            <p class="mx-auto mt-2 sm:mt-6 max-w-xl text-base sm:text-lg leading-relaxed font-medium text-krem-300/90 mb-8 sm:mb-12">
              Jadilah bagian dari generasi muda yang berakhlak, berdisiplin, dan siap berjasa.
            </p>
          </ScrollReveal>

          <ScrollReveal animation="fade-up" :delay="300">
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-6">
              <button
                type="button"
                class="guest-focus-ring group relative isolate overflow-hidden rounded-[1.5rem] bg-gradient-to-r from-daun-400 via-emas-400 to-daun-400 px-10 sm:px-16 py-5 sm:py-6 text-base sm:text-lg font-black text-hutan-800 shadow-xl shadow-emas-400/30 transition-all duration-300 hover:scale-[1.03] hover:shadow-2xl hover:shadow-emas-400/50 active:scale-95 w-full sm:w-auto before:absolute before:inset-0 before:bg-white before:opacity-0 before:transition-opacity before:duration-300 hover:before:opacity-25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emas-400"
                @click="navigateTo('/daftar')"
              >
                <span class="relative z-10 flex items-center gap-2">
                  Daftar Sekarang
                  <AppIcon name="arrow-right" class="h-5 w-5 sm:h-6 sm:w-6 transition group-hover:translate-x-1" />
                </span>
              </button>
            </div>
          </ScrollReveal>
        </div>
      </section>
    </main>

    <!-- Guest Footer — inside #app -->
    <GuestFooter :ambalan-nama="ambalanNama" :logo-url="logoUrl" />

    <!-- Newsletter -->
    <NewsletterSection :initial-email="newsletterEmail" @subscribe="handleNewsletterSubscribe" />

    <!-- Dismissed Offline Banner State -->
    <template v-if="offlineBannerDismissed">
      <!-- Banner is hidden, nothing to render -->
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { useGuestStore } from '@/Stores/guest';

// Section Components
import StatsSection from '@/Components/Guest/StatsSection.vue';
import FeaturesSection from '@/Components/Guest/FeaturesSection.vue';
import GallerySection from '@/Components/Guest/GallerySection.vue';
import AnnouncementsSection from '@/Components/Guest/AnnouncementsSection.vue';
import NewsletterSection from '@/Components/Guest/NewsletterSection.vue';
import GuestFooter from '@/Components/Guest/GuestFooter.vue';

// Shared Components
import AppIcon from '@/Components/AppIcon.vue';
import ScrollReveal from '@/Components/ScrollReveal.vue';
import ParticleBackground from '@/Components/ParticleBackground.vue';

const guestStore = useGuestStore();
const page = usePage();

const props = defineProps({
  announcements: { type: Array, default: () => [] },
  stats: { type: Object, default: () => ({ members: 0, alumni: 0 }) },
  sliderSlides: { type: Array, default: () => [] },
  gallery: { type: Array, default: () => [] },
});

// Refs
const container = ref(null);
const scrollContainer = ref(null);
const isMobile = ref(false);
const isOnline = ref(typeof navigator !== 'undefined' ? navigator.onLine : true);
const offlineBannerDismissed = ref(false);
const newsletterEmail = ref('');
const prefersReducedMotion = ref(
  typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches
);
let scrollHandler = null;
let revealObserver = null;
let onlineHandler = null;
let offlineHandler = null;
let motionMediaQuery = null;
let motionHandler = null;
let parallaxBg = null;

// Computed
const ambalanNama = computed(() => {
  return page.props?.ambalan?.nama || 'Ambalan Rimba Nusantara (AMBARA)';
});

const ambalanGudep = computed(() => {
  return page.props?.ambalan?.gudep || '03-055/03-056';
});

const ambalanPangkalan = computed(() => {
  return page.props?.ambalan?.pangkalan || 'UPT. SMAN 2 Maros';
});

const ambalanTanggalBerdiri = computed(() => {
  return page.props?.ambalan?.tanggal_berdiri || '31 Agustus 2008';
});

const ambalanAlamat = computed(() => page.props?.ambalan?.alamat || null);

const logoUrl = computed(() => {
  return page.props?.ambalan?.logo_url || '/images/Logo_Ambalan.png';
});

const sambutanPembina = computed(() => page.props?.ambalan?.sambutan_pembina || null);

const ambalanProfile = computed(() => page.props?.ambalan?.profil_singkat || null);

const defaultSambutan = computed(() => `Selamat datang di Ambalan ${ambalanNama.value}. Mari bersama-sama membina generasi muda yang berakhlak mulia, disiplin, dan siap berjasa melalui kegiatan kepramaraan.`);

const stats = computed(() => {
  return guestStore.stats.value ?? props.stats;
});

const statsItems = computed(() => [
  {
    label: 'Anggota Aktif',
    key: 'members',
    value: guestStore.stats.value?.members ?? props.stats.members,
    icon: 'members',
  },
  {
    label: 'Purna Ambalan',
    key: 'alumni',
    value: guestStore.stats.value?.alumni ?? props.stats.alumni,
    icon: 'alumni',
  },
]);

const features = [
  { iconName: 'sku', title: 'SKU Anggota', description: 'Pengelolaan Surat Keputusan Anggota secara digital, dari penerbitan hingga arsip.' },
  { iconName: 'attendance', title: 'Presensi Digital', description: 'Sistem kehadiran modern dengan QR Code dan pencatatan real-time.' },
  { iconName: 'wallet', title: 'Kas Ambalan', description: 'Pengelolaan keuangan ambalan dengan pencatatan pemasukan dan pengeluaran yang transparan.' },
  { iconName: 'inventory', title: 'Inventaris', description: 'Daftar barang ambalan lengkap dengan kondisi, lokasi, dan riwayat penggunaan.' },
  { iconName: 'dashboard', title: 'Pangkalan', description: 'Ringkasan visual aktivitas ambalan dalam satu pandangan.' },
  { iconName: 'profile', title: 'Profil Ambalan', description: 'Sejarah, visi, misi, dan struktur pengurus ambalan secara profesional.' },
];

// Helper Functions
function handleLogoError() {
  console.warn('[Guest/Home] Logo image failed to load, using fallback.');
}

function handleFeatureClick(feature) {
  console.log(`[Guest/Home] Feature clicked: ${feature.title}`);
}

function handleNewsletterSubscribe(email) {
  console.log(`[Guest/Home] Newsletter subscribed: ${email}`);
}

function handleGalleryItemClick(idx) {
  console.log(`[Guest/Home] Gallery item ${idx} clicked.`);
}

function navigateTo(path) {
  router.visit(path, { preserveScroll: false });
}

function dismissOfflineBanner() {
  offlineBannerDismissed.value = true;
}

function handleResize() {
  isMobile.value = window.innerWidth < 1024;
}

function setMetaTags() {
  const baseUrl = window.location.origin.replace(/\/+$/, '');
  const homeUrl = baseUrl + '/';
  const logoImg = baseUrl + '/images/Logo_Ambalan.png';
  const title = 'AMBARA — Sistem Digital Ambalan Rimba Nusantara';
  const description = 'Ekosistem digital kepramaraan: SKU, presensi, kas, inventaris, dan dashboard dalam satu platform untuk anggota Ambalan Rimba Nusantara (AMBARA).';

  document.title = title;

  const ensureTag = (selector, attr, attrValue) => {
    let tag = document.querySelector(selector);
    if (!tag) {
      tag = document.createElement('meta');
      tag.setAttribute(attr, attrValue);
      document.head.appendChild(tag);
    }
    return tag;
  };

  ensureTag('meta[name="description"]', 'name', 'description').setAttribute('content', description);
  ensureTag('meta[property="og:title"]', 'property', 'og:title').setAttribute('content', title);
  ensureTag('meta[property="og:description"]', 'property', 'og:description').setAttribute('content', description);
  ensureTag('meta[property="og:image"]', 'property', 'og:image').setAttribute('content', logoImg);
  ensureTag('meta[property="og:url"]', 'property', 'og:url').setAttribute('content', homeUrl);
  ensureTag('meta[name="twitter:card"]', 'name', 'twitter:card').setAttribute('content', 'summary_large_image');
  ensureTag('meta[name="twitter:title"]', 'name', 'twitter:title').setAttribute('content', title);
  ensureTag('meta[name="twitter:description"]', 'name', 'twitter:description').setAttribute('content', description);

  const canonicalSelector = 'link[rel="canonical"]';
  let canonical = document.querySelector(canonicalSelector);
  if (!canonical) {
    canonical = document.createElement('link');
    canonical.setAttribute('rel', 'canonical');
    document.head.appendChild(canonical);
  }
  canonical.setAttribute('href', homeUrl);

  let jsonLd = document.getElementById('guest-jsonld');
  if (!jsonLd) {
    jsonLd = document.createElement('script');
    jsonLd.id = 'guest-jsonld';
    jsonLd.type = 'application/ld+json';
    document.head.appendChild(jsonLd);
  }
  jsonLd.textContent = JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'Organization',
    name: 'Ambalan Rimba Nusantara (AMBARA)',
    url: homeUrl,
    logo: logoImg,
    description: description,
    address: { '@type': 'PostalAddress', addressLocality: 'Maros', addressRegion: 'Sulawesi Selatan', addressCountry: 'ID' },
  });
}

function handleScroll() {
  if (!scrollContainer.value) return;
  if (prefersReducedMotion.value) return;

  const scrollY = scrollContainer.value.scrollTop;
  if (parallaxBg) parallaxBg.style.transform = `translateY(${scrollY * 0.2}px)`;
}

function setupIntersectionObserver() {
  if (prefersReducedMotion.value) return;

  const observerOptions = { threshold: 0.1 };
  revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    },
    observerOptions
  );

  if (container.value) {
    container.value.querySelectorAll('[data-animate]').forEach((el) => revealObserver.observe(el));
  }
}

// Lifecycle
onMounted(() => {
  setMetaTags();
  handleResize();
  onlineHandler = () => { isOnline.value = true; };
  offlineHandler = () => { isOnline.value = false; };
  window.addEventListener('online', onlineHandler);
  window.addEventListener('offline', offlineHandler);

  if (props.announcements?.length || props.gallery?.length || props.sliderSlides?.length || props.stats) {
    guestStore.hydrate({
      ambalan: page.props?.ambalan ?? null,
      announcements: props.announcements,
      gallery: props.gallery,
      sliderSlides: props.sliderSlides,
      stats: props.stats,
    });
  }

  setupIntersectionObserver();
  parallaxBg = container.value?.querySelector('[data-parallax-bg]') ?? null;
  scrollHandler = handleScroll;
  scrollContainer.value?.addEventListener('scroll', scrollHandler, { passive: true });
  window.addEventListener('resize', handleResize, { passive: true });
  requestAnimationFrame(() => handleScroll());

  motionMediaQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  motionHandler = (e) => {
    prefersReducedMotion.value = e.matches;
  };
  motionMediaQuery.addEventListener('change', motionHandler);
});

onUnmounted(() => {
  scrollContainer.value?.removeEventListener('scroll', scrollHandler);
  window.removeEventListener('resize', handleResize);
  if (onlineHandler) window.removeEventListener('online', onlineHandler);
  if (offlineHandler) window.removeEventListener('offline', offlineHandler);
  revealObserver?.disconnect();
  document.documentElement.style.overflow = '';
  document.body.style.overflow = '';
  document.body.style.position = '';
  document.body.style.width = '';
  if (motionMediaQuery && motionHandler) {
    motionMediaQuery.removeEventListener('change', motionHandler);
  }
});
</script>

<style scoped>
.skip-link {
  position: absolute;
  top: -40px;
  left: 0;
  z-index: 100;
  padding: 8px 16px;
  background: var(--color-emas-400, #EDD330);
  color: var(--color-hutan-800, #263D26);
  font-weight: 900;
  text-decoration: none;
  border-radius: 0 0 0.5rem 0;
}
.skip-link:focus {
  top: 0;
}

.hide-scrollbar::-webkit-scrollbar {
  display: none;
}
.hide-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.guest-focus-ring {
  outline: none;
}
.guest-focus-ring:focus-visible {
  outline: 2px solid #EDD330;
  outline-offset: 2px;
}

.guest-text-gradient {
  background: linear-gradient(135deg, #f0ead8 0%, #d4dc9a 50%, #A7B92B 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.guest-text-gradient-gold {
  background: linear-gradient(135deg, #EDD330 0%, #A7B92B 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.guest-noise-overlay {
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.15'/%3E%3E/svg%3E");
}

/* Scrollable body container — hide scrollbar but keep scrollable */
#main-content {
  scrollbar-width: none;
}
#main-content::-webkit-scrollbar {
  display: none;
}

/* Mobile: tighter reveal timing */
@media (max-width: 639px) {
  .section-animate > * {
    animation-delay: 0.05s !important;
  }
}

/* Desktop: larger section padding */
@media (min-width: 1024px) {
  #main-content {
    padding-top: 5rem;
    padding-bottom: 8rem;
  }
  }
</style>
