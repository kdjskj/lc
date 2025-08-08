<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversationLog extends Model
{
    use HasFactory;

    protected $table = 'conversation_logs';

    protected $fillable = [
        'whatsapp_number',
        'message',
        'sender',
    ];
}


