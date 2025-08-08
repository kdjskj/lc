<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;
 protected $table = 'settings'; 

    protected $fillable = [
        'site_name',
        'site_logo',
        'whatsapp_phone',
        'opening_hours',
        'automatic_messages',
        'show_opening_hours_warning',
        'whatsapp_bot_enabled',
        'loyalty_program_enabled',
        'cover_image',
        'profile_image',
        'opening_time',
        'closing_time',
        'twilio_sid',
        'twilio_auth_token',
        'twilio_whatsapp_number',
        'glod_api_key',
        'glod_api_prompt',
        'daily_message_limit',
        'offensive_words',
        'new_order_sound_enabled',
        'new_order_sound_file',
        'business_hours',
        'timezone',
        'site_colors',
        'favicon',
        'og_image',
    ];

    protected $casts = [
        'show_opening_hours_warning' => 'boolean',
        'whatsapp_bot_enabled' => 'boolean',
        'loyalty_program_enabled' => 'boolean',
        'opening_time' => 'datetime',
        'closing_time' => 'datetime',
        'offensive_words' => 'array',
        'new_order_sound_enabled' => 'boolean',
    ];
}


