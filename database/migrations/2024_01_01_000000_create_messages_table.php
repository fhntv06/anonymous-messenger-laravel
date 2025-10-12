<?php
// database/migrations/2024_01_01_000000_create_messages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('receiver_nickname'); // Псевдоним получателя
            $table->text('content'); // Текст сообщения
            $table->string('file_path')->nullable(); // Путь к файлу
            $table->string('file_original_name')->nullable(); // Оригинальное имя файла
            $table->timestamp('expires_at'); // Время удаления
            $table->timestamps();

            $table->index('receiver_nickname');
            $table->index('expires_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages');
    }
};
