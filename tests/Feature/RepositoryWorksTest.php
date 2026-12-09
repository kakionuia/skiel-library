<?php

namespace Tests\Feature;

use App\Models\RepositoryWork;
use App\Models\LiteracyEvent;
use App\Models\User;
use App\Models\WorkRating;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\CreatesFakeImages;
use Tests\TestCase;

class RepositoryWorksTest extends TestCase
{
    use RefreshDatabase;
    use CreatesFakeImages;

    public function test_guest_sees_login_prompt_in_the_repository(): void
    {
        $this->get(route('repository-works.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('User/Repository/Index')
                ->where('auth.user', null)
                ->has('works.data', 0));
    }

    public function test_approved_member_can_submit_a_private_pdf_with_account_author_name(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $user = User::factory()->create(['name' => 'Penulis Akun']);

        $this->actingAs($user)->post(route('repository-works.store'), [
            'title' => 'Karya Pertama',
            'genre' => 'romance',
            'cover' => $this->fakePng('cover.png'),
            'pdf' => UploadedFile::fake()->create('karya.pdf', 32, 'application/pdf'),
        ])->assertRedirect(route('repository-works.index'));

        $work = RepositoryWork::firstOrFail();
        $this->assertSame('Penulis Akun', $work->author_name);
        $this->assertSame('pending', $work->status);
        Storage::disk('local')->assertExists($work->pdf_path);
        Storage::disk('public')->assertExists($work->cover_path);
        $this->assertArrayNotHasKey('pdf_path', $work->fresh()->toArray());
    }

    public function test_only_published_work_is_visible_to_other_members_and_ratable(): void
    {
        Storage::fake('local');
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $pending = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Belum Terbit',
            'author_name' => $author->name,
            'genre' => 'horror',
            'pdf_path' => 'repository-works/pending.pdf',
            'status' => 'pending',
        ]);
        $published = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Sudah Terbit',
            'author_name' => $author->name,
            'genre' => 'karya sastra',
            'pdf_path' => 'repository-works/published.pdf',
            'status' => 'published',
        ]);

        $this->actingAs($reader)
            ->get(route('repository-works.show', $pending))
            ->assertNotFound();

        $this->actingAs($reader)
            ->post(route('repository-works.ratings.store', $published), [
                'rating' => 5,
                'comment' => 'Bagus sekali',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('work_ratings', [
            'repository_work_id' => $published->id,
            'user_id' => $reader->id,
            'rating' => 5,
        ]);
        $this->assertSame(1, WorkRating::count());
    }

    public function test_member_cannot_rate_their_own_work_or_read_another_members_private_pdf(): void
    {
        Storage::fake('local');
        $author = User::factory()->create();
        $otherUser = User::factory()->create();
        $published = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Karya Saya',
            'author_name' => $author->name,
            'genre' => 'komedi',
            'pdf_path' => 'repository-works/published-private.pdf',
            'status' => 'published',
        ]);
        $privateWork = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Karya Pending',
            'author_name' => $author->name,
            'genre' => 'komedi',
            'pdf_path' => 'repository-works/private.pdf',
            'status' => 'pending',
        ]);

        $this->actingAs($author)
            ->post(route('repository-works.ratings.store', $published), ['rating' => 4])
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->get(route('repository-works.read', $privateWork))
            ->assertNotFound();
    }

    public function test_authenticated_members_can_read_published_pdf_inline(): void
    {
        Storage::fake('local');
        $author = User::factory()->create();
        $reader = User::factory()->create();
        Storage::disk('local')->put('repository-works/published.pdf', '%PDF-1.4 test document');
        $work = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Karya Terbit',
            'author_name' => $author->name,
            'genre' => 'karya sastra',
            'pdf_path' => 'repository-works/published.pdf',
            'status' => 'published',
        ]);

        $this->actingAs($reader)
            ->get(route('repository-works.read', $work))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_publish_or_reject_pending_works_and_owner_can_discard_rejected_work(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create();
        $published = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Karya untuk diterbitkan',
            'author_name' => $author->name,
            'genre' => 'romance',
            'pdf_path' => UploadedFile::fake()->create('published.pdf', 32, 'application/pdf')->store('repository-works', 'local'),
            'status' => 'pending',
        ]);
        $rejected = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Karya untuk ditolak',
            'author_name' => $author->name,
            'genre' => 'horror',
            'pdf_path' => UploadedFile::fake()->create('rejected.pdf', 32, 'application/pdf')->store('repository-works', 'local'),
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.repository-works.approve', $published))
            ->assertRedirect(route('admin.repository-works.show', $published));

        $this->assertDatabaseHas('repository_works', [
            'id' => $published->id,
            'status' => 'published',
            'reviewed_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.repository-works.reject', $rejected), ['rejection_reason' => 'Perlu revisi'])
            ->assertRedirect(route('admin.repository-works.show', $rejected));

        $this->actingAs($author)
            ->delete(route('repository-works.destroy', $rejected))
            ->assertRedirect(route('repository-works.index'));

        $this->assertDatabaseMissing('repository_works', ['id' => $rejected->id]);
    }

    public function test_admin_can_choose_one_published_repository_work_to_end_a_work_event(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create();
        $event = LiteracyEvent::create([
            'title' => 'Event Karya',
            'slug' => 'event-karya',
            'description' => 'Pilih karya terbaik.',
            'category' => 'karya',
            'starts_at' => now()->toDateString(),
            'ends_at' => now()->addDay()->toDateString(),
            'status' => 'active',
        ]);
        $work = RepositoryWork::create([
            'user_id' => $author->id,
            'title' => 'Karya Pemenang',
            'author_name' => $author->name,
            'genre' => 'karya sastra',
            'pdf_path' => 'repository-works/winner.pdf',
            'status' => 'published',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.events.works.winner', [$event, $work]))
            ->assertRedirect();

        $this->assertDatabaseHas('literacy_events', [
            'id' => $event->id,
            'winner_user_id' => $author->id,
            'winner_work_id' => $work->id,
            'status' => 'ended',
        ]);

        $otherWork = RepositoryWork::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Karya Lain',
            'author_name' => 'Penulis Lain',
            'genre' => 'romance',
            'pdf_path' => 'repository-works/other.pdf',
            'status' => 'published',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.events.works.winner', [$event, $otherWork]))
            ->assertStatus(409);
    }
}
