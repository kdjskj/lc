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
        Schema::table("settings", function (Blueprint $table) {
            $table->string("glod_api_key")->nullable();
            $table->text("glod_api_prompt")->nullable();
            $table->integer("daily_message_limit")->default(50);
            $table->json("offensive_words")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("settings", function (Blueprint $table) {
            $table->dropColumn(["glod_api_key", "glod_api_prompt", "daily_message_limit", "offensive_words"]);
        });
    }
};


