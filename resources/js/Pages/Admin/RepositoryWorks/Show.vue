<template>
  <AdminLayout>
    <template #header>
      <div>
        <h1 class="text-sm font-black text-slate-900 dark:text-white">Tinjau Karya</h1>
        <p class="text-[10px] font-semibold text-slate-400">{{ work.title }}</p>
      </div>
    </template>

    <div class="mx-auto max-w-5xl space-y-6">
      <Link :href="route('admin.repository-works.index')" class="inline-flex items-center gap-2 text-sm font-bold text-orange-700 hover:underline dark:text-orange-300">
        ← Kembali ke daftar karya
      </Link>

      <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
        <aside class="h-fit overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
          <div class="bg-orange-600 p-5">
            <img :src="work.cover_url || fallbackCover" :alt="`Cover ${work.title}`" class="mx-auto aspect-[2/3] w-full max-w-[230px] rounded-xl bg-orange-50 object-cover shadow-xl">
          </div>
          <div class="p-5">
            <p class="text-xs font-black uppercase tracking-wider text-orange-600">{{ work.genre }}</p>
            <h2 class="mt-2 text-xl font-black">{{ work.title }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ work.author_name }}</p>
            <span class="mt-4 inline-flex rounded-full px-3 py-1 text-[10px] font-black uppercase" :class="statusClass(work.status)">{{ statusLabel(work.status) }}</span>
          </div>
        </aside>

        <section class="space-y-6">
          <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-wrap items-start justify-between gap-4">
              <div>
                <p class="text-xs font-black uppercase tracking-[0.18em] text-orange-600">Informasi pengajuan</p>
                <h1 class="mt-2 text-2xl font-black">{{ work.title }}</h1>
                <p class="mt-1 text-sm text-slate-500">Diajukan oleh {{ work.user?.name }} ({{ work.user?.email }})</p>
              </div>
              <a :href="readUrl" target="_blank" rel="noopener" class="rounded-xl bg-slate-900 px-4 py-3 text-sm font-black text-white transition hover:bg-slate-700 dark:bg-orange-600 dark:hover:bg-orange-700">
                Buka PDF ↗
              </a>
            </div>
            <dl class="mt-6 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2 dark:border-slate-800">
              <div>
                <dt class="text-[10px] font-black uppercase tracking-wider text-slate-400">Genre</dt>
                <dd class="mt-1 font-bold capitalize">{{ work.genre }}</dd>
              </div>
              <div>
                <dt class="text-[10px] font-black uppercase tracking-wider text-slate-400">Tanggal pengajuan</dt>
                <dd class="mt-1 font-bold">{{ formatDate(work.created_at) }}</dd>
              </div>
              <div v-if="work.reviewed_at">
                <dt class="text-[10px] font-black uppercase tracking-wider text-slate-400">Ditinjau</dt>
                <dd class="mt-1 font-bold">{{ work.reviewer?.name || 'Admin' }} · {{ formatDate(work.reviewed_at) }}</dd>
              </div>
              <div v-if="work.rejection_reason" class="sm:col-span-2">
                <dt class="text-[10px] font-black uppercase tracking-wider text-slate-400">Alasan penolakan</dt>
                <dd class="mt-1 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-950/30 dark:text-rose-300">{{ work.rejection_reason }}</dd>
              </div>
            </dl>
          </article>

          <article v-if="work.status === 'pending'" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-black">Keputusan admin</h2>
            <p class="mt-1 text-sm text-slate-500">Setujui karya untuk menerbitkannya atau tolak dengan catatan untuk pemilik.</p>
            <form class="mt-5 space-y-4" @submit.prevent="rejectWork">
              <div>
                <label for="rejection-reason" class="mb-2 block text-sm font-bold">Catatan penolakan <span class="font-normal text-slate-400">(opsional)</span></label>
                <textarea id="rejection-reason" v-model="rejection.rejection_reason" rows="3" maxlength="1000" class="w-full rounded-xl border-slate-200 text-sm dark:border-slate-700 dark:bg-slate-950" placeholder="Jelaskan perbaikan yang diperlukan..."></textarea>
                <p v-if="rejection.errors.rejection_reason" class="mt-1 text-xs font-semibold text-rose-600">{{ rejection.errors.rejection_reason }}</p>
              </div>
              <div class="flex flex-wrap gap-3">
                <button type="button" :disabled="processing" @click="approveWork" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-black text-white transition hover:bg-emerald-700 disabled:opacity-50">
                  {{ processing ? 'Memproses...' : 'Terbitkan karya' }}
                </button>
                <button type="submit" :disabled="processing" class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-black text-rose-700 transition hover:bg-rose-100 disabled:opacity-50 dark:border-rose-900 dark:bg-rose-950/30 dark:text-rose-300">
                  Tolak karya
                </button>
              </div>
            </form>
          </article>

          <p v-else class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
            Karya ini sudah ditinjau. Keputusan: <strong>{{ statusLabel(work.status) }}</strong>.
          </p>
        </section>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  work: { type: Object, required: true },
  readUrl: { type: String, required: true },
});

const rejection = useForm({ rejection_reason: '' });
const processing = computed(() => rejection.processing);
const fallbackCover = `https://placehold.co/400x600/E67E22/white?text=${encodeURIComponent(props.work.title || 'Karya')}`;

function approveWork() {
  router.post(route('admin.repository-works.approve', props.work.id), {}, { preserveScroll: true });
}

function rejectWork() {
  rejection.post(route('admin.repository-works.reject', props.work.id), { preserveScroll: true });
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
</script>
