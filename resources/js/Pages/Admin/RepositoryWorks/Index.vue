<template>
  <AdminLayout>
    <template #header>
      <div>
        <h1 class="text-sm font-black text-slate-900 dark:text-white">Repositori Karya</h1>
        <p class="text-[10px] font-semibold text-slate-400">Tinjau karya anggota</p>
      </div>
    </template>

    <div class="mx-auto max-w-7xl space-y-7">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <p class="text-xs font-black uppercase tracking-[0.18em] text-orange-600">Moderasi konten</p>
          <h2 class="mt-1 text-3xl font-black tracking-tight text-slate-900 dark:text-white">Repositori Karya</h2>
          <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Periksa detail dan PDF sebelum menerbitkan karya.</p>
        </div>
        <div class="flex flex-wrap gap-2">
          <button
            v-for="tab in tabs"
            :key="tab.value"
            type="button"
            @click="filterBy(tab.value)"
            class="rounded-xl px-4 py-2.5 text-xs font-black transition"
            :class="status === tab.value ? 'bg-orange-600 text-white shadow-md shadow-orange-600/20' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-orange-700 dark:bg-slate-900 dark:text-slate-300 dark:ring-slate-700'"
          >
            {{ tab.label }}
          </button>
        </div>
      </div>

      <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <article v-for="work in works.data" :key="work.id" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
          <div class="flex gap-4 p-5">
            <img :src="work.cover_url || fallbackCover(work.title)" :alt="`Cover ${work.title}`" class="h-32 w-24 shrink-0 rounded-xl bg-orange-50 object-cover dark:bg-slate-800">
            <div class="min-w-0 flex-1">
              <span class="rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-wide" :class="statusClass(work.status)">{{ statusLabel(work.status) }}</span>
              <h3 class="mt-3 line-clamp-2 font-black text-slate-900 dark:text-white">{{ work.title }}</h3>
              <p class="mt-1 truncate text-sm text-slate-500 dark:text-slate-400">{{ work.author_name }}</p>
              <p class="mt-2 text-[10px] font-bold uppercase tracking-wider text-orange-600">{{ work.genre }}</p>
            </div>
          </div>
          <div class="flex items-center justify-between border-t border-slate-100 px-5 py-3 dark:border-slate-800">
            <span class="text-[11px] text-slate-400">{{ work.user?.name }} · {{ formatDate(work.created_at) }}</span>
            <Link :href="route('admin.repository-works.show', work.id)" class="text-xs font-black text-orange-700 hover:underline dark:text-orange-300">Lihat detail →</Link>
          </div>
        </article>
        <div v-if="works.data.length === 0" class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">
          Tidak ada karya dengan status ini.
        </div>
      </div>

      <nav v-if="works.links?.length > 3" class="flex flex-wrap justify-center gap-2" aria-label="Navigasi daftar karya">
        <Link
          v-for="link in works.links"
          :key="link.label"
          :href="link.url || '#'"
          class="rounded-lg border px-3 py-2 text-xs font-bold transition"
          :class="link.active ? 'border-orange-600 bg-orange-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-orange-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'"
          v-html="link.label"
        />
      </nav>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({
  works: { type: Object, required: true },
  status: { type: String, default: 'pending' },
});

const tabs = [
  { value: 'pending', label: 'Pending' },
  { value: 'published', label: 'Published' },
  { value: 'rejected', label: 'Rejected' },
  { value: 'all', label: 'Semua' },
];

function filterBy(status) {
  router.get(route('admin.repository-works.index'), { status }, { preserveState: true, replace: true });
}

function statusLabel(status) {
  return { pending: 'Pending', published: 'Published', rejected: 'Rejected' }[status] || status;
}

function statusClass(status) {
  return {
    pending: 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300',
    published: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300',
    rejected: 'bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300',
  }[status] || 'bg-slate-100 text-slate-600';
}

function formatDate(value) {
  return value ? new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(new Date(value)) : '-';
}

function fallbackCover(title) {
  return `https://placehold.co/400x600/E67E22/white?text=${encodeURIComponent(title || 'Karya')}`;
}
</script>
