<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    protected $fillable = [
        'receiver_nickname',
        'content',
        'file_path',
        'file_original_name',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime'
    ];

    /**
     * Scope для получения активных сообщений
     */
    public function scopeActive($query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * Scope для сообщений по никнейму
     */
    public function scopeForReceiver($query, $nickname)
    {
        return $query->where('receiver_nickname', $nickname);
    }
}
