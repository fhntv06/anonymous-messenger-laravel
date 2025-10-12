<?php
namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        // Сообщения для user1
        $messages1 = [
            "Привет user2! Это тестовое сообщение 1",
            "Как дела, user2? Это сообщение 2",
            "User2, проверь свои сообщения! У меня всё супер, лучше чем у тебя!",
            "Анонимное сообщение для user2. Поздравляю! теперь все деньги на ремонт отдашь)",
            "Последнее тестовое сообщение для user2. Ладно"
        ];

        foreach ($messages1 as $content) {
            Message::create([
                'receiver_nickname' => 'user1',
                'content' => $content,
                'file_path' => null,
                'file_original_name' => null,
                'expires_at' => now()->addHours(1),
            ]);
        }

        $messages2 = [
            "Привет user1! Видел твоё сообщение!",
            "У меня дела хорошие, как дела, user1? Это сообщение 2",
            "User1, проверь свои сообщения! Я машину купил, а ты как?",
            "Анонимное сообщение для user1",
            "Последнее тестовое сообщение для user1. Наверное"
        ];

        foreach ($messages2 as $content) {
            Message::create([
                'receiver_nickname' => 'user2',
                'content' => $content,
                'file_path' => null,
                'file_original_name' => null,
                'expires_at' => now()->addHours(1),
            ]);
        }

        // Сообщения с разным временем жизни
        Message::create([
            'receiver_nickname' => 'user1',
            'content' => 'Это сообщение удалится через 5 минут',
            'file_path' => null,
            'file_original_name' => null,
            'expires_at' => now()->addMinutes(5),
        ]);

        Message::create([
            'receiver_nickname' => 'user2',
            'content' => 'Это сообщение удалится через 30 минут',
            'file_path' => null,
            'file_original_name' => null,
            'expires_at' => now()->addMinutes(30),
        ]);

        // Сообщение без файла для user1
//        Message::factory()->count(1)->forUser1()->active()->create();
//        Message::factory()->count(1)->forUser2()->active()->create();
//
//        // Сообщение с файлом
//        Message::factory()->count(1)->forUser1()->withFile()->active()->create();
//        Message::factory()->count(1)->forUser2()->withFile()->active()->create();
//
//        // Сообщение просроченное
//        Message::factory()->count(1)->forUser1()->expired()->create();
//        Message::factory()->count(1)->forUser2()->expired()->create();
//
//        // Создаем сообщения с разным временем жизни
//        Message::factory()->count(1)->forUser1()->withExpiry(5)->create();
//        Message::factory()->count(1)->forUser2()->withExpiry(30)->create();
//        Message::factory()->count(1)->forUser1()->withExpiry(60)->create();
//        Message::factory()->count(1)->forUser2()->withExpiry(5)->create();

        // Лог командной строки
        $this->command->info('✅ Test messages created for user1 and user2');
        $this->command->info('📨 user1 has: ' . Message::where('receiver_nickname', 'user1')->count() . ' messages');
        $this->command->info('📨 user2 has: ' . Message::where('receiver_nickname', 'user2')->count() . ' messages');
        $this->command->info('⏰ Active messages: ' . Message::where('expires_at', '>', now())->count());
        $this->command->info('🗑️ Expired messages: ' . Message::where('expires_at', '<=', now())->count());
    }
}
