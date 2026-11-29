<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    private array $memberUrls = ['/contact', '/chat', '/profil'];
    private array $adminUrls  = ['/admin/tableau-de-bord', '/admin/utilisateurs', '/admin/messages', '/admin/livres/creer'];

    private function user(string $role = 'visiteur'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function book(): Book
    {
        return Book::create(['title' => 'Test', 'author' => 'Auteur']);
    }

    public function test_visitor_can_see_catalogue_and_book_detail(): void
    {
        $book = $this->book();

        $this->get('/')->assertOk();
        $this->get("/?q=Test")->assertOk()->assertSee('Test');
        $this->get("/livres/{$book->id}")->assertOk()->assertSee('Test');
    }

    public function test_visitor_is_redirected_to_login_on_member_pages(): void
    {
        $book = $this->book();

        foreach (array_merge($this->memberUrls, ["/livres/{$book->id}/telecharger"]) as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_login_page_remembers_the_requested_download(): void
    {
        $book = $this->book();

        $this->get("/login?intended_book={$book->id}")->assertOk()->assertSee('Test');
    }

    public function test_member_can_open_member_pages(): void
    {
        $member = $this->user();

        foreach ($this->memberUrls as $url) {
            $this->actingAs($member)->get($url)->assertOk();
        }
    }

    public function test_visitor_is_redirected_to_login_on_admin_pages(): void
    {
        foreach ($this->adminUrls as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_member_gets_403_on_admin_pages(): void
    {
        $member = $this->user();

        foreach ($this->adminUrls as $url) {
            $this->actingAs($member)->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = $this->user('admin');

        foreach ($this->adminUrls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
