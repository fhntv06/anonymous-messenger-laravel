<?php
namespace Database\Factories;

use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as Generator;

class MessageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Message::class;

    // Список тестовых получателей
    protected array $receivers = ['user1', 'user2'];

    public function __construct()
    {
        $this->faker = Generator::create();
    }

    public function definition(): array
    {
        // Случайное время жизни: 5, 30 или 60 минут
        $expiryMinutes = $this->faker->randomElement([5, 30, 60]);

        return [
            'receiver_nickname' => $this->faker->randomElement($this->receivers),
            'content' => $this->faker->realText(200),
            'file_path' => '',
            'file_original_name' => '',
            'expires_at' => now()->addMinutes($expiryMinutes),
            'created_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
        ];
    }

    /**
     * Сообщение для user1
     */
    public function forUser1(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'receiver_nickname' => $this->receivers[0],
            ];
        });
    }

    /**
     * Сообщение для user2
     */
    public function forUser2(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'receiver_nickname' => $this->receivers[1],
            ];
        });
    }

    /**
     * Сообщение с определенным временем жизни
     */
    public function withExpiry(int $minutes): Factory
    {
        return $this->state(function (array $attributes) use ($minutes) {
            return [
                'expires_at' => now()->addMinutes($minutes),
            ];
        });
    }

    /**
     * Активное сообщение (не просроченное)
     */
    public function active(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'expires_at' => now()->addHours(1), // Активно еще час
            ];
        });
    }

    /**
     * Просроченное сообщение
     */
    public function expired(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'expires_at' => now()->subHours(1), // Просрочено час назад
            ];
        });
    }

    /**
     * Сообщение с файлом
     */
    public function withFile(): Factory
    {
        return $this->state(function (array $attributes) {
            $filename = $this->faker->word() . '.' . $this->faker->fileExtension();

            return [
                'file_path' => 'messenger/' . $filename,
                'file_original_name' => $filename,
            ];
        });
    }

    /**
     * Сообщение без файла
     */
    public function withoutFile(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'file_path' => null,
                'file_original_name' => null,
            ];
        });
    }
}
