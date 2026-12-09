<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Suggestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FeedbackSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_a_complaint_and_see_confirmation(): void
    {
        $this->post(route('feedback.store'), [
            'feedback_type' => 'complaint',
            'subject' => 'Kendala layanan',
            'message' => 'Saya mengalami kendala saat menggunakan layanan.',
        ])->assertRedirect(route('feedback.show'))
            ->assertSessionHas('success');

        $complaint = Complaint::firstOrFail();
        $this->assertNull($complaint->user_id);
        $this->assertSame('Kendala layanan', $complaint->subject);

        $this->get(route('feedback.show'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('FeedbackForm')
                ->where('successMessage', 'Feedback Anda berhasil dikirim. Terima kasih!')
            );
    }

    public function test_guest_can_submit_a_suggestion(): void
    {
        $this->post(route('feedback.store'), [
            'feedback_type' => 'suggestion',
            'subject' => 'Usulan koleksi',
            'message' => 'Semoga koleksi buku sejarah dapat ditambah.',
        ])->assertRedirect(route('feedback.show'));

        $suggestion = Suggestion::firstOrFail();
        $this->assertNull($suggestion->user_id);
        $this->assertSame('Semoga koleksi buku sejarah dapat ditambah.', $suggestion->content);
    }

    public function test_authenticated_feedback_is_linked_to_the_member(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('feedback.store'), [
            'feedback_type' => 'suggestion',
            'subject' => 'Usulan koleksi',
            'message' => 'Tambahkan buku baru.',
        ])->assertRedirect(route('feedback.show'));

        $this->assertDatabaseHas('suggestions', [
            'user_id' => $user->id,
            'content' => 'Tambahkan buku baru.',
        ]);
    }
}
