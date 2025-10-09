<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_pseudonym',
        'receiver_pseudonym',
        'message',
        'file_path',
        'file_name',
        'expires_at',
        'is_read'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_read' => 'boolean'
    ];

    public function scopeForReceiver($query, $pseudonym)
    {
        return $query->where('receiver_pseudonym', $pseudonym)
                    ->where('expires_at', '>', now());
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}