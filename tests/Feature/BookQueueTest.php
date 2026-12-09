<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookQueue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_member_can_join_and_view_a_book_queue(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Buku Antrean',
            'author' => 'Penulis',
            'quantity' => 0,
            'available_quantity' => 0,
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('queue.store'), ['book_id' => $book->id])
            ->assertRedirect();

        $this->assertDatabaseHas('book_queues', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'position' => 1,
        ]);

        $this->actingAs($user)
            ->getJson(route('queue.info', $book))
            ->assertOk()
            ->assertJson([
                'queue_count' => 1,
                'user_in_queue' => true,
                'user_position' => 1,
            ]);
    }

    public function test_member_gets_a_validation_error_when_joining_the_same_queue_twice(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Buku Antrean',
            'author' => 'Penulis',
            'quantity' => 0,
            'available_quantity' => 0,
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->post(route('queue.store'), ['book_id' => $book->id])
            ->assertRedirect();

        $this->from(route('queue.my-queue'))
            ->post(route('queue.store'), ['book_id' => $book->id])
            ->assertRedirect(route('queue.my-queue'))
            ->assertSessionHasErrors('queue');

        $this->assertSame(1, BookQueue::where('user_id', $user->id)->where('book_id', $book->id)->count());
    }
}
