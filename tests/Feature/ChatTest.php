<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'visiteur'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_member_chat_message_is_sent_to_the_administrator(): void
    {
        $admin  = $this->user('admin');
        $member = $this->user();

        $this->actingAs($member)->post(route('chat.store'), ['body' => 'Bonjour'])->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'sender_id' => $member->id, 'receiver_id' => $admin->id, 'body' => 'Bonjour', 'subject' => null,
        ]);
    }

    public function test_member_only_sees_own_conversation(): void
    {
        $admin = $this->user('admin');
        $a = $this->user();
        $b = $this->user();
        Message::create(['sender_id' => $a->id, 'receiver_id' => $admin->id, 'body' => 'message de A']);
        Message::create(['sender_id' => $b->id, 'receiver_id' => $admin->id, 'body' => 'message de B']);

        $this->actingAs($a)->get(route('chat.index'))
            ->assertOk()
            ->assertSee('message de A')
            ->assertDontSee('message de B');
    }

    public function test_contact_message_has_a_subject_and_is_not_in_the_chat(): void
    {
        $this->user('admin');
        $member = $this->user();

        $this->actingAs($member)->post(route('contact.store'), ['subject' => 'Question', 'message' => 'Texte'])->assertRedirect();

        $this->assertDatabaseHas('messages', ['sender_id' => $member->id, 'subject' => 'Question', 'body' => 'Texte']);
        $this->actingAs($member)->get(route('chat.index'))->assertDontSee('Texte');
    }

    public function test_admin_reply_appears_in_member_chat_and_marks_message_read(): void
    {
        $admin  = $this->user('admin');
        $member = $this->user();
        $question = Message::create(['sender_id' => $member->id, 'receiver_id' => $admin->id, 'body' => 'Un problème ?']);

        $this->actingAs($admin)
            ->post(route('admin.messages.reply', $question), ['body' => 'Je regarde ça.'])
            ->assertRedirect();

        $this->assertTrue($question->fresh()->is_read);
        $this->actingAs($member)->get(route('chat.index'))->assertSee('Je regarde ça.');
    }

    public function test_only_admin_can_reply_and_guest_cannot_open_chat(): void
    {
        $admin  = $this->user('admin');
        $member = $this->user();
        $question = Message::create(['sender_id' => $member->id, 'receiver_id' => $admin->id, 'body' => 'Salut']);

        $this->actingAs($member)
            ->post(route('admin.messages.reply', $question), ['body' => 'Test'])
            ->assertForbidden();

        $this->get(route('chat.index'))->assertRedirect('/login');
    }
}
