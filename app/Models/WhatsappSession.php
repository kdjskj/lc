<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_number',
        'session_data',
    ];

    protected $casts = [
        'session_data' => 'array',
    ];
}
