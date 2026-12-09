<script setup>
import { Link } from '@inertiajs/vue3';
import UserDashboardPageLayout from '@/Components/UserDashboardPageLayout.vue';

const services = [
  {
    title: 'Koleksi Buku',
    description: 'Cari buku berdasarkan judul, penulis, atau kategori dari katalog anggota.',
    href: () => `${route('dashboard')}#catalog-section`,
    icon: '📚',
    action: 'Jelajahi katalog',
  },
  {
    title: 'Peminjaman Buku',
    description: 'Pilih buku yang tersedia untuk memulai proses peminjaman.',
    href: () => `${route('dashboard')}#catalog-section`,
    icon: '📖',
    action: 'Cari buku',
  },
  {
    title: 'Rak Buku Saya',
    description: 'Lihat buku yang sedang dipinjam dan status peminjaman Anda.',
    href: () => route('borrow.my-loans'),
    icon: '🗂️',
    action: 'Buka rak buku',
  },
  {
    title: 'Antrean Buku',
    description: 'Periksa antrean peminjaman buku yang sedang tidak tersedia.',
    href: () => route('queue.my-queue'),
    icon: '⏳',
    action: 'Lihat antrean',
  },
  {
    title: 'Pindai QR Buku',
    description: 'Gunakan pemindai untuk menemukan buku dan mengajukan peminjaman.',
    href: () => route('scan-borrow.index'),
    icon: '🔎',
    action: 'Buka pemindai',
  },
];
</script>

<template>
  <UserDashboardPageLayout title="Layanan Perpustakaan" active-page="services">
    <section class="mb-8 rounded-3xl bg-gradient-to-br from-orange-600 to-amber-500 p-7 text-white shadow-lg shadow-orange-900/10 sm:p-10">
      <p class="text-xs font-black uppercase tracking-[0.2em] text-orange-100">Layanan anggota</p>
      <h2 class="mt-3 max-w-2xl text-2xl font-black sm:text-3xl">Semua kebutuhan membaca dalam satu tempat.</h2>
      <p class="mt-3 max-w-2xl text-sm leading-6 text-orange-50">
        Jelajahi katalog, kelola peminjaman, dan gunakan layanan perpustakaan melalui akun Anda.
      </p>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Daftar layanan">
      <article
        v-for="service in services"
        :key="service.title"
        class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
      >
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-2xl" aria-hidden="true">
          {{ service.icon }}
        </div>
        <h3 class="mt-5 text-lg font-black">{{ service.title }}</h3>
        <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">{{ service.description }}</p>
        <Link :href="service.href()" class="mt-5 inline-flex items-center gap-2 text-sm font-black text-orange-600 hover:text-orange-700">
          {{ service.action }} <span aria-hidden="true">→</span>
        </Link>
      </article>
    </section>
  </UserDashboardPageLayout>
</template>
