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
        if (!Schema::hasTable("categories")) {
            Schema::create("categories", function (Blueprint $table) {
                $table->id();
                $table->string("name");
                $table->string("image")->nullable();
                $table->boolean("is_active")->default(true);
                $table->timestamps();
            });

            // Conteúdo padrão
            if (\DB::table('categories')->count() === 0) {
                \DB::table('categories')->insert([
                    [
                        'name' => 'Pizzas',
                        'image' => null,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'name' => 'Bebidas',
                        'image' => null,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'name' => 'Sobremesas',
                        'image' => null,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
