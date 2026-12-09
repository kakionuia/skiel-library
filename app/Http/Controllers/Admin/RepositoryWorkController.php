<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RepositoryWork;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RepositoryWorkController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'pending');
        if (!in_array($status, ['pending', 'published', 'rejected', 'all'], true)) {
            $status = 'pending';
        }

        $works = RepositoryWork::query()
            ->with('user:id,name,email')
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/RepositoryWorks/Index', [
            'works' => $works,
            'status' => $status,
        ]);
    }

    public function show(RepositoryWork $work)
    {
        $work->load('user:id,name,email', 'reviewer:id,name');

        return Inertia::render('Admin/RepositoryWorks/Show', [
            'work' => $work,
            'readUrl' => route('repository-works.read', $work),
        ]);
    }

    public function approve(RepositoryWork $work)
    {
        abort_unless($work->status === 'pending', 409, 'Hanya karya berstatus pending yang dapat ditinjau.');

        $work->update([
            'status' => 'published',
            'rejection_reason' => null,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.repository-works.show', $work)
            ->with('success', 'Karya berhasil dipublikasikan.');
    }

    public function reject(Request $request, RepositoryWork $work)
    {
        abort_unless($work->status === 'pending', 409, 'Hanya karya berstatus pending yang dapat ditinjau.');

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $work->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'] ?? null,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.repository-works.show', $work)
            ->with('success', 'Karya ditolak dan status pemilik diperbarui.');
    }
}
