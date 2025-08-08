<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveToNeighborhoodsTable extends Migration
{
    public function up()
    {
        Schema::table('neighborhoods', function (Blueprint $table) {
            if (!Schema::hasColumn('neighborhoods', 'active')) {
                $table->boolean('active')->default(true)->after('name');
            }
        });
    }

    public function down()
    {
        Schema::table('neighborhoods', function (Blueprint $table) {
            if (Schema::hasColumn('neighborhoods', 'active')) {
                $table->dropColumn('active');
            }
        });
    }
}
