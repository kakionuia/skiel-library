<script setup>
import { Link } from '@inertiajs/vue3';
import UserDashboardPageLayout from '@/Components/UserDashboardPageLayout.vue';

const questions = [
  {
    question: 'Bagaimana cara mencari buku?',
    answer: 'Buka Koleksi Buku dari menu dashboard. Gunakan kolom pencarian atau pilih kategori untuk menyaring katalog.',
  },
  {
    question: 'Bagaimana cara meminjam buku?',
    answer: 'Pilih buku dari katalog dan ikuti petunjuk peminjaman pada halaman detailnya. Ketersediaan buku ditampilkan di halaman tersebut.',
  },
  {
    question: 'Di mana saya bisa melihat status peminjaman?',
    answer: 'Buka Rak Buku Saya untuk melihat buku yang sedang dipinjam, lalu buka Riwayat Peminjaman untuk aktivitas sebelumnya.',
  },
  {
    question: 'Apa yang bisa dilakukan jika buku sedang tidak tersedia?',
    answer: 'Anda dapat melihat atau bergabung dengan antrean buku melalui menu Antrean Buku pada dashboard.',
  },
];
</script>

<template>
  <UserDashboardPageLayout title="Pusat Bantuan" active-page="help">
    <section class="mb-8 rounded-3xl border border-orange-100 bg-white p-7 shadow-sm sm:p-10">
      <p class="text-xs font-black uppercase tracking-[0.2em] text-orange-600">Bantuan anggota</p>
      <h2 class="mt-3 text-2xl font-black sm:text-3xl">Ada yang ingin ditanyakan?</h2>
      <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
        Temukan jawaban singkat tentang penggunaan katalog dan layanan peminjaman di bawah ini.
      </p>
    </section>

    <section class="space-y-3" aria-label="Pertanyaan umum">
      <details
        v-for="item in questions"
        :key="item.question"
        class="group rounded-2xl border border-slate-200 bg-white p-5 open:border-orange-200 open:shadow-sm"
      >
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-800">
          {{ item.question }}
          <span class="text-xl font-normal text-orange-600 transition group-open:rotate-45" aria-hidden="true">+</span>
        </summary>
        <p class="mt-3 max-w-3xl text-sm leading-6 text-slate-500">{{ item.answer }}</p>
      </details>
    </section>

    <section class="mt-8 flex flex-col gap-4 rounded-2xl bg-orange-50 p-6 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h3 class="font-black text-slate-900">Belum menemukan jawaban?</h3>
        <p class="mt-1 text-sm text-slate-600">Kirim pertanyaan atau masukan kepada tim perpustakaan.</p>
      </div>
      <Link :href="route('feedback.show')" class="shrink-0 rounded-xl bg-orange-600 px-5 py-3 text-center text-sm font-black text-white transition hover:bg-orange-700">
        Hubungi Perpustakaan
      </Link>
    </section>
  </UserDashboardPageLayout>
</template>
