<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScanBorrowTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_look_up_a_book_using_its_isbn_barcode(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Buku Barcode',
            'author' => 'Penulis',
            'isbn' => '978-0-123-45678-9',
            'quantity' => 1,
            'available_quantity' => 1,
            'status' => 'approved',
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->postJson(route('scan-borrow.lookup'), ['barcode_code' => '9780123456789'])
            ->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('book.id', $book->id);
    }

    public function test_member_can_submit_a_borrow_request_using_the_barcode(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title' => 'Buku Barcode',
            'author' => 'Penulis',
            'barcode_code' => 'SKIE-BOOK-001',
            'quantity' => 1,
            'available_quantity' => 1,
            'status' => 'approved',
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->postJson(route('scan-borrow.store'), ['barcode_code' => 'SKIE-BOOK-001'])
            ->assertCreated()
            ->assertJsonPath('book.id', $book->id);

        $this->assertDatabaseHas('borrows', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);
    }
}
