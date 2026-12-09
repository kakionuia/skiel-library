<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use App\Models\ReviewComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\CreatesFakeImages;
use Tests\TestCase;

class ReviewCommentImageUploadTest extends TestCase
{
    use RefreshDatabase;
    use CreatesFakeImages;

    public function test_member_can_reply_to_a_review_with_an_image(): void
    {
        Storage::fake('public');
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $book = Book::create([
            'book_id' => 'BOOK-REPLY-1',
            'title' => 'Buku Ulasan',
            'author' => 'Penulis',
            'created_by' => $author->id,
        ]);
        $review = Review::create([
            'user_id' => $author->id,
            'book_id' => $book->id,
            'rating' => 5,
            'comment' => 'Ulasan untuk buku ini.',
        ]);

        $response = $this->actingAs($reader)->postJson(
            route('reviews.comment.store', $review->id),
            [
                'comment' => 'Terima kasih atas ulasannya.',
                'image' => $this->fakePng('reply.png'),
            ]
        );

        $response->assertOk()->assertJsonPath('success', true);
        $comment = ReviewComment::firstOrFail();
        Storage::disk('public')->assertExists($comment->image_path);
        $response->assertJsonPath('comment.image_url', asset('storage/' . $comment->image_path));

        $this->actingAs($reader)
            ->deleteJson(route('reviews.comment.delete', $comment->id))
            ->assertOk();
        Storage::disk('public')->assertMissing($comment->image_path);
    }
}
