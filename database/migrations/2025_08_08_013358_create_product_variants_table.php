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
        if (!Schema::hasTable("product_variants")) {
            Schema::create("product_variants", function (Blueprint $table) {
                $table->id();
                $table->foreignId("product_id")->constrained()->onDelete("cascade");
                $table->string("name");
                $table->decimal("price", 8, 2)->nullable();
                $table->enum("type", ["flavor", "half", "addon", "complement", "drink"]);
                $table->boolean("is_premium")->default(false);
                $table->timestamps();
            });

            // Conteúdo padrão
            if (\DB::table("product_variants")->count() === 0) {
                $pizzaCalabresaId = \DB::table("products")->where("name", "Pizza Calabresa")->first()->id ?? null;
                $pizzaMargheritaId = \DB::table("products")->where("name", "Pizza Margherita")->first()->id ?? null;
                $cocaColaId = \DB::table("products")->where("name", "Coca-Cola 2L")->first()->id ?? null;

                \DB::table("product_variants")->insert([
                    // Sabores de pizza
                    [
                        "product_id" => $pizzaCalabresaId,
                        "name" => "Calabresa",
                        "price" => null,
                        "type" => "flavor",
                        "is_premium" => false,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    [
                        "product_id" => $pizzaMargheritaId,
                        "name" => "Margherita",
                        "price" => null,
                        "type" => "flavor",
                        "is_premium" => false,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    [
                        "product_id" => $pizzaCalabresaId,
                        "name" => "Frango com Catupiry",
                        "price" => 5.00,
                        "type" => "flavor",
                        "is_premium" => true,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    // Adicionais para pizza
                    [
                        "product_id" => $pizzaCalabresaId,
                        "name" => "Borda Recheada",
                        "price" => 8.00,
                        "type" => "addon",
                        "is_premium" => false,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    [
                        "product_id" => $pizzaMargheritaId,
                        "name" => "Queijo Extra",
                        "price" => 6.00,
                        "type" => "addon",
                        "is_premium" => false,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ],
                    // Bebidas (se houver variantes)
                    [
                        "product_id" => $cocaColaId,
                        "name" => "Com Gelo",
                        "price" => 0.50,
                        "type" => "drink",
                        "is_premium" => false,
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
        Schema::dropIfExists("product_variants");
    }
};

