<template>
  <main class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-8">
      <header class="flex flex-wrap items-center justify-between gap-4">
        <Link :href="route('repository-works.index')" class="inline-flex items-center gap-2 text-sm font-bold text-orange-700 hover:text-orange-800 dark:text-orange-300">
          <span aria-hidden="true">←</span> Kembali ke repositori
        </Link>
        <button type="button" @click="toggleTheme" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-sm dark:border-slate-700 dark:bg-slate-900">
          {{ theme === 'dark' ? '☀️ Mode terang' : '🌙 Mode gelap' }}
        </button>
      </header>

      <div class="mt-8 grid gap-8 lg:grid-cols-[350px_minmax(0,1fr)]">
        <aside class="h-fit overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
          <div class="bg-orange-600 p-6">
            <img :src="work.cover_url || fallbackCover" :alt="`Cover ${work.title}`" class="mx-auto aspect-[2/3] w-full max-w-[270px] rounded-2xl bg-orange-50 object-cover shadow-2xl">
          </div>
          <div class="p-6">
            <span class="rounded-full bg-orange-50 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-orange-700 dark:bg-orange-950/50 dark:text-orange-300">{{ work.genre }}</span>
            <h1 class="mt-4 text-2xl font-black leading-tight">{{ work.title }}</h1>
            <p class="mt-2 text-sm font-semibold text-slate-500 dark:text-slate-400">{{ work.author_name }}</p>
            <div class="mt-5 flex items-center gap-2">
              <span class="text-lg font-black text-amber-500">★ {{ Number(work.ratings_avg_rating || 0).toFixed(1) }}</span>
              <span class="text-xs text-slate-400">({{ work.ratings_count || 0 }} rating)</span>
            </div>
            <a
              :href="readUrl"
              target="_blank"
              rel="noopener"
              class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-orange-600 px-5 py-3.5 text-sm font-black text-white shadow-lg shadow-orange-600/20 transition hover:bg-orange-700"
            >
              Baca PDF <span aria-hidden="true">↗</span>
            </a>
          </div>
        </aside>

        <section class="space-y-7">
          <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <p class="text-xs font-black uppercase tracking-[0.18em] text-orange-600 dark:text-orange-400">Informasi karya</p>
            <h2 class="mt-2 text-2xl font-black">Tentang karya ini</h2>
            <div class="mt-6 grid gap-5 border-t border-slate-100 pt-6 sm:grid-cols-2 dark:border-slate-800">
              <div>
                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Pengarang</p>
                <p class="mt-1 font-bold">{{ work.author_name }}</p>
              </div>
              <div>
                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Genre</p>
                <p class="mt-1 font-bold capitalize">{{ work.genre }}</p>
              </div>
              <div>
                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Diterbitkan</p>
                <p class="mt-1 font-bold">{{ formatDate(work.reviewed_at || work.created_at) }}</p>
              </div>
              <div>
                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Status</p>
                <p class="mt-1 font-bold text-emerald-600 dark:text-emerald-400">Published</p>
              </div>
            </div>
            <div v-for="event in work.winning_events" :key="event.id" class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-black text-amber-800 dark:border-amber-900 dark:bg-amber-950/30 dark:text-amber-200">
              🏆 Pemenang event “{{ event.title }}”
            </div>
          </article>

          <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
              <div>
                <p class="text-xs font-black uppercase tracking-[0.18em] text-orange-600 dark:text-orange-400">Ulasan pembaca</p>
                <h2 class="mt-2 text-2xl font-black">Beri rating karya</h2>
              </div>
              <span class="text-sm font-bold text-amber-500">★ {{ Number(work.ratings_avg_rating || 0).toFixed(1) }} <span class="text-xs font-medium text-slate-400">/ 5</span></span>
            </div>

            <div v-if="!isOwner" class="mt-6 rounded-2xl bg-slate-50 p-5 dark:bg-slate-950">
              <form class="space-y-4" @submit.prevent="submitRating">
                <div>
                  <label class="mb-2 block text-sm font-bold">Penilaian Anda</label>
                  <div class="flex items-center gap-1">
                    <button
                      v-for="star in 5"
                      :key="star"
                      type="button"
                      class="rounded-lg p-1 text-3xl leading-none transition hover:bg-amber-100 dark:hover:bg-amber-950"
                      :class="star <= ratingForm.rating ? 'text-amber-400' : 'text-slate-300 dark:text-slate-700'"
                      :aria-label="`${star} bintang`"
                      @click="ratingForm.rating = star"
                    >★</button>
                    <span class="ml-2 text-xs font-bold text-slate-500">{{ ratingForm.rating }} / 5</span>
                  </div>
                  <p v-if="ratingForm.errors.rating" class="mt-1 text-xs font-semibold text-rose-600">{{ ratingForm.errors.rating }}</p>
                </div>
                <div>
                  <label for="work-rating-comment" class="mb-2 block text-sm font-bold">Komentar <span class="font-normal text-slate-400">(opsional)</span></label>
                  <textarea id="work-rating-comment" v-model="ratingForm.comment" rows="3" maxlength="1500" class="w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-700 dark:bg-slate-900" placeholder="Bagikan pendapat tentang karya ini..." />
                  <p v-if="ratingForm.errors.comment" class="mt-1 text-xs font-semibold text-rose-600">{{ ratingForm.errors.comment }}</p>
                </div>
                <button type="submit" :disabled="ratingForm.processing" class="rounded-xl bg-orange-600 px-5 py-3 text-sm font-black text-white transition hover:bg-orange-700 disabled:opacity-50">
                  {{ ratingForm.processing ? 'Menyimpan...' : (existingRating ? 'Perbarui rating' : 'Kirim rating') }}
                </button>
              </form>
            </div>
            <p v-else class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-950 dark:text-slate-400">
              Anda adalah pengarang karya ini. Rating diberikan oleh pembaca lain.
            </p>

            <div class="mt-7 space-y-4">
              <div v-for="rating in ratings" :key="rating.id" class="rounded-2xl border border-slate-100 p-4 dark:border-slate-800">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <p class="font-black">{{ rating.user_name }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ formatDate(rating.created_at) }}</p>
                  </div>
                  <span class="shrink-0 font-black text-amber-500">★ {{ rating.rating }}/5</span>
                </div>
                <p v-if="rating.comment" class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ rating.comment }}</p>
              </div>
              <p v-if="ratings.length === 0" class="text-sm italic text-slate-400">Belum ada rating. Jadilah yang pertama memberi penilaian.</p>
            </div>
          </article>
        </section>
      </div>
    </div>
  </main>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { useAppSettings } from '@/Utils/useAppSettings';

const props = defineProps({
  work: { type: Object, required: true },
  ratings: { type: Array, default: () => [] },
  existingRating: { type: Object, default: null },
  isOwner: { type: Boolean, default: false },
  readUrl: { type: String, required: true },
});

const { theme, toggleTheme } = useAppSettings();
const ratingForm = useForm({
  rating: props.existingRating?.rating || 5,
  comment: props.existingRating?.comment || '',
});
const fallbackCover = `https://placehold.co/400x600/E67E22/white?text=${encodeURIComponent(props.work.title || 'Karya')}`;

function submitRating() {
  ratingForm.post(route('repository-works.ratings.store', props.work.id), {
    preserveScroll: true,
    onSuccess: () => Swal.fire({
      title: 'Rating tersimpan',
      text: 'Terima kasih sudah memberikan penilaian.',
      icon: 'success',
      confirmButtonColor: '#ea580c',
    }),
  });
}

function formatDate(value) {
  return value ? new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(new Date(value)) : '-';
}
</script>
