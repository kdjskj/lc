<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'business_hours')) {
                $table->json('business_hours')->nullable()->after('id');
            }

            if (!Schema::hasColumn('settings', 'timezone')) {
                $table->string('timezone')->nullable()->after('business_hours');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (Schema::hasColumn('settings', 'business_hours')) {
                $table->dropColumn('business_hours');
            }

            if (Schema::hasColumn('settings', 'timezone')) {
                $table->dropColumn('timezone');
            }
        });
    }
};
