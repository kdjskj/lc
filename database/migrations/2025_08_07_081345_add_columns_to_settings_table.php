<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'cover_image')) {
                $table->string('cover_image')->nullable();
            }
            if (!Schema::hasColumn('settings', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }
            if (!Schema::hasColumn('settings', 'opening_time')) {
                $table->time('opening_time')->nullable();
            }
            if (!Schema::hasColumn('settings', 'closing_time')) {
                $table->time('closing_time')->nullable();
            }
            if (!Schema::hasColumn('settings', 'twilio_sid')) {
                $table->string('twilio_sid')->nullable();
            }
            if (!Schema::hasColumn('settings', 'twilio_auth_token')) {
                $table->string('twilio_auth_token')->nullable();
            }
            if (!Schema::hasColumn('settings', 'twilio_whatsapp_number')) {
                $table->string('twilio_whatsapp_number')->nullable();
            }
            if (!Schema::hasColumn('settings', 'glod_api_key')) {
                $table->string('glod_api_key')->nullable();
            }
            if (!Schema::hasColumn('settings', 'glod_api_prompt')) {
                $table->text('glod_api_prompt')->nullable();
            }
            if (!Schema::hasColumn('settings', 'daily_message_limit')) {
                $table->integer('daily_message_limit')->nullable();
            }
            if (!Schema::hasColumn('settings', 'offensive_words')) {
                $table->json('offensive_words')->nullable();
            }
            if (!Schema::hasColumn('settings', 'new_order_sound_enabled')) {
                $table->boolean('new_order_sound_enabled')->default(false);
            }
            if (!Schema::hasColumn('settings', 'new_order_sound_file')) {
                $table->string('new_order_sound_file')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (Schema::hasColumn('settings', 'cover_image')) {
                $table->dropColumn('cover_image');
            }
            if (Schema::hasColumn('settings', 'profile_image')) {
                $table->dropColumn('profile_image');
            }
            if (Schema::hasColumn('settings', 'opening_time')) {
                $table->dropColumn('opening_time');
            }
            if (Schema::hasColumn('settings', 'closing_time')) {
                $table->dropColumn('closing_time');
            }
            if (Schema::hasColumn('settings', 'twilio_sid')) {
                $table->dropColumn('twilio_sid');
            }
            if (Schema::hasColumn('settings', 'twilio_auth_token')) {
                $table->dropColumn('twilio_auth_token');
            }
            if (Schema::hasColumn('settings', 'twilio_whatsapp_number')) {
                $table->dropColumn('twilio_whatsapp_number');
            }
            if (Schema::hasColumn('settings', 'glod_api_key')) {
                $table->dropColumn('glod_api_key');
            }
            if (Schema::hasColumn('settings', 'glod_api_prompt')) {
                $table->dropColumn('glod_api_prompt');
            }
            if (Schema::hasColumn('settings', 'daily_message_limit')) {
                $table->dropColumn('daily_message_limit');
            }
            if (Schema::hasColumn('settings', 'offensive_words')) {
                $table->dropColumn('offensive_words');
            }
            if (Schema::hasColumn('settings', 'new_order_sound_enabled')) {
                $table->dropColumn('new_order_sound_enabled');
            }
            if (Schema::hasColumn('settings', 'new_order_sound_file')) {
                $table->dropColumn('new_order_sound_file');
            }
        });
    }
};
