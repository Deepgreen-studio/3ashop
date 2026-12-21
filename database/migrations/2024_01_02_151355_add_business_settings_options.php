<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business', function (Blueprint $table) {
            if (! Schema::hasColumn('business', 'is_transport_active')) {
                $table->boolean('is_transport_active')->default(false)->after('enable_tooltip');
            }
            $table->boolean('enable_medicine')->default(false)->after('is_transport_active');
            $table->boolean('enable_cylender')->default(false)->after('enable_medicine');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business', function (Blueprint $table) {
            $table->dropColumn('enable_medicine');
            $table->dropColumn('enable_cylender');
        });
    }
};
