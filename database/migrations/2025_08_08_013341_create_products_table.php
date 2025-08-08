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
        if (!Schema::hasTable("products")) {
            Schema::create("products", function (Blueprint $table) {
                $table->id();
                $table->foreignId("category_id")->constrained()->onDelete("cascade");
                $table->string("name");
                $table->text("description")->nullable();
                $table->string("image")->nullable();
                $table->decimal("price", 8, 2);
                $table->boolean("is_active")->default(true);
                $table->boolean("is_featured")->default(false);
                $table->boolean("is_half_enabled")->default(false);
                $table->boolean("is_multiple_enabled")->default(false);
                $table->integer("min_flavors")->default(0);
                $table->integer("max_flavors")->default(0);
                $table->integer("min_halves")->default(0);
                $table->integer("max_halves")->default(0);
                $table->integer("min_addons")->default(0);
                $table->integer("max_addons")->default(0);
                $table->integer("min_complements")->default(0);
                $table->integer("max_complements")->default(0);
                $table->integer("min_drinks")->default(0);
                $table->integer("max_drinks")->default(0);
                $table->timestamps();
            });

            // Conteúdo padrão
            if (\DB::table("products")->count() === 0) {
                $pizzaCategoryId = \DB::table("categories")->where("name", "Pizzas")->first()->id ?? null;
                $bebidaCategoryId = \DB::table("categories")->where("name", "Bebidas")->first()->id ?? null;
                $sobremesaCategoryId = \DB::table("categories")->where("name", "Sobremesas")->first()->id ?? null;

                \DB::table("products")->insert([
                    [
                        "category_id" => $pizzaCategoryId,
                        "name" => "Pizza Calabresa",
                        "description" => "Molho de tomate, mussarela, calabresa fatiada, cebola e orégano.",
                        "image" => null,
                        "price" => 45.00,
                        "is_active" => true,
                        "is_featured" => true,
                        "is_half_enabled" => true,
                        "is_multiple_enabled" => false,
                        "min_flavors" => 1,
                        "max_flavors" => 1,
                        "min_halves" => 1,
                        "max_halves" => 2,
                        "min_addons" => 0,
                        "max_addons" => 3,
                        "min_complements" => 0,
                        "max_complements" => 0,
                        "min_drinks" => 0,
                        "max_drinks" => 0,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    [
                        "category_id" => $pizzaCategoryId,
                        "name" => "Pizza Margherita",
                        "description" => "Molho de tomate, mussarela, manjericão fresco e azeite.",
                        "image" => null,
                        "price" => 40.00,
                        "is_active" => true,
                        "is_featured" => false,
                        "is_half_enabled" => true,
                        "is_multiple_enabled" => false,
                        "min_flavors" => 1,
                        "max_flavors" => 1,
                        "min_halves" => 1,
                        "max_halves" => 2,
                        "min_addons" => 0,
                        "max_addons" => 3,
                        "min_complements" => 0,
                        "max_complements" => 0,
                        "min_drinks" => 0,
                        "max_drinks" => 0,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    [
                        "category_id" => $bebidaCategoryId,
                        "name" => "Coca-Cola 2L",
                        "description" => "Refrigerante Coca-Cola de 2 litros.",
                        "image" => null,
                        "price" => 12.00,
                        "is_active" => true,
                        "is_featured" => false,
                        "is_half_enabled" => false,
                        "is_multiple_enabled" => false,
                        "min_flavors" => 0,
                        "max_flavors" => 0,
                        "min_halves" => 0,
                        "max_halves" => 0,
                        "min_addons" => 0,
                        "max_addons" => 0,
                        "min_complements" => 0,
                        "max_complements" => 0,
                        "min_drinks" => 0,
                        "max_drinks" => 0,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    [
                        "category_id" => $sobremesaCategoryId,
                        "name" => "Pudim de Leite Condensado",
                        "description" => "Delicioso pudim de leite condensado com calda de caramelo.",
                        "image" => null,
                        "price" => 15.00,
                        "is_active" => true,
                        "is_featured" => true,
                        "is_half_enabled" => false,
                        "is_multiple_enabled" => false,
                        "min_flavors" => 0,
                        "max_flavors" => 0,
                        "min_halves" => 0,
                        "max_halves" => 0,
                        "min_addons" => 0,
                        "max_addons" => 0,
                        "min_complements" => 0,
                        "max_complements" => 0,
                        "min_drinks" => 0,
                        "max_drinks" => 0,
                        "created_at" => now(),
                        "updated_at" => now(),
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
        Schema::dropIfExists("products");
    }
};

