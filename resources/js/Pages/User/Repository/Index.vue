<template>
  <div class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 lg:grid lg:grid-cols-[290px_minmax(0,1fr)]">
    <aside class="bg-orange-600 px-6 py-8 text-white lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto">
      <Link :href="route('home')" class="inline-flex items-center gap-2 text-sm font-bold text-orange-50 transition hover:text-white">
        <span aria-hidden="true">←</span> Kembali ke Welcome
      </Link>

      <div class="mt-10">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-orange-200">SKIE-Library</p>
        <h1 class="mt-2 text-3xl font-black leading-tight">Repositori Karya</h1>
        <p class="mt-3 text-sm leading-6 text-orange-100">Jelajahi dan bagikan karya tulis dari komunitas sekolah.</p>
      </div>

      <form class="mt-8" @submit.prevent="applyFilters">
        <label for="work-search" class="mb-2 block text-xs font-bold uppercase tracking-wider text-orange-100">Cari karya</label>
        <div class="flex rounded-xl bg-white p-1.5 shadow-lg shadow-orange-900/10">
          <input
            id="work-search"
            v-model="search"
            type="search"
            placeholder="Judul atau pengarang"
            class="min-w-0 flex-1 border-0 bg-transparent px-3 py-2 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-0"
          >
          <button type="submit" class="rounded-lg bg-orange-100 px-3 text-orange-800 transition hover:bg-white" aria-label="Cari">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="7" stroke-width="2"/>
              <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
            </svg>
          </button>
        </div>
      </form>

      <div class="mt-8">
        <h2 class="text-xs font-black uppercase tracking-wider text-orange-100">Genre</h2>
        <div class="mt-3 flex flex-wrap gap-2 lg:flex-col">
          <button
            v-for="genre in genreOptions"
            :key="genre.value"
            type="button"
            @click="selectGenre(genre.value)"
            class="rounded-xl px-4 py-2.5 text-left text-sm font-bold transition"
            :class="selectedGenre === genre.value ? 'bg-white text-orange-700 shadow-md' : 'bg-orange-700/40 text-orange-50 hover:bg-orange-500'"
          >
            {{ genre.label }}
          </button>
        </div>
      </div>

      <div class="mt-10 border-t border-orange-400/70 pt-5 text-xs leading-5 text-orange-100">
        Karya yang diajukan akan ditinjau admin sebelum tampil di repositori.
      </div>
    </aside>

    <main class="min-w-0 px-4 py-6 sm:px-8 lg:px-12 lg:py-10">
      <header class="flex flex-col gap-5 border-b border-slate-200 pb-6 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="text-xs font-black uppercase tracking-[0.18em] text-orange-600 dark:text-orange-400">Karya tulis komunitas</p>
          <h2 class="mt-1 text-2xl font-black tracking-tight sm:text-3xl">Temukan bacaan berikutnya</h2>
        </div>
        <div class="flex flex-wrap items-center gap-3">
          <button
            type="button"
            @click="handleAddWork"
            class="inline-flex items-center gap-2 rounded-xl bg-orange-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-orange-600/20 transition hover:bg-orange-700"
          >
            <span class="text-lg leading-none">+</span> Tambah Karya
          </button>
        </div>
      </header>

      <section v-if="!user" class="mx-auto mt-12 max-w-2xl rounded-3xl border border-orange-100 bg-white p-8 text-center shadow-xl shadow-orange-950/5 dark:border-slate-800 dark:bg-slate-900 sm:p-12">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-100 text-3xl dark:bg-orange-950/50">📚</div>
        <h2 class="mt-6 text-2xl font-black">Masuk untuk membuka repositori</h2>
        <p class="mx-auto mt-3 max-w-lg text-sm leading-6 text-slate-500 dark:text-slate-400">
          Login atau buat akun terlebih dahulu untuk melihat karya yang telah terbit, membaca PDF, dan mengajukan karya sendiri.
        </p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
          <Link :href="route('login')" class="rounded-xl bg-orange-600 px-6 py-3 text-sm font-black text-white transition hover:bg-orange-700">Login</Link>
          <Link :href="route('register')" class="rounded-xl border border-orange-200 px-6 py-3 text-sm font-black text-orange-700 transition hover:bg-orange-50 dark:border-orange-900 dark:text-orange-300 dark:hover:bg-orange-950/40">Buat akun</Link>
        </div>
      </section>

      <template v-else>
        <section class="mt-8">
          <div class="mb-4 flex items-end justify-between gap-4">
            <div>
              <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-600 dark:text-orange-400">Area pribadi</p>
              <h2 class="mt-1 text-xl font-black">Karya saya</h2>
            </div>
            <span class="text-xs font-semibold text-slate-400">{{ myWorks.length }} pengajuan</span>
          </div>

          <div v-if="myWorks.length" class="grid gap-4 xl:grid-cols-2">
            <article v-for="work in myWorks" :key="work.id" class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
              <img
                :src="work.cover_url || fallbackCover(work.title)"
                :alt="`Cover ${work.title}`"
                class="h-32 w-24 shrink-0 rounded-xl bg-orange-50 object-cover dark:bg-slate-800"
              >
              <div class="flex min-w-0 flex-1 flex-col">
                <div class="flex items-start justify-between gap-3">
                  <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-orange-600 dark:text-orange-400">{{ work.genre }}</p>
                    <h3 class="mt-1 line-clamp-2 font-black">{{ work.title }}</h3>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ work.author_name }}</p>
                  </div>
                  <span class="shrink-0 rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-wide" :class="statusClass(work.status)">
                    {{ statusLabel(work.status) }}
                  </span>
                </div>
                <p v-if="work.status === 'rejected' && work.rejection_reason" class="mt-3 line-clamp-2 text-xs leading-5 text-rose-600 dark:text-rose-300">
                  Catatan admin: {{ work.rejection_reason }}
                </p>
                <div v-if="work.winning_events?.length" class="mt-2 text-xs font-bold text-amber-700 dark:text-amber-300">
                  Pemenang event “{{ work.winning_events[0].title }}”
                </div>
                <div class="mt-auto flex flex-wrap items-center gap-3 pt-3">
                  <Link v-if="work.status === 'published'" :href="route('repository-works.show', work.id)" class="text-xs font-black text-orange-700 hover:underline dark:text-orange-300">
                    Lihat detail
                  </Link>
                  <button
                    v-if="work.status === 'rejected'"
                    type="button"
                    @click="discardWork(work)"
                    class="text-xs font-black text-rose-600 hover:underline dark:text-rose-300"
                  >
                    Buang pengajuan
                  </button>
                </div>
              </div>
            </article>
          </div>
          <div v-else class="rounded-2xl border border-dashed border-slate-300 bg-white/70 px-6 py-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-400">
            Belum ada karya yang diajukan.
          </div>
          <p v-if="user.role !== 'anggota' || user.status !== 'approved'" class="mt-3 text-xs text-slate-500 dark:text-slate-400">
            Akun anggota yang telah disetujui dapat mengajukan karya.
          </p>
        </section>

        <section class="mt-12">
          <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
              <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-600 dark:text-orange-400">Telah diterbitkan</p>
              <h2 class="mt-1 text-xl font-black">Karya dari anggota lainnya</h2>
            </div>
            <span class="text-xs font-semibold text-slate-400">{{ works.total || works.data.length }} karya</span>
          </div>

          <div v-if="works.data.length" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <article v-for="work in works.data" :key="work.id" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
              <Link :href="route('repository-works.show', work.id)" class="block">
                <img
                  :src="work.cover_url || fallbackCover(work.title)"
                  :alt="`Cover ${work.title}`"
                  class="h-56 w-full bg-orange-50 object-cover transition duration-300 group-hover:scale-[1.02] dark:bg-slate-800"
                >
                <div class="p-5">
                  <div class="flex items-center justify-between gap-3">
                    <span class="rounded-full bg-orange-50 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-orange-700 dark:bg-orange-950/40 dark:text-orange-300">{{ work.genre }}</span>
                    <span class="text-xs font-bold text-amber-500">★ {{ Number(work.ratings_avg_rating || 0).toFixed(1) }}</span>
                  </div>
                  <h3 class="mt-3 line-clamp-2 text-lg font-black leading-snug group-hover:text-orange-700 dark:group-hover:text-orange-300">{{ work.title }}</h3>
                  <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ work.author_name }}</p>
                  <span class="mt-5 inline-flex items-center gap-2 text-sm font-black text-orange-700 dark:text-orange-300">
                    Baca karya <span aria-hidden="true">→</span>
                  </span>
                </div>
              </Link>
            </article>
          </div>
          <div v-else class="rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
            Belum ada karya terbit yang sesuai dengan pencarian ini.
          </div>

          <nav v-if="works.links?.length > 3" class="mt-8 flex flex-wrap justify-center gap-2" aria-label="Navigasi halaman karya">
            <Link
              v-for="link in works.links"
              :key="link.label"
              :href="link.url || '#'"
              class="rounded-lg border px-3 py-2 text-xs font-bold transition"
              :class="link.active ? 'border-orange-600 bg-orange-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-orange-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300'"
              v-html="link.label"
            />
          </nav>
        </section>
      </template>
    </main>

    <div v-if="showSubmissionForm" class="fixed inset-0 z-[1200] flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm" @click.self="showSubmissionForm = false">
      <section class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl dark:bg-slate-900 sm:p-8" role="dialog" aria-modal="true" aria-labelledby="submission-title">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-xs font-black uppercase tracking-[0.18em] text-orange-600 dark:text-orange-400">Pengajuan baru</p>
            <h2 id="submission-title" class="mt-1 text-2xl font-black">Ajukan karya</h2>
          </div>
          <button type="button" @click="showSubmissionForm = false" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Tutup form">✕</button>
        </div>

        <form class="mt-6 space-y-5" @submit.prevent="submitWork">
          <div>
            <label for="work-title" class="mb-2 block text-sm font-bold">Judul karya</label>
            <input id="work-title" v-model="submission.title" maxlength="255" required class="w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-700 dark:bg-slate-950">
            <p v-if="submission.errors.title" class="mt-1 text-xs font-semibold text-rose-600">{{ submission.errors.title }}</p>
          </div>

          <div>
            <label for="work-author" class="mb-2 block text-sm font-bold">Nama pengarang</label>
            <input id="work-author" :value="user.name" readonly class="w-full rounded-xl border-slate-200 bg-slate-100 text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
            <p class="mt-1 text-[11px] text-slate-400">Nama pengarang mengikuti nama akun.</p>
          </div>

          <div>
            <label for="work-genre" class="mb-2 block text-sm font-bold">Genre</label>
            <select id="work-genre" v-model="submission.genre" required class="w-full rounded-xl border-slate-200 bg-white text-sm dark:border-slate-700 dark:bg-slate-950">
              <option value="" disabled>Pilih genre</option>
              <option v-for="genre in genreOptions.slice(1)" :key="genre.value" :value="genre.value">{{ genre.label }}</option>
            </select>
            <p v-if="submission.errors.genre" class="mt-1 text-xs font-semibold text-rose-600">{{ submission.errors.genre }}</p>
          </div>

          <div>
            <label for="work-cover" class="mb-2 block text-sm font-bold">Cover <span class="font-normal text-slate-400">(opsional)</span></label>
            <img v-if="coverPreview" :src="coverPreview" alt="Pratinjau cover karya" class="mb-3 h-48 w-32 rounded-xl border border-slate-200 object-cover">
            <input id="work-cover" ref="coverInput" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-orange-50 file:px-4 file:py-2 file:font-bold file:text-orange-700" @change="updateCoverPreview">
            <p class="mt-1 text-[11px] text-slate-400">JPG, PNG, atau WebP, maksimal 2MB.</p>
            <p v-if="submission.errors.cover" class="mt-1 text-xs font-semibold text-rose-600">{{ submission.errors.cover }}</p>
          </div>

          <div>
            <label for="work-pdf" class="mb-2 block text-sm font-bold">File karya PDF</label>
            <input id="work-pdf" type="file" accept="application/pdf,.pdf" required class="block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-orange-50 file:px-4 file:py-2 file:font-bold file:text-orange-700" @change="submission.pdf = $event.target.files?.[0] || null">
            <p class="mt-1 text-[11px] text-slate-400">PDF maksimal 20MB. Karya akan berstatus pending sampai ditinjau admin.</p>
            <p v-if="submission.errors.pdf" class="mt-1 text-xs font-semibold text-rose-600">{{ submission.errors.pdf }}</p>
          </div>

          <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 dark:border-slate-800 sm:flex-row sm:justify-end">
            <button type="button" @click="showSubmissionForm = false" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">Batal</button>
            <button type="submit" :disabled="submission.processing" class="rounded-xl bg-orange-600 px-6 py-3 text-sm font-black text-white transition hover:bg-orange-700 disabled:opacity-50">
              {{ submission.processing ? 'Mengunggah...' : 'Kirim pengajuan' }}
            </button>
          </div>
        </form>
      </section>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const props = defineProps({
  works: { type: Object, required: true },
  myWorks: { type: Array, default: () => [] },
  filters: { type: Object, default: () => ({ search: '', genre: '' }) },
  genres: { type: Array, default: () => [] },
});

const page = usePage();
const user = computed(() => page.props.auth?.user || null);
const canSubmit = computed(() => user.value?.role === 'anggota' && user.value?.status === 'approved');
const search = ref(props.filters.search || '');
const selectedGenre = ref(props.filters.genre || '');
const showSubmissionForm = ref(false);
const coverPreview = ref(null);
const coverInput = ref(null);

const genreOptions = computed(() => [
  { value: '', label: 'Semua genre' },
  ...props.genres.map(value => ({
    value,
    label: value.replace(/\b\w/g, char => char.toUpperCase()),
  })),
]);

const submission = useForm({
  title: '',
  genre: '',
  cover: null,
  pdf: null,
});

function applyFilters() {
  router.get(route('repository-works.index'), {
    search: search.value,
    genre: selectedGenre.value,
  }, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
  });
}

function selectGenre(genre) {
  selectedGenre.value = genre;
  applyFilters();
}

function updateCoverPreview(event) {
  const file = event.target.files?.[0] || null;
  submission.cover = file;
  coverPreview.value = null;
  if (!file) return;

  const reader = new FileReader();
  reader.onload = () => {
    coverPreview.value = reader.result;
  };
  reader.readAsDataURL(file);
}

function handleAddWork() {
  if (!user.value) {
    router.visit(route('login'));
    return;
  }

  if (!canSubmit.value) {
    Swal.fire({
      title: 'Belum dapat mengajukan karya',
      text: 'Pengajuan karya hanya tersedia untuk akun anggota yang telah disetujui.',
      icon: 'info',
      confirmButtonColor: '#ea580c',
    });
    return;
  }

  showSubmissionForm.value = true;
}

function submitWork() {
  submission.post(route('repository-works.store'), {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      showSubmissionForm.value = false;
      submission.reset();
      coverPreview.value = null;
      if (coverInput.value) coverInput.value.value = '';
      Swal.fire({
        title: 'Pengajuan terkirim',
        text: 'Karya Anda berstatus pending dan menunggu tinjauan admin.',
        icon: 'success',
        confirmButtonColor: '#ea580c',
      });
    },
  });
}

function discardWork(work) {
  Swal.fire({
    title: 'Buang karya ini?',
    text: 'Pengajuan yang ditolak dan file PDF-nya akan dihapus.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, buang',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#e11d48',
  }).then(result => {
    if (result.isConfirmed) {
      router.delete(route('repository-works.destroy', work.id), { preserveScroll: true });
    }
  });
}

function statusLabel(status) {
  return { pending: 'Pending', rejected: 'Rejected', published: 'Published' }[status] || status;
}

function statusClass(status) {
  return {
    pending: 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300',
    rejected: 'bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300',
    published: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300',
  }[status] || 'bg-slate-100 text-slate-600';
}

function fallbackCover(title) {
  return `https://placehold.co/400x600/E67E22/white?text=${encodeURIComponent(title || 'Karya')}`;
}
</script>
