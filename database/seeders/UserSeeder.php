<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'user1',
            'password' => 123,
            'email' => 'user1@example.com',
        ]);
        User::create([
            'name' => 'user2',
            'password' => 123,
            'email' => 'user2@example.com',
        ]);

//        User::factory()->create([
//            'name' => 'user1',
//            'password' => 123,
//            'email' => 'user1@example.com',
//        ]);
//        User::factory()->create([
//            'name' => 'user2',
//            'password' => 123,
//            'email' => 'user2@example.com',
//        ]);

        $this->command->info('✅ Test users created for user1 and user2');
    }
}
