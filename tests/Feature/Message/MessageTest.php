<?php
namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_message_screen_can_be_rendered()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $response = $this->get('/messenger');

        $response->assertStatus(200);
    }

    #[Test]
    public function test_can_send_a_message()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => 'user2',
            'content' => 'This is a test message',
            'expires_in' => 30,
        ]);

        // Проверяем redirect (после успешной отправки)
        $response->assertRedirect();

        // Проверяем что сообщение сохранилось в БД
        $this->assertDatabaseHas('messages', [
            'receiver_nickname' => 'user2',
            'content' => 'This is a test message',
        ]);

        // Проверяем JSON response
        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Message sent successfully'
            ])
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'receiver_nickname',
                    'content',
                    'file_path',
                    'file_original_name',
                    'expires_at',
                    'created_at',
                    'updated_at'
                ]
            ]
        );

        $this->assertDatabaseHas('messages', [
            'receiver_nickname' => 'user2',
            'content' => 'This is a test message',
        ]);
    }

    #[Test]
    public function test_can_send_a_message_with_file()
    {
        Storage::fake('public');

        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => 'user2',
            'content' => 'Message with file',
            'expires_in' => 60,
            'file' => $file,
        ]);

        $response->assertStatus(201)->assertJson(['message' => 'Message sent successfully']);

        // Проверяем данные в базе
        $message = Message::first();
        $this->assertNotNull($message->file_path);
        $this->assertEquals('document.pdf', $message->file_original_name);

        // Проверяем что файл сохранен
        Storage::disk('public')->assertExists($message->file_path);
    }

    #[Test]
    public function test_validates_required_fields_when_sending_message()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $response = $this->post('/api/messenger/send', []);

        // Для JSON API проверяем статус и структуру ошибок
        $response->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    'receiver_nickname',
                    'content',
                    'expires_in'
                ]
            ]
        );
    }

    #[Test]
    public function test_validates_content_length()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => 'user2',
            'content' => str_repeat('a', 501), // 501 characters
            'expires_in' => 5,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['content']);
    }

    #[Test]
    public function test_validates_expires_in_values()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => 'user2',
            'content' => 'Test message',
            'expires_in' => 99, // Invalid value
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['expires_in']);
    }

    #[Test]
    public function test_can_display_messages_for_specific_user()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'name' => 'testuser1',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        Message::create([
            'receiver_nickname' => $user->name,
            'content' => 'Это сообщение удалится через 5 минут',
            'file_path' => null,
            'file_original_name' => null,
            'expires_at' => now()->addMinutes(5),
        ]);

        $response = $this->get('/messenger/' . $user->name);

        $response->assertStatus(200);
        $response->assertInertia(function ($page) {
            return $page->component('messenger/View')
                ->has('messages.data', 1);
        });
    }

    #[Test]
    public function test_does_not_show_expired_messages()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'name' => 'testuser2',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        Message::create([
            'receiver_nickname' => $user->name,
            'content' => 'Это сообщение удалится через 5 минут',
            'file_path' => null,
            'file_original_name' => null,
            'expires_at' => now()->addMinutes(5),
        ]);
        Message::create([
            'receiver_nickname' => $user->name,
            'content' => 'Это сообщение просрочено',
            'file_path' => null,
            'file_original_name' => null,
            'expires_at' => now(),
        ]);

        $response = $this->get('/messenger/' . $user->name);

        $response->assertStatus(200);
        $response->assertInertia(function ($page) {
            return $page->component('messenger/View')
                ->has('messages.data', 1); // Только активное сообщение
        });
    }

    #[Test]
    public function test_can_download_message_file()
    {
        Storage::fake('public');

        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'name' => 'testuser2',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->post('/api/messenger/send', [
            'receiver_nickname' => 'user2',
            'content' => 'Message with file',
            'expires_in' => 60,
            'file' => $file,
        ]);

        $response->assertStatus(201)->assertJson(['message' => 'Message sent successfully']);

        // Проверяем данные в базе
        $message = Message::first();
        $this->assertNotNull($message->file_path);
        $this->assertEquals('document.pdf', $message->file_original_name);

        // Проверяем что файл сохранен
        Storage::disk('public')->assertExists($message->file_path);

        $response = $this->get("/api/messenger/{$message->id}/download");

        $response->assertOk();
        $response->assertHeader('Content-Disposition');
    }

    #[Test]
    public function test_returns_404_when_downloading_nonexistent_file()
    {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->post(route('login.store'), [
            'name' => 'testuser22',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        $message = Message::create([
            'receiver_nickname' => $user->name,
            'content' => 'Это сообщение удалится через 5 минут',
            'file_path' => null,
            'file_original_name' => null,
            'expires_at' => now()->addMinutes(5),
        ]);

        $response = $this->get("/api/messenger/{$message->id}/download");

        $response->assertStatus(404);
    }

    #[Test]
    public function test_returns_404_when_downloading_expired_message_file()
    {
        Storage::fake('public');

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
        $message = Message::first();
        $this->assertNotNull($message->file_path);
        $this->assertEquals('document.pdf', $message->file_original_name);

        // Проверяем что файл сохранен
        Storage::disk('public')->assertExists($message->file_path);

        $response = $this->get("/messenger/{$message->id}/download");

        $response->assertStatus(404);
    }
}
