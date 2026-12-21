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
        Schema::create('labor_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('labor_id')->constrained('labors')->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable();
            $table->decimal('amount');
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('labor_transactions');
    }
};
