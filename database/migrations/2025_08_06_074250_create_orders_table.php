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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string("customer_name");
            $table->string("customer_address");
            $table->string("customer_address_reference")->nullable();
            $table->string("customer_whatsapp");
            $table->string("payment_method");
            $table->decimal("change_due", 8, 2)->nullable();
            $table->decimal("total_price", 8, 2);
            $table->enum("status", ["pending", "accepted", "out_for_delivery", "delivered", "canceled"])->default("pending");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
