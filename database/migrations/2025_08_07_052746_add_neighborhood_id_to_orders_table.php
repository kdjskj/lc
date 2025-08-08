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
        Schema::table("orders", function (Blueprint $table) {
            $table->foreignId("neighborhood_id")->nullable()->constrained("neighborhoods")->onDelete("set null");
            $table->decimal("delivery_fee", 8, 2)->default(0.00)->after("total_price");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("orders", function (Blueprint $table) {
            $table->dropForeign(["neighborhood_id"]);
            $table->dropColumn("neighborhood_id");
            $table->dropColumn("delivery_fee");
        });
    }
};
