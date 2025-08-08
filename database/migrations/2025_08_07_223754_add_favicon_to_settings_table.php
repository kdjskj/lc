<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'site_colors')) {
                $table->json('site_colors')->nullable();
            }

            if (!Schema::hasColumn('settings', 'favicon')) {
                $table->string('favicon')->nullable();
            }

            if (!Schema::hasColumn('settings', 'og_image')) {
                $table->string('og_image')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            if (Schema::hasColumn('settings', 'site_colors')) {
                $table->dropColumn('site_colors');
            }

            if (Schema::hasColumn('settings', 'favicon')) {
                $table->dropColumn('favicon');
            }

            if (Schema::hasColumn('settings', 'og_image')) {
                $table->dropColumn('og_image');
            }
        });
    }
};
