<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
  title: { type: String, required: true },
  activePage: { type: String, required: true },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);

const navigation = [
  { label: 'Dashboard', href: () => route('dashboard'), icon: 'fa-house' },
  { label: 'Koleksi Buku', href: () => `${route('dashboard')}#catalog-section`, icon: 'fa-book' },
  { label: 'Rak Buku Saya', href: () => route('borrow.my-loans'), icon: 'fa-book-open' },
  { label: 'Riwayat Peminjaman', href: () => route('borrow.my-loans'), icon: 'fa-clock-rotate-left' },
  { label: 'Layanan', href: () => route('services'), icon: 'fa-layer-group', key: 'services' },
  { label: 'Bantuan', href: () => route('help'), icon: 'fa-circle-question', key: 'help' },
];

const activePage = computed(() => props.activePage);
</script>

<template>
  <Head :title="title" />

  <div class="min-h-screen bg-slate-50 text-slate-800">
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-72 flex-col border-r border-slate-200 bg-white lg:flex">
      <Link :href="route('dashboard')" class="flex h-20 items-center gap-3 border-b border-slate-100 px-6">
        <img src="/image/logo-smk.png" alt="Logo SKIE-Library" class="h-10 w-10 object-contain">
        <div>
          <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">SKIE-Library</p>
          <p class="text-sm font-extrabold text-slate-900">Portal Anggota</p>
        </div>
      </Link>

      <nav class="flex-1 space-y-1 overflow-y-auto p-4" aria-label="Navigasi dashboard">
        <p class="px-3 py-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Menu utama</p>
        <Link
          v-for="item in navigation"
          :key="item.label"
          :href="item.href()"
          class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition"
          :class="item.key === activePage ? 'bg-orange-50 text-orange-600' : 'text-slate-600 hover:bg-orange-50 hover:text-orange-600'"
        >
          <i class="w-5 text-center" :class="['fas', item.icon]" aria-hidden="true"></i>
          {{ item.label }}
        </Link>
      </nav>

      <Link :href="route('profile.edit')" class="flex items-center gap-3 border-t border-slate-100 p-4 transition hover:bg-orange-50">
        <img
          v-if="user?.profile_photo_url"
          :src="user.profile_photo_url"
          :alt="`Foto profil ${user.name}`"
          class="h-10 w-10 rounded-full border border-orange-100 object-cover"
        >
        <span v-else class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-100 text-sm font-black text-orange-700">
          {{ user?.name?.charAt(0)?.toUpperCase() || 'U' }}
        </span>
        <span class="min-w-0">
          <span class="block truncate text-sm font-bold text-slate-800">{{ user?.name }}</span>
          <span class="block text-xs text-slate-400">Kelola profil dan foto</span>
        </span>
      </Link>
    </aside>

    <div class="min-w-0 lg:pl-72">
      <header class="border-b border-slate-200 bg-white px-4 py-4 sm:px-8">
        <nav class="flex gap-2 overflow-x-auto whitespace-nowrap lg:hidden" aria-label="Navigasi dashboard">
          <Link
            v-for="item in navigation"
            :key="item.label"
            :href="item.href()"
            class="rounded-lg px-3 py-2 text-xs font-bold"
            :class="item.key === activePage ? 'bg-orange-100 text-orange-700' : 'text-slate-600 hover:bg-slate-100'"
          >
            {{ item.label }}
          </Link>
        </nav>
        <div class="hidden items-center justify-between lg:flex">
          <div>
            <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-600">Portal anggota</p>
            <h1 class="mt-1 text-xl font-black">{{ title }}</h1>
          </div>
          <Link :href="route('dashboard')" class="rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-orange-700">
            Kembali ke Dashboard
          </Link>
        </div>
      </header>

      <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8 lg:py-10">
        <div class="mb-8 lg:hidden">
          <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-600">Portal anggota</p>
          <h1 class="mt-1 text-2xl font-black">{{ title }}</h1>
        </div>
        <slot />
      </main>
    </div>
  </div>
</template>
