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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->boolean("status")->default(true);
            $table->boolean("allow_flavors")->default(false);
            $table->boolean("allow_addons")->default(false);
            $table->boolean("allow_complements")->default(false);
            $table->boolean("allow_drinks")->default(false);
            $table->boolean("allow_observations")->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
