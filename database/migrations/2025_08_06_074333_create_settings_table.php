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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string("site_name");
            $table->string("site_logo")->nullable();
            $table->string("whatsapp_phone");
            $table->string("opening_hours");
            $table->text("automatic_messages");
            $table->boolean("show_opening_hours_warning")->default(true);
            $table->boolean("whatsapp_bot_enabled")->default(true);
            $table->boolean("loyalty_program_enabled")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
