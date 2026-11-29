<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'visiteur'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_member_can_download_a_book_file(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('books/files/test.pdf', 'contenu');
        $book = Book::create(['title' => 'Mon Livre', 'author' => 'Auteur', 'file_path' => 'books/files/test.pdf']);

        $this->actingAs($this->user())
            ->get(route('books.download', $book))
            ->assertOk()
            ->assertDownload('mon-livre.pdf');
    }

    public function test_download_returns_404_when_book_has_no_file(): void
    {
        $book = Book::create(['title' => 'Sans fichier', 'author' => 'Auteur']);

        $this->actingAs($this->user())->get(route('books.download', $book))->assertNotFound();
    }

    public function test_admin_can_add_a_book_with_cover_and_file(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $admin = $this->user('admin');

        // PNG 1x1 : évite d'avoir besoin de l'extension GD
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

        $this->actingAs($admin)->post(route('admin.books.store'), [
            'title'        => 'Nouveau livre',
            'author'       => 'Auteur',
            'isbn'         => '978-2-07-036822-8',
            'is_available' => 1,
            'cover'        => UploadedFile::fake()->createWithContent('couverture.png', $png),
            'file'         => UploadedFile::fake()->create('livre.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('admin.dashboard'));

        $book = Book::firstWhere('title', 'Nouveau livre');
        $this->assertNotNull($book);
        $this->assertSame($admin->id, $book->user_id);
        Storage::disk('public')->assertExists($book->cover_path);
        Storage::disk('local')->assertExists($book->file_path);
    }

    public function test_admin_can_edit_and_delete_a_book(): void
    {
        $admin = $this->user('admin');
        $book  = Book::create(['title' => 'Ancien titre', 'author' => 'Auteur', 'is_available' => true]);

        $this->actingAs($admin)->get(route('admin.books.edit', $book))->assertOk()->assertSee('Ancien titre');

        $this->actingAs($admin)->put(route('admin.books.update', $book), [
            'title' => 'Nouveau titre', 'author' => 'Auteur', 'is_available' => 0,
        ])->assertRedirect(route('admin.dashboard'));

        $book->refresh();
        $this->assertSame('Nouveau titre', $book->title);
        $this->assertFalse($book->is_available);

        $this->actingAs($admin)->delete(route('admin.books.destroy', $book))->assertRedirect(route('admin.dashboard'));
        $this->assertModelMissing($book);
    }

    public function test_admin_can_delete_a_member_but_not_an_admin(): void
    {
        $admin  = $this->user('admin');
        $member = $this->user();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $member))->assertRedirect();
        $this->assertModelMissing($member);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();
    }
}
