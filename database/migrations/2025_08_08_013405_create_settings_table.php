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
        if (!Schema::hasTable("settings")) {
            Schema::create("settings", function (Blueprint $table) {
                $table->id();
                $table->string("site_name")->nullable();
                $table->string("site_logo")->nullable();
                $table->string("cover_image")->nullable();
                $table->string("profile_image")->nullable();
                $table->string("whatsapp_phone")->nullable();
                $table->string("twilio_sid")->nullable();
                $table->string("twilio_auth_token")->nullable();
                $table->string("twilio_whatsapp_number")->nullable();
                $table->string("glod_api_key")->nullable();
                $table->text("glod_api_prompt")->nullable();
                $table->integer("daily_message_limit")->default(50);
                $table->json("offensive_words")->nullable();
                $table->json("automatic_messages")->nullable();
                $table->json("loyalty_messages")->nullable();
                $table->json("site_colors")->nullable();
                $table->boolean("show_opening_hours_warning")->default(true);
                $table->boolean("whatsapp_bot_enabled")->default(true);
                $table->boolean("loyalty_program_enabled")->default(true);
                $table->boolean("new_order_sound_enabled")->default(false);
                $table->string("new_order_sound_file")->nullable();
                $table->timestamps();
            });

            // Insert default settings
            \DB::table("settings")->insert([
                "site_name" => "Meu Restaurante",
                "whatsapp_phone" => "+5511999999999",
                "loyalty_messages" => json_encode([
                    "fidelidade_message" => "Esse é o seu progresso atual no Plano Fidelidade ⬇️\n✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯",
                    "fidelidade_example" => "✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯",
                ]),
                "site_colors" => json_encode([
                    "primary" => "#EF4444",
                    "secondary" => "#F59E0B",
                    "accent" => "#10B981",
                ]),
                "created_at" => now(),
                "updated_at" => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
