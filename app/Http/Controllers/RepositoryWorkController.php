<?php

namespace App\Http\Controllers;

use App\Models\RepositoryWork;
use App\Models\WorkRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use RuntimeException;
use Illuminate\Support\Str;

class RepositoryWorkController extends Controller
{
    private const GENRES = ['romance', 'komedi', 'horror', 'karya sastra', 'lainnya'];

    public function index(Request $request)
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $genre = (string) $request->query('genre', '');

        if (!in_array($genre, self::GENRES, true)) {
            $genre = '';
        }

        $query = RepositoryWork::query()
            ->with('user:id,name')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->where('status', 'published');

        if ($user) {
            $query->where('user_id', '!=', $user->id);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author_name', 'like', '%' . $search . '%');
            });
        }

        if ($genre !== '') {
            $query->where('genre', $genre);
        }

        $works = $query->latest()->paginate(12)->withQueryString();
        $myWorks = collect();

        if ($user) {
            $myWorks = RepositoryWork::query()
                ->with('winningEvents:id,title,winner_work_id')
                ->withAvg('ratings', 'rating')
                ->withCount('ratings')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return Inertia::render('User/Repository/Index', [
            'works' => $works,
            'myWorks' => $myWorks,
            'filters' => [
                'search' => $search,
                'genre' => $genre,
            ],
            'genres' => self::GENRES,
        ]);
    }

    public function show(RepositoryWork $work)
    {
        $user = Auth::user();
        abort_unless($work->status === 'published' || $work->user_id === $user->id, 404);

        $work->load([
            'winningEvents:id,title,winner_work_id',
            'ratings' => fn ($query) => $query->with('user:id,name')->latest(),
        ]);
        $work->loadAvg('ratings', 'rating')->loadCount('ratings');

        return Inertia::render('User/Repository/Show', [
            'work' => $work,
            'ratings' => $work->ratings->map(fn (WorkRating $rating) => [
                'id' => $rating->id,
                'rating' => $rating->rating,
                'comment' => $rating->comment,
                'user_name' => $rating->user?->name ?? 'Pengguna',
                'created_at' => $rating->created_at,
            ]),
            'existingRating' => $work->ratings
                ->firstWhere('user_id', $user->id)
                ?->only(['rating', 'comment']),
            'isOwner' => $work->user_id === $user->id,
            'readUrl' => route('repository-works.read', $work),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isUser(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', Rule::in(self::GENRES)],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'cover.max' => 'Ukuran cover maksimal 2MB.',
            'pdf.required' => 'File PDF karya wajib diunggah.',
            'pdf.mimes' => 'Karya harus berupa file PDF.',
            'pdf.max' => 'Ukuran PDF maksimal 20MB.',
        ]);

        $pdfPath = $request->file('pdf')->store('repository-works', 'local');
        if (!$pdfPath) {
            throw new RuntimeException('Gagal menyimpan PDF karya.');
        }

        $coverPath = $request->file('cover')?->store('repository-covers', 'public');
        if ($request->hasFile('cover') && !$coverPath) {
            Storage::disk('local')->delete($pdfPath);
            throw new RuntimeException('Gagal menyimpan cover karya.');
        }

        RepositoryWork::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'author_name' => $request->user()->name,
            'genre' => $validated['genre'],
            'cover_path' => $coverPath,
            'pdf_path' => $pdfPath,
            'status' => 'pending',
        ]);

        return redirect()->route('repository-works.index')
            ->with('success', 'Karya berhasil diajukan dan menunggu tinjauan admin.');
    }

    public function rate(Request $request, RepositoryWork $work)
    {
        abort_unless($work->status === 'published', 404);
        abort_if($work->user_id === $request->user()->id, 403, 'Anda tidak dapat memberi rating pada karya sendiri.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1500'],
        ]);

        WorkRating::updateOrCreate(
            [
                'repository_work_id' => $work->id,
                'user_id' => $request->user()->id,
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with('success', 'Rating karya berhasil disimpan.');
    }

    public function destroy(Request $request, RepositoryWork $work)
    {
        abort_unless($work->user_id === $request->user()->id && $work->status === 'rejected', 403);

        if ($work->cover_path) {
            Storage::disk('public')->delete($work->cover_path);
        }
        Storage::disk('local')->delete($work->pdf_path);
        $work->delete();

        return redirect()->route('repository-works.index')
            ->with('success', 'Pengajuan karya yang ditolak berhasil dibuang.');
    }

    public function read(RepositoryWork $work)
    {
        $user = Auth::user();
        abort_unless(
            $work->status === 'published'
                || $work->user_id === $user->id
                || $user->isAdmin(),
            404
        );

        $disk = Storage::disk('local');
        abort_unless($disk->exists($work->pdf_path), 404);

        $filename = (Str::slug($work->title) ?: 'karya') . '.pdf';

        return response()->file($disk->path($work->pdf_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
