<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE payments MODIFY amount DECIMAL(22,4) NOT NULL');
        DB::statement('ALTER TABLE payments MODIFY previews_due DECIMAL(22,4) NULL DEFAULT NULL');
        DB::statement('ALTER TABLE payments MODIFY hand_cash DECIMAL(22,4) NULL DEFAULT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE payments MODIFY amount DECIMAL(8,2) NOT NULL');
        DB::statement('ALTER TABLE payments MODIFY previews_due DECIMAL(8,2) NULL DEFAULT NULL');
        DB::statement('ALTER TABLE payments MODIFY hand_cash DECIMAL(8,2) NULL DEFAULT NULL');
    }
};
