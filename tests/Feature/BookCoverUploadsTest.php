<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\CreatesFakeImages;
use Tests\TestCase;

class BookCoverUploadsTest extends TestCase
{
    use RefreshDatabase;
    use CreatesFakeImages;

    public function test_admin_can_upload_and_replace_a_book_cover(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.books.store'), [
            'title' => 'Buku Admin',
            'author' => 'Penulis',
            'isbn' => 'ADMIN-ISBN-1',
            'category' => 'Fiksi',
            'quantity' => 2,
            'cover_image' => $this->fakePng('admin-cover.png'),
        ])->assertRedirect(route('admin.books'));

        $book = Book::where('isbn', 'ADMIN-ISBN-1')->firstOrFail();
        $oldCoverPath = $book->cover_image;
        Storage::disk('public')->assertExists($oldCoverPath);

        $this->post(route('admin.books.update', $book->id), [
            '_method' => 'PUT',
            'title' => $book->title,
            'author' => $book->author,
            'isbn' => $book->isbn,
            'category' => $book->category,
            'quantity' => $book->quantity,
            'available_quantity' => $book->available_quantity,
            'cover_image' => $this->fakePng('new-admin-cover.png'),
        ])->assertRedirect(route('admin.books'));

        $book->refresh();
        $this->assertNotSame($oldCoverPath, $book->cover_image);
        Storage::disk('public')->assertMissing($oldCoverPath);
        Storage::disk('public')->assertExists($book->cover_image);
    }

    public function test_petugas_can_upload_and_replace_a_book_cover(): void
    {
        Storage::fake('public');
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($petugas)->post(route('petugas.books.store'), [
            'title' => 'Buku Petugas',
            'author' => 'Penulis',
            'isbn' => 'PETUGAS-ISBN-1',
            'category' => 'Fiksi',
            'quantity' => 1,
            'cover' => $this->fakePng('petugas-cover.png'),
        ])->assertRedirect(route('petugas.books'));

        $book = Book::where('isbn', 'PETUGAS-ISBN-1')->firstOrFail();
        $oldCoverPath = $book->cover_image;
        Storage::disk('public')->assertExists($oldCoverPath);

        $this->post(route('petugas.books.update', $book->id), [
            '_method' => 'PUT',
            'title' => $book->title,
            'author' => $book->author,
            'isbn' => $book->isbn,
            'category' => $book->category,
            'quantity' => $book->quantity,
            'cover' => $this->fakePng('new-petugas-cover.png'),
        ])->assertRedirect(route('petugas.books'));

        $book->refresh();
        $this->assertNotSame($oldCoverPath, $book->cover_image);
        Storage::disk('public')->assertMissing($oldCoverPath);
        Storage::disk('public')->assertExists($book->cover_image);
    }
}
