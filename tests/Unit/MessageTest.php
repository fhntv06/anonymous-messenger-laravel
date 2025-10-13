<?php

namespace Tests\Unit;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_can_create_a_message()
    {
        $message = Message::create([
            'receiver_nickname' => 'testuser1s',
            'content' => 'Test message content',
            'expires_at' => 5,
        ]);

        $this->assertInstanceOf(Message::class, $message);
        $this->assertEquals('testuser1s', $message->receiver_nickname);
        $this->assertEquals('Test message content', $message->content);
    }

    #[Test]
    public function test_has_required_attributes()
    {
        $message =  Message::create([
            'receiver_nickname' => 'user1',
            'content' => 'Это сообщение удалится через 5 минут',
            'expires_at' => now()->addMinutes(5),
        ]);
        $this->assertNotNull($message->receiver_nickname);
        $this->assertNotNull($message->content);
        $this->assertNotNull($message->expires_at);
    }

    #[Test]
    public function test_can_check_if_message_is_active()
    {
        $activeMessage = Message::create([
            'receiver_nickname' => 'testuser1s',
            'content' => 'Test message content',
            'expires_at' => 5,
        ]);
        $expiredMessage = Message::create([
            'receiver_nickname' => 'testuser12s',
            'content' => 'Test message content',
            'expires_at' => 0,
        ]);

        $this->assertTrue($activeMessage->exists);
        $this->assertFalse(!$expiredMessage->exists);
    }

    #[Test]
    public function test_can_scope_active_messages()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'name' => 'testuser22s',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => $user->name,
            'content' => 'Test message',
            'expires_in' => 5,
        ]);

        $response->assertStatus(201)->assertJson(['message' => 'Message sent successfully']);

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => $user->name,
            'content' => 'Message expire',
            'expires_in' => 0,
        ]);
        $response->assertStatus(201)->assertJson(['message' => 'Message sent successfully']);

        $activeMessages = Message::active()->get();

        $this->assertCount(1, $activeMessages);
        $activeMessages->each(function ($message) {
            $this->assertTrue($message->exists);
        });
    }

    #[Test]
    public function test_can_scope_messages_for_receiver()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'name' => 'testuser22s',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => $user->name,
            'content' => 'Test message',
            'expires_in' => 5,
        ]);

        $response->assertStatus(201)->assertJson(['message' => 'Message sent successfully']);


        $user1Messages = Message::active()->forReceiver($user->name)->get();
        $this->assertCount(1, $user1Messages);

        $user1Messages->each(function ($message) use ($user) {
            $this->assertEquals($user->name, $message->receiver_nickname);
        });
    }

    #[Test]
    public function test_can_have_file_attachment()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'name' => 'testuser22',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => $user->name,
            'content' => 'Message with file',
            'expires_in' => 5,
            'file' => $file,
        ]);

        $response->assertStatus(201)->assertJson(['message' => 'Message sent successfully']);

        // Проверяем данные в базе
        $messageWithFile = Message::first();

        $this->assertNotNull($messageWithFile->file_path);
        $this->assertNotNull($messageWithFile->file_original_name);

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => $user->name,
            'content' => 'Message without file',
            'expires_in' => 5,
        ]);

        $response->assertStatus(201)->assertJson(['message' => 'Message sent successfully']);

        $messageWithoutFileId = $response->json('data.id'); // Сохраняем ID из ответа
        $messageWithoutFile = Message::find($messageWithoutFileId);

        $this->assertNull($messageWithoutFile->file_path);
        $this->assertNull($messageWithoutFile->file_original_name);

        // Дополнительная проверка - оба сообщения в базе
        $this->assertEquals(2, Message::count());
        $this->assertEquals(1, Message::whereNotNull('file_path')->count());
        $this->assertEquals(1, Message::whereNull('file_path')->count());
    }
}
